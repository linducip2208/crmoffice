<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Ticket;
use App\Services\DashboardMetrics;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Cache;

class StatsOverview extends BaseWidget
{
    use DashboardWidgetFilter;

    protected static ?int $sort = 1;

    protected ?string $pollingInterval = '300s';

    protected function getStats(): array
    {
        // Cache HANYA data skalar/array — Stat adalah objek komponen (berisi
        // Closure) yang rusak bila di-serialize (__PHP_Incomplete_Class).
        $d = Cache::remember('dashboard:stats_overview', 300, fn () => $this->buildStatsData());

        return [
            Stat::make('Revenue (this month)', $d['monthRevenue'])
                ->description($d['monthLabel'])
                ->descriptionIcon('tabler-trending-up')
                ->color('success')
                ->chart($d['monthChart']),

            Stat::make('Outstanding balance', $d['outstanding'])
                ->description('Sent / partial / overdue')
                ->descriptionIcon('tabler-clock')
                ->color($d['outstandingRaw'] > 0 ? 'warning' : 'success')
                ->chart($d['outstandingChart']),

            Stat::make('Open tickets', $d['openTickets'])
                ->description('Not resolved or closed')
                ->descriptionIcon('tabler-ticket')
                ->color($d['openTicketsRaw'] > 0 ? 'warning' : 'success')
                ->chart($d['openTicketsChart']),

            Stat::make('New leads (this week)', $d['newLeads'])
                ->description($d['topLeadLabel'])
                ->descriptionIcon('tabler-user-plus')
                ->color('info')
                ->chart($d['newLeadsChart']),
        ];
    }

    protected function buildStatsData(): array
    {
        $monthStart = now()->startOfMonth()->toDateString();
        $monthEnd = now()->endOfMonth()->toDateString();
        $monthRevenue = Invoice::query()
            ->where('status', 'paid')
            ->whereBetween('invoice_date', [$monthStart, $monthEnd])
            ->sum('total');

        $outstanding = Invoice::query()
            ->whereIn('status', ['sent', 'partial', 'overdue'])
            ->sum('balance_due');

        $openTickets = DashboardMetrics::openTickets();

        $hotLeads = Lead::query()
            ->whereNull('converted_at')
            ->whereNotNull('estimated_value')
            ->orderByDesc('estimated_value')
            ->limit(1)
            ->value('estimated_value');

        $newLeadsThisWeek = Lead::query()
            ->where('created_at', '>=', now()->startOfWeek())
            ->count();

        return [
            'monthRevenue' => number_format($monthRevenue, 0, ',', '.'),
            'monthLabel' => now()->format('M Y'),
            'monthChart' => $this->dailySeries(Invoice::query()->where('status', 'paid'), 'invoice_date', 'total', 14),
            'outstanding' => number_format($outstanding, 0, ',', '.'),
            'outstandingRaw' => (float) $outstanding,
            'outstandingChart' => $this->weeklySeries(Invoice::query()->whereIn('status', ['sent', 'partial', 'overdue']), 'balance_due', 8),
            'openTickets' => (string) $openTickets,
            'openTicketsRaw' => (int) $openTickets,
            'openTicketsChart' => $this->weeklySeries(Ticket::query(), null, 8, count: true),
            'newLeads' => (string) $newLeadsThisWeek,
            'topLeadLabel' => $hotLeads ? 'Top lead: '.number_format((float) $hotLeads, 0, ',', '.') : 'Pipeline empty',
            'newLeadsChart' => $this->dailySeries(Lead::query(), 'created_at', null, 7, count: true),
        ];
    }

    protected function buildStats(): array
    {
        return $this->getStats();
    }

    /**
     * Series harian (N hari terakhir) via satu query GROUP BY.
     */
    protected function dailySeries($query, string $dateColumn, ?string $sumColumn, int $days, bool $count = false): array
    {
        $start = now()->subDays($days - 1)->startOfDay();

        $rows = (clone $query)
            ->where($dateColumn, '>=', $start)
            ->selectRaw("DATE({$dateColumn}) as d, ".($count ? 'COUNT(*)' : "SUM({$sumColumn})").' as v')
            ->groupBy('d')
            ->pluck('v', 'd');

        $series = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $key = now()->subDays($i)->toDateString();
            $series[] = (float) ($rows[$key] ?? 0);
        }

        return $series;
    }

    /**
     * Series mingguan (N minggu terakhir) via satu query GROUP BY.
     */
    protected function weeklySeries($query, ?string $sumColumn, int $weeks, bool $count = false): array
    {
        $start = now()->subWeeks($weeks - 1)->startOfWeek();

        $rows = (clone $query)
            ->where('created_at', '>=', $start)
            ->selectRaw('YEARWEEK(created_at, 3) as wk, '.($count ? 'COUNT(*)' : "SUM({$sumColumn})").' as v')
            ->groupBy('wk')
            ->pluck('v', 'wk');

        $series = [];
        for ($i = $weeks - 1; $i >= 0; $i--) {
            $key = (int) now()->subWeeks($i)->format('oW');
            $series[] = (float) ($rows[$key] ?? 0);
        }

        return $series;
    }
}
