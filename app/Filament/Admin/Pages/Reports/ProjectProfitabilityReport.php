<?php

namespace App\Filament\Admin\Pages\Reports;

use App\Models\Project;
use App\Models\TimeEntry;
use App\Services\CsvExportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Pages\Page;

class ProjectProfitabilityReport extends Page
{
    protected string $view = 'filament.admin.pages.reports.project-profitability';

    protected static string|\BackedEnum|null $navigationIcon = 'tabler-scale';

    protected static ?string $navigationLabel = 'Project Profitability';

    protected static string|\UnitEnum|null $navigationGroup = 'Laporan';

    protected static ?int $navigationSort = 5;

    protected ?array $cachedRows = null;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportCsv')
                ->label('Export CSV')
                ->icon('tabler-download')
                ->color('gray')
                ->action(fn () => $this->exportCsv()),
            Action::make('exportPdf')
                ->label('Export PDF')
                ->icon('tabler-file-type-pdf')
                ->color('gray')
                ->action(fn () => $this->exportPdf()),
        ];
    }

    public function exportCsv()
    {
        $timeCosts = $this->timeCostByProject();

        return app(CsvExportService::class)->download(
            Project::query()
                ->whereNotIn('status', ['cancelled'])
                ->with(['client:id,company_name', 'currency:id,code'])
                ->withSum(['invoices as revenue' => fn ($q) => $q->where('status', '!=', 'void')], 'total')
                ->withSum('expenses as expenses_sum', 'amount')
                ->orderBy('id'),
            [
                'Project' => 'name',
                'Client' => fn ($p) => $p->client?->company_name ?? '',
                'Status' => 'status',
                'Revenue' => fn ($p) => (float) ($p->revenue ?? 0),
                'Expenses' => fn ($p) => (float) ($p->expenses_sum ?? 0),
                'Time Cost' => fn ($p) => $timeCosts[$p->id] ?? 0.0,
            ],
            'project-profitability.csv'
        );
    }

    public function exportPdf()
    {
        $pdf = Pdf::loadView('pdf.reports.project-profitability', [
            'rows' => $this->getRows(),
            'totals' => $this->getTotals(),
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('project-profitability.pdf');
    }

    /**
     * Time cost per project in a single grouped query.
     * Entries with their own hourly_rate use it; entries without fall back
     * to the project's hourly_rate (applied in PHP from the projects map).
     *
     * @return array<int, array{rated: float, unrated_minutes: float}>
     */
    protected function timeCostParts(?array $projectIds = null): array
    {
        $query = TimeEntry::query()
            ->whereNotNull('end_at')
            ->selectRaw(
                'project_id,'
                .' COALESCE(SUM(CASE WHEN hourly_rate IS NOT NULL THEN minutes * hourly_rate / 60 ELSE 0 END), 0) as cost_rated,'
                .' COALESCE(SUM(CASE WHEN hourly_rate IS NULL THEN minutes ELSE 0 END), 0) as minutes_unrated'
            )
            ->whereNotNull('project_id')
            ->groupBy('project_id');

        if ($projectIds !== null) {
            $query->whereIn('project_id', $projectIds);
        }

        return $query->get()
            ->mapWithKeys(fn ($r) => [(int) $r->project_id => [
                'rated' => (float) $r->cost_rated,
                'unrated_minutes' => (float) $r->minutes_unrated,
            ]])
            ->all();
    }

    protected function timeCostByProject(): array
    {
        $projects = Project::query()
            ->whereNotIn('status', ['cancelled'])
            ->select(['id', 'hourly_rate'])
            ->get()
            ->keyBy('id');

        $parts = $this->timeCostParts($projects->keys()->all());

        $costs = [];
        foreach ($projects as $id => $project) {
            $part = $parts[$id] ?? ['rated' => 0.0, 'unrated_minutes' => 0.0];
            $costs[$id] = $part['rated'] + ($part['unrated_minutes'] / 60) * (float) ($project->hourly_rate ?? 0);
        }

        return $costs;
    }

    public function getRows(): array
    {
        if ($this->cachedRows !== null) {
            return $this->cachedRows;
        }

        $projects = Project::query()
            ->whereNotIn('status', ['cancelled'])
            ->with(['client:id,company_name', 'currency:id,code'])
            ->withSum(['invoices as revenue' => fn ($q) => $q->where('status', '!=', 'void')], 'total')
            ->withSum('expenses as expenses_sum', 'amount')
            ->get();

        $parts = $this->timeCostParts($projects->modelKeys());

        $rows = $projects->map(function ($p) use ($parts) {
            $revenue = (float) ($p->revenue ?? 0);
            $expenses = (float) ($p->expenses_sum ?? 0);

            $part = $parts[$p->id] ?? ['rated' => 0.0, 'unrated_minutes' => 0.0];
            $timeCost = $part['rated'] + ($part['unrated_minutes'] / 60) * (float) ($p->hourly_rate ?? 0);

            $profit = $revenue - $expenses - $timeCost;
            $margin = $revenue > 0 ? round(($profit / $revenue) * 100, 1) : null;

            return [
                'id' => $p->id,
                'name' => $p->name,
                'client' => $p->client?->company_name,
                'status' => $p->status,
                'currency' => $p->currency?->code ?? 'IDR',
                'revenue' => $revenue,
                'expenses' => $expenses,
                'time_cost' => $timeCost,
                'profit' => $profit,
                'margin' => $margin,
            ];
        })
            ->sortByDesc('profit')
            ->values()
            ->all();

        return $this->cachedRows = $rows;
    }

    public function getTotals(): array
    {
        $rows = $this->getRows();

        return [
            'revenue' => array_sum(array_column($rows, 'revenue')),
            'expenses' => array_sum(array_column($rows, 'expenses')),
            'time_cost' => array_sum(array_column($rows, 'time_cost')),
            'profit' => array_sum(array_column($rows, 'profit')),
        ];
    }
}
