<?php

namespace App\Filament\Admin\Pages\Reports;

use App\Models\Invoice;
use App\Models\Payment;
use App\Services\CsvExportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SalesReport extends Page
{
    protected string $view = 'filament.admin.pages.reports.sales';

    protected static string|\BackedEnum|null $navigationIcon = 'tabler-chart-bar';

    protected static ?string $navigationLabel = 'Sales Report';

    protected static string|\UnitEnum|null $navigationGroup = 'Laporan';

    protected static ?int $navigationSort = 1;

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
            '1_month' => now()->subMonth()->startOfDay(),
            '3_months' => now()->subMonths(3)->startOfDay(),
            '6_months' => now()->subMonths(6)->startOfDay(),
            '1_year' => now()->subYear()->startOfDay(),
            'ytd' => now()->startOfYear(),
            default => now()->subMonths(6)->startOfDay(),
        };
    }

    protected function invoiceExportQuery()
    {
        return Invoice::query()
            ->where('status', '!=', 'void')
            ->where('invoice_date', '>=', $this->periodStart())
            ->with('client:id,company_name')
            ->orderBy('id');
    }

    public function exportCsv()
    {
        return app(CsvExportService::class)->download(
            $this->invoiceExportQuery(),
            [
                'Number' => 'number',
                'Client' => fn ($i) => $i->client?->company_name ?? '—',
                'Invoice Date' => fn ($i) => $i->invoice_date?->format('Y-m-d') ?? '',
                'Status' => 'status',
                'Total' => 'total',
                'Paid' => 'paid_total',
                'Balance Due' => 'balance_due',
            ],
            'sales-report.csv'
        );
    }

    public function exportPdf()
    {
        $pdf = Pdf::loadView('pdf.reports.sales', [
            'stats' => $this->getStats(),
            'monthly' => $this->getMonthlyRevenue(),
            'topClients' => $this->getTopClients(),
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('sales-report.pdf');
    }

    public function getStats(): array
    {
        $from = $this->periodStart();

        $row = Invoice::where('invoice_date', '>=', $from)
            ->selectRaw(
                "COALESCE(SUM(CASE WHEN status != 'void' THEN total ELSE 0 END), 0) as invoiced,"
                .' COALESCE(SUM(paid_total), 0) as paid,'
                ." COALESCE(SUM(CASE WHEN status IN ('sent', 'partial', 'overdue') THEN balance_due ELSE 0 END), 0) as outstanding,"
                ." SUM(CASE WHEN status != 'void' THEN 1 ELSE 0 END) as invoice_count,"
                ." SUM(CASE WHEN status = 'paid' THEN 1 ELSE 0 END) as paid_count,"
                ." SUM(CASE WHEN status = 'overdue' THEN 1 ELSE 0 END) as overdue_count"
            )
            ->first();

        return [
            'total_invoiced' => (float) $row->invoiced,
            'total_paid' => (float) $row->paid,
            'total_outstanding' => (float) $row->outstanding,
            'invoice_count' => (int) $row->invoice_count,
            'paid_count' => (int) $row->paid_count,
            'overdue_count' => (int) $row->overdue_count,
        ];
    }

    protected function yearMonthExpression(string $column): string
    {
        return DB::getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', {$column})"
            : "DATE_FORMAT({$column}, '%Y-%m')";
    }

    public function getMonthlyRevenue(): array
    {
        $from = now()->subMonths(11)->startOfMonth();
        $ym = $this->yearMonthExpression('invoice_date');
        $ymPaid = $this->yearMonthExpression('paid_at');

        $invoiced = Invoice::where('status', '!=', 'void')
            ->where('invoice_date', '>=', $from)
            ->selectRaw("{$ym} as ym, COALESCE(SUM(total), 0) as t")
            ->groupBy('ym')
            ->pluck('t', 'ym');

        $paid = Payment::where('paid_at', '>=', $from)
            ->selectRaw("{$ymPaid} as ym, COALESCE(SUM(amount), 0) as a")
            ->groupBy('ym')
            ->pluck('a', 'ym');

        $months = [];
        for ($i = 11; $i >= 0; $i--) {
            $key = now()->subMonths($i)->format('Y-m');
            $months[] = [
                'label' => now()->subMonths($i)->format('M Y'),
                'invoiced' => (float) ($invoiced[$key] ?? 0),
                'paid' => (float) ($paid[$key] ?? 0),
            ];
        }

        return $months;
    }

    public function getTopClients(): array
    {
        return Invoice::query()
            ->selectRaw('client_id, SUM(total) as total, COUNT(*) as invoice_count')
            ->where('status', '!=', 'void')
            ->where('invoice_date', '>=', now()->subYear())
            ->groupBy('client_id')
            ->orderByDesc('total')
            ->limit(10)
            ->with('client:id,company_name')
            ->get()
            ->map(fn ($r) => [
                'name' => $r->client?->company_name ?? '—',
                'total' => (float) $r->total,
                'count' => (int) $r->invoice_count,
            ])
            ->all();
    }
}
