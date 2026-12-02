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
        return Cache::remember('dashboard:ticket_kpi', 300, fn () => $this->buildStats());
    }

    protected function buildStats(): array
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
            Stat::make('Open Tickets', (string) $openTickets)
                ->description('Not resolved or closed')
                ->color($openTickets > 0 ? 'warning' : 'success'),

            Stat::make('Due Today', (string) $dueToday)
                ->description('First response due today')
                ->color($dueToday > 0 ? 'warning' : 'success'),

            Stat::make('Breached SLA', (string) $breachedSla)
                ->description('First response overdue')
                ->color($breachedSla > 0 ? 'danger' : 'success'),

            Stat::make('Avg Response Time', number_format($hours, 1, ',', '.') . ' jam')
                ->description('Avg first response time')
                ->color($hours > 4 ? 'warning' : 'success'),
        ];
    }
}
