<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Ticket;
use App\Services\DashboardMetrics;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Cache;

class TicketKpiWidget extends BaseWidget
{
    use DashboardWidgetFilter;

    protected static ?int $sort = 5;

    protected ?string $pollingInterval = '300s';

    protected function getStats(): array
    {
        // Cache HANYA data skalar — Stat adalah objek komponen (berisi
        // Closure) yang rusak bila di-serialize (__PHP_Incomplete_Class).
        $d = Cache::remember('dashboard:ticket_kpi', 300, fn () => $this->buildStatsData());

        return [
            Stat::make('Open Tickets', $d['openTickets'])
                ->description('Not resolved or closed')
                ->color($d['openTicketsRaw'] > 0 ? 'warning' : 'success'),

            Stat::make('Due Today', $d['dueToday'])
                ->description('First response due today')
                ->color($d['dueTodayRaw'] > 0 ? 'warning' : 'success'),

            Stat::make('Breached SLA', $d['breachedSla'])
                ->description('First response overdue')
                ->color($d['breachedSlaRaw'] > 0 ? 'danger' : 'success'),

            Stat::make('Avg Response Time', $d['avgResponse'])
                ->description('Avg first response time')
                ->color($d['avgHours'] > 4 ? 'warning' : 'success'),
        ];
    }

    protected function buildStatsData(): array
    {
        $openTickets = DashboardMetrics::openTickets();

        $today = now()->toDateString();
        $dueToday = Ticket::query()
            ->whereNull('first_response_at')
            ->whereNotNull('first_response_due_at')
            ->whereBetween('first_response_due_at', [$today.' 00:00:00', $today.' 23:59:59'])
            ->count();

        $breachedSla = Ticket::query()
            ->whereNull('first_response_at')
            ->whereNotNull('first_response_due_at')
            ->where('first_response_due_at', '<', now())
            ->count();

        $avgResponseMinutes = DashboardMetrics::ticketAvgResponse();
        $avgMinutes = (int) ($avgResponseMinutes ?? 0);

        $hours = $avgMinutes > 0 ? round($avgMinutes / 60, 1) : 0;

        return [
            'openTickets' => (string) $openTickets,
            'openTicketsRaw' => (int) $openTickets,
            'dueToday' => (string) $dueToday,
            'dueTodayRaw' => (int) $dueToday,
            'breachedSla' => (string) $breachedSla,
            'breachedSlaRaw' => (int) $breachedSla,
            'avgResponse' => number_format($hours, 1, ',', '.').' jam',
            'avgHours' => (float) $hours,
        ];
    }

    protected function buildStats(): array
    {
        return $this->getStats();
    }
}
