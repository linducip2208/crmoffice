<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Client;
use App\Models\Goal;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Project;
use App\Models\Task;
use App\Models\Ticket;
use App\Services\DashboardMetrics;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Cache;

class KpiOverviewWidget extends Widget
{
    use DashboardWidgetFilter;

    protected static ?int $sort = 7;
    protected int|string|array $columnSpan = 'full';
    protected string $view = 'filament.admin.widgets.kpi-overview';
    protected ?string $pollingInterval = '300s';

    protected function getViewData(): array
    {
        return Cache::remember('dashboard:kpi_overview', 300, function () {
            return [
                'revenue' => $this->revenueKpis(),
                'crm' => $this->crmKpis(),
                'projects' => $this->projectKpis(),
                'support' => $this->supportKpis(),
            ];
        });
    }

    protected function revenueKpis(): array
    {
        $now = now();
        [$ms, $me] = $this->monthRange($now);
        [$ls, $le] = $this->monthRange($now->copy()->subMonth());

        $thisMonth = (int) Invoice::query()
            ->where('status', 'paid')
            ->whereBetween('invoice_date', [$ms, $me])
            ->sum('total');

        $lastMonth = (int) Invoice::query()
            ->where('status', 'paid')
            ->whereBetween('invoice_date', [$ls, $le])
            ->sum('total');

        $goal = Goal::query()
            ->where('metric', 'revenue')
            ->where('start_date', '<=', $now)
            ->where('end_date', '>=', $now)
            ->first();
        $target = $goal ? (float) $goal->target : null;

        $outstanding = (int) Invoice::query()
            ->whereNotIn('status', ['paid', 'void', 'draft', 'cancelled'])
            ->sum('balance_due');

        $lastMonthOutstanding = (int) Invoice::query()
            ->whereNotIn('status', ['paid', 'void', 'draft', 'cancelled'])
            ->whereBetween('invoice_date', [$ls, $le])
            ->sum('balance_due');

        $paidTotal = (int) Invoice::query()
            ->where('status', 'paid')
            ->sum('total');
        $collectionRate = ($paidTotal + $outstanding) > 0
            ? round(($paidTotal / ($paidTotal + $outstanding)) * 100, 1)
            : 0;

        $monthStart = $now->copy()->startOfMonth()->toDateTimeString();
        $lastPaidTotal = (int) Invoice::query()
            ->where('status', 'paid')
            ->where('invoice_date', '<', $monthStart)
            ->sum('total');
        $lastOutstanding = (int) Invoice::query()
            ->whereNotIn('status', ['paid', 'void', 'draft', 'cancelled'])
            ->where('invoice_date', '<', $monthStart)
            ->sum('balance_due');
        $lastCollectionRate = ($lastPaidTotal + $lastOutstanding) > 0
            ? round(($lastPaidTotal / ($lastPaidTotal + $lastOutstanding)) * 100, 1)
            : 0;

        return [
            [
                'label' => 'MTD Revenue',
                'value' => number_format($thisMonth, 0, ',', '.'),
                'trend' => $this->trend($thisMonth, $lastMonth),
                'icon' => 'tabler-cash',
            ],
            [
                'label' => 'MTD Target',
                'value' => $target !== null ? number_format($target, 0, ',', '.') : '—',
                'trend' => $target !== null && $target > 0
                    ? ['pct' => round(($thisMonth / $target) * 100, 1), 'up' => true]
                    : null,
                'icon' => 'tabler-flag',
            ],
            [
                'label' => 'Outstanding AR',
                'value' => number_format($outstanding, 0, ',', '.'),
                'trend' => $this->trend($outstanding, $lastMonthOutstanding, true),
                'icon' => 'tabler-chart-bar',
            ],
            [
                'label' => 'Collection Rate',
                'value' => number_format($collectionRate, 1, ',', '.') . '%',
                'trend' => ['pct' => round($collectionRate - $lastCollectionRate, 1), 'up' => $collectionRate >= $lastCollectionRate],
                'icon' => 'tabler-circle-check',
            ],
        ];
    }

