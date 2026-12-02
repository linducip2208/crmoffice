<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Invoice;
use App\Services\DashboardMetrics;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Cache;

class RevenueChartWidget extends Widget
{
    use DashboardWidgetFilter;

    protected static ?int $sort = 2;
    protected int|string|array $columnSpan = 'full';
    protected string $view = 'filament.admin.widgets.revenue-chart';
    protected static ?string $heading = 'Revenue';
    protected ?string $pollingInterval = '300s';

    protected static function isVisibleToRole(array $roles): bool
    {
        return !empty(array_intersect($roles, ['owner', 'admin', 'accountant']));
    }

    protected function getViewData(): array
    {
        return Cache::remember('dashboard:revenue_chart', 300, function () {
            // Data 24 bulan sekaligus — pemilihan rentang (3/6/12/24M) dilakukan di client
            // agar perpindahan periode instan tanpa roundtrip ke server.
            $months = [];
            $monthKeys = [];

            for ($i = 23; $i >= 0; $i--) {
                $date = now()->startOfMonth()->subMonths($i);
                $monthKeys[] = $date->format('Y-m');
                $months[] = $date->translatedFormat('M Y');
            }

            $start = now()->startOfMonth()->subMonths(23)->startOfMonth();
            $end = now()->endOfMonth();

            $paidByMonth = DashboardMetrics::revenueByMonth($start, $end);

            $outstandingByMonth = Invoice::query()
                ->whereIn('status', ['sent', 'partial', 'overdue'])
                ->whereBetween('invoice_date', [$start->toDateString(), $end->toDateString()])
                ->selectRaw("DATE_FORMAT(invoice_date, '%Y-%m') as ym, SUM(total) as total")
                ->groupBy('ym')
                ->pluck('total', 'ym');

            $revenue = array_map(fn ($k) => (int) ($paidByMonth[$k] ?? 0), $monthKeys);
            $outstanding = array_map(fn ($k) => (int) ($outstandingByMonth[$k] ?? 0), $monthKeys);

            return [
                'months' => $months,
                'revenue' => $revenue,
                'outstanding' => $outstanding,
                'hasData' => array_sum($revenue) > 0 || array_sum($outstanding) > 0,
                'periodLabel' => now()->subMonths(23)->translatedFormat('M Y').' – '.now()->translatedFormat('M Y'),
            ];
        });
    }
}
