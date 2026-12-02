<?php

namespace App\Filament\Admin\Pages\Reports;

use App\Models\Invoice;
use App\Services\CsvExportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Pages\Page;

class AgingReport extends Page
{
    protected string $view = 'filament.admin.pages.reports.aging-report';

    protected static string|\BackedEnum|null $navigationIcon = 'tabler-clock';

    protected static ?string $navigationLabel = 'Invoice Aging';

    protected static string|\UnitEnum|null $navigationGroup = 'Laporan';

    protected static ?int $navigationSort = 7;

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

    protected function outstandingQuery()
    {
        return Invoice::query()
            ->whereIn('status', ['sent', 'partial', 'overdue'])
            ->where('balance_due', '>', 0)
            ->with('client:id,company_name');
    }

    public function exportCsv()
    {
        return app(CsvExportService::class)->download(
            $this->outstandingQuery()->orderBy('id'),
            [
                'Number' => 'number',
                'Client' => fn ($i) => $i->client?->company_name ?? '—',
                'Invoice Date' => fn ($i) => $i->invoice_date?->format('Y-m-d') ?? '',
                'Due Date' => fn ($i) => $i->due_date?->format('Y-m-d') ?? '',
                'Status' => 'status',
                'Balance Due' => 'balance_due',
            ],
            'invoice-aging.csv'
        );
    }

    public function exportPdf()
    {
        $pdf = Pdf::loadView('pdf.reports.aging', [
            'buckets' => $this->getAgingBuckets(),
            'total' => $this->getTotalOutstanding(),
            'topClients' => $this->getTopClientsAging(),
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('invoice-aging.pdf');
    }

    public function getAgingBuckets(): array
    {
        $today = now()->toDateString();
        $d30 = now()->subDays(30)->toDateString();
        $d60 = now()->subDays(60)->toDateString();
        $d90 = now()->subDays(90)->toDateString();

        $row = Invoice::whereIn('status', ['sent', 'partial', 'overdue'])
            ->where('balance_due', '>', 0)
            ->selectRaw(
                'COUNT(*) as c_all, COALESCE(SUM(balance_due), 0) as t_all,'
                .' SUM(CASE WHEN due_date IS NOT NULL AND due_date >= ? THEN 1 ELSE 0 END) as c_not_due,'
                .' COALESCE(SUM(CASE WHEN due_date IS NOT NULL AND due_date >= ? THEN balance_due ELSE 0 END), 0) as t_not_due,'
                .' SUM(CASE WHEN due_date IS NOT NULL AND due_date < ? AND due_date >= ? THEN 1 ELSE 0 END) as c_1_30,'
                .' COALESCE(SUM(CASE WHEN due_date IS NOT NULL AND due_date < ? AND due_date >= ? THEN balance_due ELSE 0 END), 0) as t_1_30,'
                .' SUM(CASE WHEN due_date IS NOT NULL AND due_date < ? AND due_date >= ? THEN 1 ELSE 0 END) as c_31_60,'
                .' COALESCE(SUM(CASE WHEN due_date IS NOT NULL AND due_date < ? AND due_date >= ? THEN balance_due ELSE 0 END), 0) as t_31_60,'
                .' SUM(CASE WHEN due_date IS NOT NULL AND due_date < ? AND due_date >= ? THEN 1 ELSE 0 END) as c_61_90,'
                .' COALESCE(SUM(CASE WHEN due_date IS NOT NULL AND due_date < ? AND due_date >= ? THEN balance_due ELSE 0 END), 0) as t_61_90,'
                .' SUM(CASE WHEN due_date IS NOT NULL AND due_date < ? THEN 1 ELSE 0 END) as c_90_plus,'
                .' COALESCE(SUM(CASE WHEN due_date IS NOT NULL AND due_date < ? THEN balance_due ELSE 0 END), 0) as t_90_plus',
                [$today, $today, $today, $d30, $today, $d30, $d30, $d60, $d30, $d60, $d60, $d90, $d60, $d90, $d90, $d90]
            )
            ->first();

        return [
            'not_due' => ['label' => 'Not Due', 'count' => (int) $row->c_not_due, 'total' => (float) $row->t_not_due],
            '1_30' => ['label' => '1-30 Days', 'count' => (int) $row->c_1_30, 'total' => (float) $row->t_1_30],
            '31_60' => ['label' => '31-60 Days', 'count' => (int) $row->c_31_60, 'total' => (float) $row->t_31_60],
            '61_90' => ['label' => '61-90 Days', 'count' => (int) $row->c_61_90, 'total' => (float) $row->t_61_90],
            '90_plus' => ['label' => '>90 Days', 'count' => (int) $row->c_90_plus, 'total' => (float) $row->t_90_plus],
        ];
    }

    public function getTotalOutstanding(): array
    {
        $outstanding = Invoice::whereIn('status', ['sent', 'partial', 'overdue'])
            ->where('balance_due', '>', 0);

        return [
            'count' => $outstanding->count(),
            'total' => (float) $outstanding->sum('balance_due'),
        ];
    }

    public function getTopClientsAging(): array
    {
        $today = now()->toDateString();
        $d30 = now()->subDays(30)->toDateString();
        $d60 = now()->subDays(60)->toDateString();
        $d90 = now()->subDays(90)->toDateString();

        return Invoice::query()
            ->selectRaw(
                'client_id, COUNT(*) as invoice_count, COALESCE(SUM(balance_due), 0) as total_balance,'
                .' COALESCE(SUM(CASE WHEN due_date IS NOT NULL AND due_date >= ? THEN balance_due ELSE 0 END), 0) as b_not_due,'
                .' COALESCE(SUM(CASE WHEN due_date IS NOT NULL AND due_date < ? AND due_date >= ? THEN balance_due ELSE 0 END), 0) as b_1_30,'
                .' COALESCE(SUM(CASE WHEN due_date IS NOT NULL AND due_date < ? AND due_date >= ? THEN balance_due ELSE 0 END), 0) as b_31_60,'
                .' COALESCE(SUM(CASE WHEN due_date IS NOT NULL AND due_date < ? AND due_date >= ? THEN balance_due ELSE 0 END), 0) as b_61_90,'
                .' COALESCE(SUM(CASE WHEN due_date IS NOT NULL AND due_date < ? THEN balance_due ELSE 0 END), 0) as b_90_plus',
                [$today, $today, $d30, $d30, $d60, $d60, $d90, $d90]
            )
            ->whereIn('status', ['sent', 'partial', 'overdue'])
            ->where('balance_due', '>', 0)
            ->groupBy('client_id')
            ->orderByDesc('total_balance')
            ->limit(10)
            ->with('client:id,company_name')
            ->get()
            ->map(fn ($row) => [
                'name' => $row->client?->company_name ?? '—',
                'total' => (float) $row->total_balance,
                'count' => (int) $row->invoice_count,
                'not_due' => (float) $row->b_not_due,
                '1_30' => (float) $row->b_1_30,
                '31_60' => (float) $row->b_31_60,
                '61_90' => (float) $row->b_61_90,
                '90_plus' => (float) $row->b_90_plus,
            ])
            ->all();
    }
}
