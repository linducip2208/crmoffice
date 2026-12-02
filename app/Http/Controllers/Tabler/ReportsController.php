<?php

namespace App\Http\Controllers\Tabler;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\LeadStatus;
use App\Models\Project;
use App\Models\Ticket;
use App\Models\TicketPriority;
use App\Models\TicketStatus;
use App\Models\TimeEntry;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
    public function show(string $report, Request $request)
    {
        $perm = [
            'sales' => 'view.report.sales', 'aging' => 'view.report.sales',
            'leads' => 'view.report.leads', 'time' => 'view.report.time',
            'tickets' => 'view.report.tickets', 'profitability' => 'view.report.project_profitability',
            'expenses' => 'view.report.expenses',
        ][$report] ?? abort(404);

        if (! auth()->user()->can($perm)) {
            abort(403);
        }

        return match ($report) {
            'sales' => $this->sales(),
            'aging' => $this->aging(),
            'leads' => $this->leads(),
            'time' => $this->time($request),
            'tickets' => $this->tickets(),
            'profitability' => $this->profitability(),
            'expenses' => $this->expenses(),
        };
    }

    private function view(string $title, string $icon, array $cards, ?array $chart, array $table)
    {
        return view('tabler.reports.show', compact('title', 'icon', 'cards', 'chart', 'table'));
    }

    private function rupiah(float $v): string
    {
        return 'Rp '.number_format($v, 0, ',', '.');
    }

    private function sales()
    {
        $months = [];
        $paid = [];
        for ($i = 11; $i >= 0; $i--) {
            $d = now()->startOfMonth()->subMonths($i);
            $months[] = $d->translatedFormat('M Y');
            $paid[] = (int) Invoice::where('status', 'paid')
                ->whereMonth('invoice_date', $d->month)->whereYear('invoice_date', $d->year)->sum('total');
        }
        $outstanding = (int) Invoice::whereIn('status', ['sent', 'partial', 'overdue'])->sum('balance_due');
        $cards = [
            ['label' => 'Lunas 12 bulan', 'value' => $this->rupiah(array_sum($paid)), 'color' => 'green'],
            ['label' => 'Piutang berjalan', 'value' => $this->rupiah($outstanding), 'color' => 'yellow'],
            ['label' => 'Rata-rata / bulan', 'value' => $this->rupiah(round(array_sum($paid) / 12)), 'color' => 'blue'],
        ];
        $rows = Invoice::with('client')->where('status', 'paid')->orderByDesc('invoice_date')->limit(15)->get()
            ->map(fn ($i) => [$i->number, $i->client?->company_name ?? '—', $i->invoice_date?->translatedFormat('d M Y'), $this->rupiah((float) $i->total)]);

        return $this->view('Laporan penjualan', 'chart-bar', $cards,
            ['type' => 'bar', 'labels' => $months, 'label' => 'Lunas (Rp)', 'data' => $paid],
            ['head' => ['Nomor', 'Klien', 'Tanggal', 'Total'], 'rows' => $rows]);
    }

    private function aging()
    {
        $buckets = ['not_due' => ['Belum jatuh tempo', 0, 0], '1_30' => ['1–30 hari', 0, 0], '31_60' => ['31–60 hari', 0, 0], '61_90' => ['61–90 hari', 0, 0], '90_plus' => ['> 90 hari', 0, 0]];
        $invoices = Invoice::whereIn('status', ['sent', 'partial', 'overdue'])->get(['due_date', 'balance_due']);
        foreach ($invoices as $inv) {
            $days = now()->startOfDay()->diffInDays($inv->due_date?->startOfDay() ?? now(), false);
            $overdue = $days < 0 ? -$days : 0;
            $key = $overdue === 0 ? 'not_due' : ($overdue <= 30 ? '1_30' : ($overdue <= 60 ? '31_60' : ($overdue <= 90 ? '61_90' : '90_plus')));
            $buckets[$key][1]++;
            $buckets[$key][2] += (float) $inv->balance_due;
        }
        $cards = array_map(fn ($b) => ['label' => $b[0], 'value' => $this->rupiah($b[2])." ({$b[1]})", 'color' => 'blue'], array_values($buckets));
        $top = Invoice::with('client')->whereIn('status', ['sent', 'partial', 'overdue'])
            ->selectRaw('client_id, COUNT(*) as cnt, SUM(balance_due) as total')->groupBy('client_id')
            ->orderByDesc('total')->limit(10)->get()
            ->map(fn ($r) => [$r->client?->company_name ?? '—', $r->cnt, $this->rupiah((float) $r->total)]);

        return $this->view('Umur piutang', 'clock', $cards,
            ['type' => 'bar', 'labels' => array_column(array_values($buckets), 0), 'label' => 'Saldo (Rp)', 'data' => array_map(fn ($b) => (int) $b[2], array_values($buckets))],
            ['head' => ['Klien', 'Faktur', 'Total'], 'rows' => $top]);
    }

    private function leads()
    {
        $byStatus = LeadStatus::orderBy('order')->get()->map(function ($s) {
            $count = Lead::where('lead_status_id', $s->id)->count();

            return [$s->name, $count];
        });
        $total = Lead::count();
        $converted = Lead::whereNotNull('converted_at')->count();
        $rate = $total > 0 ? round($converted / $total * 100, 1) : 0;
        $months = [];
        $new = [];
        for ($i = 5; $i >= 0; $i--) {
            $d = now()->startOfMonth()->subMonths($i);
            $months[] = $d->translatedFormat('M Y');
            $new[] = Lead::whereMonth('created_at', $d->month)->whereYear('created_at', $d->year)->count();
        }
        $cards = [
            ['label' => 'Total prospek', 'value' => (string) $total, 'color' => 'blue'],
            ['label' => 'Tingkat konversi', 'value' => $rate.'%', 'color' => 'green'],
            ['label' => 'Baru bulan ini', 'value' => (string) ($new[5] ?? 0), 'color' => 'azure'],
        ];

        return $this->view('Laporan prospek', 'sparkles', $cards,
            ['type' => 'bar', 'labels' => $months, 'label' => 'Prospek baru', 'data' => $new],
            ['head' => ['Status', 'Jumlah'], 'rows' => $byStatus]);
    }

    private function time(Request $request)
    {
        $month = $request->get('month', now()->format('Y-m'));
        [$y, $m] = array_map('intval', explode('-', $month) + [0, 0]);
        if (! $m) {
            [$y, $m] = [now()->year, now()->month];
        }
        $q = TimeEntry::whereYear('start_at', $y)->whereMonth('start_at', $m);
        $totalMin = (int) (clone $q)->sum('minutes');
        $billMin = (int) (clone $q)->where('is_billable', true)->sum('minutes');
        $byUser = TimeEntry::with('user')->selectRaw('user_id, SUM(minutes) as mins')->whereYear('start_at', $y)->whereMonth('start_at', $m)
            ->groupBy('user_id')->orderByDesc('mins')->limit(10)->get()
            ->map(fn ($r) => [$r->user?->name ?? '—', round($r->mins / 60, 1).' jam']);
        $cards = [
            ['label' => 'Periode', 'value' => sprintf('%04d-%02d', $y, $m), 'color' => 'blue'],
            ['label' => 'Total jam', 'value' => round($totalMin / 60, 1).' jam', 'color' => 'green'],
            ['label' => 'Billable', 'value' => round($billMin / 60, 1).' jam', 'color' => 'azure'],
        ];

        return view('tabler.reports.time', compact('cards', 'byUser', 'month', 'y', 'm') + ['title' => 'Laporan waktu', 'icon' => 'clock']);
    }

    private function tickets()
    {
        $byStatus = TicketStatus::orderBy('order')->get()
            ->map(fn ($s) => [$s->name, Ticket::where('status_id', $s->id)->whereNull('closed_at')->count()]);
        $byPriority = TicketPriority::orderBy('order')->get()
            ->map(fn ($p) => [$p->name, Ticket::where('priority_id', $p->id)->whereNull('closed_at')->count()]);
        $responses = Ticket::whereNotNull('first_response_at')->whereNotNull('created_at')
            ->whereMonth('created_at', now()->month)
            ->get(['created_at', 'first_response_at']);
        $avgMin = $responses->isNotEmpty()
            ? $responses->avg(fn ($t) => $t->created_at->diffInMinutes($t->first_response_at))
            : null;
        $cards = [
            ['label' => 'Terbuka', 'value' => (string) Ticket::whereNull('resolved_at')->whereNull('closed_at')->count(), 'color' => 'red'],
            ['label' => 'Selesai bulan ini', 'value' => (string) Ticket::whereMonth('resolved_at', now()->month)->whereYear('resolved_at', now()->year)->count(), 'color' => 'green'],
            ['label' => 'Rata-rata respons', 'value' => $avgMin ? round($avgMin / 60, 1).' jam' : '—', 'color' => 'blue'],
        ];

        return $this->view('Laporan tiket', 'ticket', $cards,
            ['type' => 'doughnut', 'labels' => $byStatus->pluck(0)->all(), 'label' => 'Tiket terbuka', 'data' => $byStatus->pluck(1)->all()],
            ['head' => ['Prioritas', 'Terbuka'], 'rows' => $byPriority]);
    }

    private function profitability()
    {
        $rows = Project::withCount([])
            ->get()->map(function ($p) {
                $revenue = (float) Invoice::where('project_id', $p->id)->whereNotIn('status', ['void', 'draft', 'cancelled'])->sum('total');
                $cost = (float) Expense::where('project_id', $p->id)->sum('amount');
                $profit = $revenue - $cost;

                return [$p->name, $this->rupiah($revenue), $this->rupiah($cost), $this->rupiah($profit), $profit];
            })->sortByDesc(4)->values()->take(15);
        $cards = [
            ['label' => 'Proyek dihitung', 'value' => (string) $rows->count(), 'color' => 'blue'],
            ['label' => 'Total profit', 'value' => $this->rupiah($rows->sum(4)), 'color' => 'green'],
        ];

        return $this->view('Profitabilitas proyek', 'trending-up', $cards,
            ['type' => 'bar', 'labels' => $rows->pluck(0)->all(), 'label' => 'Profit (Rp)', 'data' => $rows->pluck(4)->map(fn ($v) => (int) $v)->all()],
            ['head' => ['Proyek', 'Pendapatan', 'Biaya', 'Profit'], 'rows' => $rows->map(fn ($r) => [$r[0], $r[1], $r[2], $r[3]])]);
    }

    private function expenses()
    {
        $byCat = ExpenseCategory::orderBy('name')->get()->map(function ($c) {
            return [$c->name, (int) Expense::where('expense_category_id', $c->id)->sum('amount')];
        })->filter(fn ($r) => $r[1] > 0)->values();
        $months = [];
        $totals = [];
        for ($i = 5; $i >= 0; $i--) {
            $d = now()->startOfMonth()->subMonths($i);
            $months[] = $d->translatedFormat('M Y');
            $totals[] = (int) Expense::whereMonth('expense_date', $d->month)->whereYear('expense_date', $d->year)->sum('amount');
        }
        $cards = [
            ['label' => 'Total 6 bulan', 'value' => $this->rupiah(array_sum($totals)), 'color' => 'pink'],
            ['label' => 'Bulan ini', 'value' => $this->rupiah(end($totals)), 'color' => 'orange'],
        ];

        return $this->view('Laporan beban', 'cash', $cards,
            ['type' => 'bar', 'labels' => $months, 'label' => 'Beban (Rp)', 'data' => $totals],
            ['head' => ['Kategori', 'Total'], 'rows' => $byCat->map(fn ($r) => [$r[0], $this->rupiah($r[1])])]);
    }
}
