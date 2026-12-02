<?php

namespace App\Filament\Admin\Pages\Reports;

use App\Models\Expense;
use App\Services\CsvExportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Illuminate\Support\Carbon;

class ExpenseReport extends Page
{
    protected string $view = 'filament.admin.pages.reports.expense';

    protected static string|\BackedEnum|null $navigationIcon = 'tabler-receipt';

    protected static ?string $navigationLabel = 'Expense Report';

    protected static string|\UnitEnum|null $navigationGroup = 'Laporan';

    protected static ?int $navigationSort = 6;

    public string $period = '6_months';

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

    protected function periodStart(): Carbon
    {
        return match ($this->period) {
            '1_month' => now()->subMonth(),
            '3_months' => now()->subMonths(3),
            '6_months' => now()->subMonths(6),
            '1_year' => now()->subYear(),
            'ytd' => now()->startOfYear(),
            default => now()->subMonths(6),
        };
    }

    protected function expenseExportQuery()
    {
        return Expense::query()
            ->where('expense_date', '>=', $this->periodStart())
            ->with(['category:id,name', 'project:id,name'])
            ->orderBy('id');
    }

    public function exportCsv()
    {
        return app(CsvExportService::class)->download(
            $this->expenseExportQuery(),
            [
                'Date' => fn ($e) => $e->expense_date?->format('Y-m-d') ?? '',
                'Category' => fn ($e) => $e->category?->name ?? 'Uncategorized',
                'Project' => fn ($e) => $e->project?->name ?? '',
                'Vendor' => 'vendor',
                'Description' => 'description',
                'Amount' => 'amount',
                'Billable' => fn ($e) => $e->is_billable ? 'yes' : 'no',
                'Invoiced' => fn ($e) => $e->is_invoiced ? 'yes' : 'no',
            ],
            'expense-report.csv'
        );
    }

    public function exportPdf()
    {
        $pdf = Pdf::loadView('pdf.reports.expense', [
            'stats' => $this->getStats(),
            'byCategory' => $this->getByCategory(),
            'byProject' => $this->getByProject(),
            'generatedAt' => now(),
        ])->setPaper('a4');

        return $pdf->download('expense-report.pdf');
    }

    public function getStats(): array
    {
        $from = $this->periodStart();

        $base = Expense::where('expense_date', '>=', $from);

        return [
            'total' => (float) (clone $base)->sum('amount'),
            'billable' => (float) (clone $base)->where('is_billable', true)->sum('amount'),
            'invoiced' => (float) (clone $base)->where('is_invoiced', true)->sum('amount'),
            'unbilled' => (float) (clone $base)->where('is_billable', true)->where('is_invoiced', false)->sum('amount'),
        ];
    }

    public function getByCategory(): array
    {
        return Expense::query()
            ->selectRaw('expense_category_id, SUM(amount) as total, COUNT(*) as count')
            ->where('expense_date', '>=', $this->periodStart())
            ->groupBy('expense_category_id')
            ->with('category:id,name')
            ->get()
            ->map(fn ($r) => [
                'name' => $r->category?->name ?? 'Uncategorized',
                'count' => (int) $r->count,
                'total' => (float) $r->total,
            ])
            ->sortByDesc('total')
            ->values()
            ->all();
    }

    public function getByProject(): array
    {
        return Expense::query()
            ->selectRaw('project_id, SUM(amount) as total, COUNT(*) as count')
            ->where('expense_date', '>=', $this->periodStart())
            ->whereNotNull('project_id')
            ->groupBy('project_id')
            ->with('project:id,name')
            ->get()
            ->map(fn ($r) => [
                'name' => $r->project?->name ?? '—',
                'count' => (int) $r->count,
                'total' => (float) $r->total,
            ])
            ->sortByDesc('total')
            ->values()
            ->all();
    }
}