    protected function crmKpis(): array
    {
        $now = now();
        [$ms, $me] = $this->monthRange($now);
        [$ls, $le] = $this->monthRange($now->copy()->subMonth());

        $totalClients = Client::query()->count();
        $lastMonthClients = Client::query()
            ->where('created_at', '<', $now->copy()->startOfMonth())
            ->count();

        $newLeads = Lead::query()
            ->whereBetween('created_at', [$ms, $me])
            ->count();
        $lastMonthLeads = Lead::query()
            ->whereBetween('created_at', [$ls, $le])
            ->count();

        $totalLeads = Lead::query()->count();
        $convertedLeads = Lead::query()->whereNotNull('converted_at')->count();
        $conversionRate = $totalLeads > 0 ? round(($convertedLeads / $totalLeads) * 100, 1) : 0;

        $monthStart = $now->copy()->startOfMonth();
        $lastTotalLeads = Lead::query()
            ->where('created_at', '<', $monthStart)
            ->count();
        $lastConverted = Lead::query()
            ->whereNotNull('converted_at')
            ->where('converted_at', '<', $monthStart)
            ->count();
        $lastConversionRate = $lastTotalLeads > 0 ? round(($lastConverted / $lastTotalLeads) * 100, 1) : 0;

        $pipelineValue = (int) Lead::query()
            ->whereNull('converted_at')
            ->sum('estimated_value');
        $lastPipelineValue = (int) Lead::query()
            ->whereNull('converted_at')
            ->where('created_at', '<', $monthStart)
            ->sum('estimated_value');

        return [
            [
                'label' => 'Total Clients',
                'value' => (string) $totalClients,
                'trend' => $this->trend($totalClients, $lastMonthClients),
                'icon' => 'tabler-building',
            ],
            [
                'label' => 'New Leads (MTD)',
                'value' => (string) $newLeads,
                'trend' => $this->trend($newLeads, $lastMonthLeads),
                'icon' => 'tabler-user-plus',
            ],
            [
                'label' => 'Conversion Rate',
                'value' => number_format($conversionRate, 1, ',', '.') . '%',
                'trend' => ['pct' => round($conversionRate - $lastConversionRate, 1), 'up' => $conversionRate >= $lastConversionRate],
                'icon' => 'tabler-refresh',
            ],
            [
                'label' => 'Pipeline Value',
                'value' => number_format($pipelineValue, 0, ',', '.'),
                'trend' => $this->trend($pipelineValue, $lastPipelineValue),
                'icon' => 'tabler-chart-bar',
            ],
        ];
    }

    protected function projectKpis(): array
    {
        $now = now();

        $activeStatuses = ['not_started', 'in_progress', 'on_hold'];
        $activeProjects = Project::query()->whereIn('status', $activeStatuses)->count();
        $lastActiveProjects = Project::query()
            ->whereIn('status', $activeStatuses)
            ->where('created_at', '<', $now->copy()->startOfMonth())
            ->count();

        $avgProgress = (float) Project::query()
            ->whereIn('status', $activeStatuses)
            ->avg('progress_pct') ?? 0;
        $maxProgress = Project::query()->whereIn('status', $activeStatuses)->max('progress_pct') ?? 0;

        $overdueTasks = Task::query()
            ->where('due_date', '<', $now)
            ->whereNotIn('status', ['done', 'cancelled'])
            ->count();
        $lastOverdueTasks = Task::query()
            ->where('due_date', '<', $now)
            ->whereNotIn('status', ['done', 'cancelled'])
            ->where('created_at', '<', $now->copy()->startOfMonth())
            ->count();

        [$ms, $me] = $this->monthRange($now);
        [$ls, $le] = $this->monthRange($now->copy()->subMonth());
        $completedThisMonth = Task::query()
            ->where('status', 'done')
            ->whereBetween('completed_at', [$ms, $me])
            ->count();
        $completedLastMonth = Task::query()
            ->where('status', 'done')
            ->whereBetween('completed_at', [$ls, $le])
            ->count();

        return [
            [
                'label' => 'Active Projects',
                'value' => (string) $activeProjects,
                'trend' => $this->trend($activeProjects, $lastActiveProjects),
                'icon' => 'tabler-folder',
            ],
            [
                'label' => 'Avg Progress',
                'value' => number_format($avgProgress, 1, ',', '.') . '%',
                'trend' => $maxProgress > 0
                    ? ['pct' => round($avgProgress, 1), 'up' => $avgProgress >= 50]
                    : null,
                'icon' => 'tabler-presentation-analytics',
            ],
            [
                'label' => 'Overdue Tasks',
                'value' => (string) $overdueTasks,
                'trend' => $this->trend($overdueTasks, $lastOverdueTasks, true),
                'icon' => 'tabler-alert-triangle',
            ],
            [
                'label' => 'Completed (MTD)',
                'value' => (string) $completedThisMonth,
                'trend' => $this->trend($completedThisMonth, $completedLastMonth),
                'icon' => 'tabler-circle-check',
            ],
        ];
    }

