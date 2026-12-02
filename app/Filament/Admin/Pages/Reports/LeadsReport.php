<?php

namespace App\Filament\Admin\Pages\Reports;

use App\Models\Lead;
use App\Models\LeadStatus;
use App\Services\CsvExportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Pages\Page;

class LeadsReport extends Page
{
    protected string $view = 'filament.admin.pages.reports.leads';

    protected static string|\BackedEnum|null $navigationIcon = 'tabler-sparkles';

    protected static ?string $navigationLabel = 'Leads Report';

    protected static string|\UnitEnum|null $navigationGroup = 'Laporan';

    protected static ?int $navigationSort = 2;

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
        return app(CsvExportService::class)->download(
            Lead::query()->with(['status:id,name', 'source:id,name'])->orderBy('id'),
            [
                'Name' => 'name',
                'Company' => 'company',
                'Email' => 'email',
                'Status' => fn ($l) => $l->status?->name ?? '—',
                'Source' => fn ($l) => $l->source?->name ?? 'Unknown',
                'Estimated Value' => 'estimated_value',
                'Created At' => fn ($l) => $l->created_at?->format('Y-m-d') ?? '',
            ],
            'leads-report.csv'
        );
    }

    public function exportPdf()
    {
        $pdf = Pdf::loadView('pdf.reports.leads', [
            'stats' => $this->getStats(),
            'byStatus' => $this->getByStatus(),
            'bySource' => $this->getBySource(),
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('leads-report.pdf');
    }

    public function getStats(): array
    {
        $now = now();
        $monthAgo = $now->copy()->subMonth()->toDateTimeString();

        $row = Lead::selectRaw(
            'COUNT(*) as total,'
            .' SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END) as this_month,'
            .' SUM(CASE WHEN converted_to_client_id IS NOT NULL THEN 1 ELSE 0 END) as converted',
            [$monthAgo]
        )->first();

        $total = (int) $row->total;
        $converted = (int) $row->converted;
        $conversionRate = $total > 0 ? round(($converted / $total) * 100, 1) : 0;
        $totalPipelineValue = (float) Lead::whereNull('converted_to_client_id')
            ->whereHas('status', fn ($q) => $q->where('is_lost', false))
            ->sum('estimated_value');

        return [
            'total' => $total,
            'thisMonth' => (int) $row->this_month,
            'converted' => $converted,
            'conversionRate' => $conversionRate,
            'totalPipelineValue' => $totalPipelineValue,
        ];
    }

    public function getByStatus(): array
    {
        $agg = Lead::query()
            ->selectRaw('lead_status_id, COUNT(*) as count, COALESCE(SUM(estimated_value), 0) as value')
            ->groupBy('lead_status_id')
            ->get()
            ->keyBy('lead_status_id');

        return LeadStatus::orderBy('order')
            ->get()
            ->map(fn ($s) => [
                'name' => $s->name,
                'color' => $s->color,
                'count' => (int) ($agg->get($s->id)->count ?? 0),
                'value' => (float) ($agg->get($s->id)->value ?? 0),
            ])
            ->all();
    }

    public function getBySource(): array
    {
        return Lead::query()
            ->selectRaw('lead_source_id, COUNT(*) as count, SUM(estimated_value) as value')
            ->groupBy('lead_source_id')
            ->with('source:id,name')
            ->get()
            ->map(fn ($r) => [
                'name' => $r->source?->name ?? 'Unknown',
                'count' => (int) $r->count,
                'value' => (float) $r->value,
            ])
            ->sortByDesc('count')
            ->values()
            ->all();
    }
}
