<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Ticket;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardMetrics
{
    /**
     * Count of open tickets (not resolved and not closed).
     * Cached 5 minutes.
     */
    public static function openTickets(): int
    {
        return (int) Cache::remember('dashboard:open_tickets', 300, function () {
            return Ticket::query()
                ->whereNull('resolved_at')
                ->whereNull('closed_at')
                ->count();
        });
    }

    /**
     * Paid revenue grouped by month (keyed 'Y-m') for a date range.
     * Uses whereBetween (range-friendly) + single GROUP BY query.
     * Cached 5 minutes.
     *
     * @return array<string, int>
     */
    public static function revenueByMonth(Carbon $start, ?Carbon $end = null): array
    {
        $start = $start->copy()->startOfMonth();
        $end = ($end ? $end->copy() : now())->copy()->endOfMonth();
        $key = 'dashboard:revenue_by_month:'.$start->format('Y-m').':'.$end->format('Y-m');

        return Cache::remember($key, 300, function () use ($start, $end) {
            $rows = Invoice::query()
                ->where('status', 'paid')
                ->whereBetween('invoice_date', [$start->toDateString(), $end->toDateString()])
                ->selectRaw("DATE_FORMAT(invoice_date, '%Y-%m') as ym, SUM(total) as total")
                ->groupBy('ym')
                ->pluck('total', 'ym');

            $out = [];
            $cursor = $start->copy();
            while ($cursor->lte($end)) {
                $k = $cursor->format('Y-m');
                $out[$k] = (int) ($rows[$k] ?? 0);
                $cursor->addMonth();
            }

            return $out;
        });
    }

    /**
     * Average first-response time in minutes.
     * Uses subquery MIN(ticket_replies.created_at) per ticket joined to tickets,
     * so the metric reflects the actual first reply rather than a stored column.
     * Optional $from/$to filter on ticket creation date via whereBetween.
     * Cached 5 minutes.
     */
    public static function ticketAvgResponse(?Carbon $from = null, ?Carbon $to = null): ?float
    {
        $fromKey = $from ? $from->copy()->format('Y-m-d') : 'all';
        $toKey = $to ? $to->copy()->format('Y-m-d') : 'all';
        $key = "dashboard:ticket_avg_response:{$fromKey}:{$toKey}";

        return Cache::remember($key, 300, function () use ($from, $to) {
            $sub = DB::table('ticket_replies')
                ->selectRaw('ticket_id, MIN(created_at) as first_reply_at')
                ->groupBy('ticket_id');

            $query = DB::table('tickets')
                ->joinSub($sub, 'first_reply', function ($join) {
                    $join->on('tickets.id', '=', 'first_reply.ticket_id');
                })
                ->whereNotNull('first_reply.first_reply_at');

            if ($from && $to) {
                $query->whereBetween('tickets.created_at', [
                    $from->copy()->startOfDay()->toDateTimeString(),
                    $to->copy()->endOfDay()->toDateTimeString(),
                ]);
            } elseif ($from) {
                $query->where('tickets.created_at', '>=', $from->copy()->startOfDay()->toDateTimeString());
            } elseif ($to) {
                $query->where('tickets.created_at', '<=', $to->copy()->endOfDay()->toDateTimeString());
            }

            $avg = $query->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, tickets.created_at, first_reply.first_reply_at)) as avg_minutes')
                ->value('avg_minutes');

            return $avg !== null ? (float) $avg : null;
        });
    }
}