    protected function supportKpis(): array
    {
        $now = now();
        [$ms, $me] = $this->monthRange($now);
        [$ls, $le] = $this->monthRange($now->copy()->subMonth());

        $openTickets = DashboardMetrics::openTickets();
        $lastOpenTickets = Ticket::query()
            ->whereNull('resolved_at')
            ->whereNull('closed_at')
            ->where('created_at', '<', $now->copy()->startOfMonth())
            ->count();

        $avgResponseMinutes = DashboardMetrics::ticketAvgResponse($now->copy()->startOfMonth(), $now->copy()->endOfMonth());
        $avgResponseHours = $avgResponseMinutes ? round($avgResponseMinutes / 60, 1) : null;

        $lastAvgResponseMinutes = DashboardMetrics::ticketAvgResponse(
            $now->copy()->subMonth()->startOfMonth(),
            $now->copy()->subMonth()->endOfMonth()
        );
        $lastAvgResponseHours = $lastAvgResponseMinutes ? round($lastAvgResponseMinutes / 60, 1) : null;

        $slaCompliant = Ticket::query()
            ->whereNotNull('first_response_at')
            ->whereNotNull('first_response_due_at')
            ->whereBetween('resolved_at', [$ms, $me])
            ->whereRaw('first_response_at <= first_response_due_at')
            ->count();
        $slaTotal = Ticket::query()
            ->whereNotNull('first_response_at')
            ->whereNotNull('first_response_due_at')
            ->whereBetween('resolved_at', [$ms, $me])
            ->count();
        $slaRate = $slaTotal > 0 ? round(($slaCompliant / $slaTotal) * 100, 1) : 100;

        $lastSlaCompliant = Ticket::query()
            ->whereNotNull('first_response_at')
            ->whereNotNull('first_response_due_at')
            ->whereBetween('resolved_at', [$ls, $le])
            ->whereRaw('first_response_at <= first_response_due_at')
            ->count();
        $lastSlaTotal = Ticket::query()
            ->whereNotNull('first_response_at')
            ->whereNotNull('first_response_due_at')
            ->whereBetween('resolved_at', [$ls, $le])
            ->count();
        $lastSlaRate = $lastSlaTotal > 0 ? round(($lastSlaCompliant / $lastSlaTotal) * 100, 1) : 100;

        $resolvedThisMonth = Ticket::query()
            ->whereBetween('resolved_at', [$ms, $me])
            ->count();
        $resolvedLastMonth = Ticket::query()
            ->whereBetween('resolved_at', [$ls, $le])
            ->count();

        return [
            [
                'label' => 'Open Tickets',
                'value' => (string) $openTickets,
                'trend' => $this->trend($openTickets, $lastOpenTickets, true),
                'icon' => 'tabler-ticket',
            ],
            [
                'label' => 'Avg First Response',
                'value' => $avgResponseHours !== null ? number_format($avgResponseHours, 1, ',', '.') . ' jam' : '—',
                'trend' => $avgResponseHours !== null && $lastAvgResponseHours !== null
                    ? [
                        'pct' => round($lastAvgResponseHours - $avgResponseHours, 1),
                        'up' => $avgResponseHours <= $lastAvgResponseHours,
                    ]
                    : null,
                'icon' => 'tabler-clock',
            ],
            [
                'label' => 'SLA Compliance',
                'value' => number_format($slaRate, 1, ',', '.') . '%',
                'trend' => ['pct' => round($slaRate - $lastSlaRate, 1), 'up' => $slaRate >= $lastSlaRate],
                'icon' => 'tabler-shield-check',
            ],
            [
                'label' => 'Resolved (MTD)',
                'value' => (string) $resolvedThisMonth,
                'trend' => $this->trend($resolvedThisMonth, $resolvedLastMonth),
                'icon' => 'tabler-circle-check',
            ],
        ];
    }

    /**
     * @return array{0: string, 1: string}
     */
    protected function monthRange(\Carbon\Carbon|\Illuminate\Support\Carbon $ref): array
    {
        $ref = $ref->copy();

        return [
            $ref->copy()->startOfMonth()->toDateTimeString(),
            $ref->copy()->endOfMonth()->toDateTimeString(),
        ];
    }

    protected function trend(int $current, int $previous, bool $invert = false): ?array
    {
        if ($previous === 0 && $current === 0) {
            return null;
        }
        if ($previous === 0) {
            return ['pct' => 100, 'up' => true];
        }
        $pct = round((($current - $previous) / $previous) * 100, 1);
        $up = $invert ? $pct <= 0 : $pct >= 0;
        return ['pct' => $pct, 'up' => $up];
    }
}
