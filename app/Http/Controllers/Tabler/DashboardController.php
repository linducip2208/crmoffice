<?php

namespace App\Http\Controllers\Tabler;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Project;
use App\Models\Task;
use App\Models\Ticket;
use Illuminate\Support\Facades\Gate;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $can = fn (string $model, string $ability = 'viewAny') => ! Gate::getPolicyFor($model) || Gate::allows($ability, $model);

        $kpis = [];
        if ($can(Invoice::class)) {
            $kpis[] = ['label' => 'Pendapatan bulan ini', 'value' => 'Rp '.number_format((float) Invoice::where('status', 'paid')->whereMonth('invoice_date', now()->month)->whereYear('invoice_date', now()->year)->sum('total'), 0, ',', '.'), 'icon' => 'currency-dollar', 'color' => 'green'];
            $kpis[] = ['label' => 'Piutang berjalan', 'value' => 'Rp '.number_format((float) Invoice::whereIn('status', ['sent', 'partial', 'overdue'])->sum('balance_due'), 0, ',', '.'), 'icon' => 'clock', 'color' => 'yellow'];
        }
        if ($can(Lead::class)) {
            $kpis[] = ['label' => 'Prospek baru (7 hari)', 'value' => (string) Lead::where('created_at', '>=', now()->subDays(7))->count(), 'icon' => 'sparkles', 'color' => 'blue'];
        }
        if ($can(Ticket::class)) {
            $kpis[] = ['label' => 'Tiket terbuka', 'value' => (string) Ticket::whereNull('resolved_at')->whereNull('closed_at')->count(), 'icon' => 'ticket', 'color' => 'red'];
        }
        if ($can(Project::class)) {
            $kpis[] = ['label' => 'Proyek aktif', 'value' => (string) Project::whereIn('status', ['not_started', 'in_progress', 'on_hold'])->count(), 'icon' => 'briefcase', 'color' => 'azure'];
        }
        if ($can(Task::class)) {
            $kpis[] = ['label' => 'Tugas jatuh tempo', 'value' => (string) Task::where('due_date', '<', now())->whereNotIn('status', ['done', 'cancelled'])->count(), 'icon' => 'alert-triangle', 'color' => 'orange'];
        }
        if ($can(Expense::class)) {
            $kpis[] = ['label' => 'Beban bulan ini', 'value' => 'Rp '.number_format((float) Expense::whereMonth('expense_date', now()->month)->whereYear('expense_date', now()->year)->sum('amount'), 0, ',', '.'), 'icon' => 'cash', 'color' => 'pink'];
        }
        if ($can(Client::class)) {
            $kpis[] = ['label' => 'Total klien', 'value' => (string) Client::count(), 'icon' => 'building', 'color' => 'teal'];
        }

        $recent = [];
        if ($can(Lead::class)) {
            $recent['Prospek terbaru'] = Lead::orderByDesc('id')->limit(5)->get(['id', 'name', 'company', 'created_at']);
        }
        if ($can(Invoice::class)) {
            $recent['Faktur menunggu'] = Invoice::whereIn('status', ['sent', 'partial', 'overdue'])->orderByDesc('id')->limit(5)->get(['id', 'number', 'total', 'status']);
        }

        return view('tabler.dashboard', compact('kpis', 'recent'));
    }
}
