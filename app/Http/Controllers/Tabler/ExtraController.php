<?php

namespace App\Http\Controllers\Tabler;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\CalendarEvent;
use App\Models\CreditNote;
use App\Models\Discussion;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\LeadStatus;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Provider;
use App\Models\Setting;
use App\Models\Task;
use App\Models\Ticket;
use App\Models\Webhook;
use App\Models\WebhookDelivery;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ExtraController extends Controller
{
    private function staffOnly(): void
    {
        abort_unless(auth()->check(), 403);
    }

    private function adminOnly(): void
    {
        abort_unless(auth()->user()?->hasAnyRole(['owner', 'admin']), 403);
    }

    // Halaman masuk Tabler (tampilan saja; backend auth tetap LoginController yang sudah ada)
    public function login()
    {
        return view('tabler.auth.login');
    }

    // ---------- Kanban prospek ----------
    public function kanban()
    {
        Gate::authorize('viewAny', Lead::class);
        $columns = LeadStatus::orderBy('order')->get()->map(function ($s) {
            $leads = Lead::where('lead_status_id', $s->id)->whereNull('converted_at')
                ->with('source', 'assignedTo')->orderByDesc('estimated_value')->limit(50)->get();

            return ['status' => $s, 'leads' => $leads, 'total' => (float) $leads->sum('estimated_value')];
        });

        return view('tabler.kanban', compact('columns'));
    }

    public function kanbanMove(Request $request)
    {
        $data = $request->validate([
            'lead_id' => 'required|exists:leads,id',
            'status_id' => 'required|exists:lead_statuses,id',
        ]);
        $lead = Lead::findOrFail($data['lead_id']);
        Gate::authorize('update', $lead);
        $lead->update(['lead_status_id' => $data['status_id']]);

        return response()->json(['ok' => true]);
    }

    // ---------- Gantt proyek ----------
    public function gantt()
    {
        Gate::authorize('viewAny', Project::class);
        $projects = Project::whereIn('status', ['not_started', 'in_progress', 'on_hold'])
            ->with(['tasks' => fn ($q) => $q->orderBy('start_date')])->orderByDesc('id')->limit(10)->get()
            ->map(fn ($p) => [
                'id' => $p->id, 'name' => $p->name, 'status' => $p->status,
                'tasks' => $p->tasks->map(fn ($t) => [
                    'id' => $t->id,
                    'title' => $t->title,
                    'start' => ($t->start_date ?? $t->created_at)->toDateString(),
                    'end' => ($t->due_date ?? ($t->start_date ?? $t->created_at)->addDays(7))->toDateString(),
                    'progress' => ['todo' => 0, 'in_progress' => 50, 'in_review' => 80, 'done' => 100, 'cancelled' => 0][$t->status] ?? 0,
                ])->values(),
            ]);

        return view('tabler.gantt', compact('projects'));
    }

    public function ganttMove(Request $request)
    {
        $data = $request->validate([
            'task_id' => 'required|exists:tasks,id',
            'start' => 'required|date',
            'end' => 'required|date|after_or_equal:start',
        ]);
        $task = Task::findOrFail($data['task_id']);
        Gate::authorize('update', $task);
        $task->update(['start_date' => $data['start'], 'due_date' => $data['end']]);

        return response()->json(['ok' => true]);
    }

    // ---------- Kalender ----------
    public function calendar(Request $request)
    {
        $this->staffOnly();
        $month = $request->get('month', now()->format('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = now()->format('Y-m');
        }
        [$y, $m] = array_map('intval', explode('-', $month));
        $start = Carbon::create($y, $m, 1)->startOfDay();
        $end = (clone $start)->endOfMonth()->endOfDay();
        $events = CalendarEvent::with('user')->where(function ($q) use ($start, $end) {
            $q->whereBetween('starts_at', [$start, $end])->orWhereBetween('ends_at', [$start, $end]);
        })->orderBy('starts_at')->get()->groupBy(fn ($e) => $e->starts_at->toDateString());

        $first = (clone $start)->startOfWeek(Carbon::MONDAY);
        $weeks = [];
        $cursor = $first->copy();
        while ($cursor->lte($end) || count($weeks) < 6) {
            $week = [];
            for ($i = 0; $i < 7; $i++) {
                $week[] = ['date' => $cursor->copy(), 'events' => $events->get($cursor->toDateString(), collect()), 'outside' => $cursor->month !== $m];
                $cursor->addDay();
            }
            $weeks[] = $week;
            if ($cursor->gt($end) && $cursor->dayOfWeekIso === 1) {
                break;
            }
        }

        return view('tabler.calendar', compact('weeks', 'y', 'm', 'start'));
    }

    // ---------- Audit log (read-only) ----------
    public function auditLog(Request $request)
    {
        $this->adminOnly();
        $logs = AuditLog::with('user')->orderByDesc('id')->paginate(20)->withQueryString();

        return view('tabler.audit', compact('logs'));
    }

    // ---------- Pengiriman webhook (read-only) ----------
    public function deliveries()
    {
        $this->adminOnly();
        $rows = WebhookDelivery::with('webhook')->orderByDesc('delivered_at')->orderByDesc('id')->paginate(20)->withQueryString();

        return view('tabler.deliveries', compact('rows'));
    }

    // ---------- Profil ----------
    public function profile()
    {
        $this->staffOnly();
        $keys = $this->notifKeys();

        return view('tabler.profile', ['user' => auth()->user(), 'keys' => $keys]);
    }

    public function profileUpdate(Request $request)
    {
        $user = auth()->user();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
            'phone' => 'nullable|string|max:40',
            'job_title' => 'nullable|string|max:120',
            'locale' => 'required|in:id,en',
            'timezone' => 'required|string|max:60',
            'password' => 'nullable|string|min:8',
        ]);
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }
        $prefs = $user->notification_preferences ?? [];
        $checked = collect($request->input('notif', []));
        foreach ($this->notifKeys() as $k => $label) {
            [$event, $channel] = explode('|', $k);
            $prefs[$event][$channel] = $checked->contains($k);
        }
        $data['notification_preferences'] = $prefs;
        $user->update($data);

        return redirect()->route('t.profile')->with('success', 'Profil berhasil diperbarui.');
    }

    private function notifKeys(): array
    {
        $events = ['task.assigned' => 'Tugas', 'ticket.assigned' => 'Tiket', 'invoice.paid' => 'Invoice lunas', 'invoice.overdue' => 'Invoice jatuh tempo', 'contract.expiring' => 'Kontrak kedaluwarsa', 'sla.breached' => 'Pelanggaran SLA', 'lead.created' => 'Prospek baru'];

        $out = [];
        foreach ($events as $event => $label) {
            foreach (['database' => 'Database', 'mail' => 'Email'] as $ch => $chLabel) {
                $out[$event.'|'.$ch] = $label.' · '.$chLabel;
            }
        }

        return $out;
    }

    // ---------- Pengaturan ----------
    public function settings()
    {
        $this->adminOnly();
        $groups = Setting::orderBy('group')->orderBy('key')->get()->groupBy('group');

        return view('tabler.settings', compact('groups'));
    }

    public function settingsUpdate(Request $request)
    {
        $this->adminOnly();
        foreach (Setting::where('is_encrypted', false)->get() as $setting) {
            $field = 's_'.$setting->id;
            if (! $request->has($field)) {
                continue;
            }
            $value = $request->input($field);
            if ($setting->type === 'bool' || $setting->type === 'boolean') {
                $value = $request->boolean($field);
            } elseif ($setting->type === 'int' || $setting->type === 'integer') {
                $request->validate([$field => 'nullable|integer']);
                $value = $value === null || $value === '' ? null : (int) $value;
            }
            $setting->update(['value' => $value]);
        }

        return redirect()->route('t.settings')->with('success', 'Pengaturan disimpan.');
    }

    // ---------- AI ----------
    public function aiSettings()
    {
        $this->adminOnly();
        $providers = Provider::where('type', 'llm')->orderBy('priority')->orderBy('name')->get();

        return view('tabler.ai', compact('providers'));
    }

    public function aiToggle(Provider $provider)
    {
        $this->adminOnly();
        abort_if($provider->type !== 'llm', 404);
        $provider->update(['is_active' => ! $provider->is_active]);

        return redirect()->route('t.ai')->with('success', 'Provider '.($provider->is_active ? 'diaktifkan' : 'dinonaktifkan').'.');
    }

    // ---------- Balasan tiket / diskusi & pembayaran invoice ----------
    public function ticketReply(Request $request, Ticket $ticket)
    {
        Gate::authorize('update', $ticket);
        $data = $request->validate([
            'body' => 'required|string',
            'is_internal' => 'nullable|boolean',
        ]);
        $ticket->replies()->create([
            'body' => $data['body'],
            'user_id' => auth()->id(),
            'is_internal' => (bool) ($data['is_internal'] ?? false),
            'source' => 'web',
        ]);

        return redirect()->route('t.crud.show', ['tickets', $ticket->getKey()])->with('success', 'Balasan terkirim.');
    }

    public function ticketStatus(Request $request, Ticket $ticket)
    {
        Gate::authorize('update', $ticket);
        $data = $request->validate(['status_id' => 'required|exists:ticket_statuses,id']);
        $ticket->update($data);

        return redirect()->route('t.crud.show', ['tickets', $ticket->getKey()])->with('success', 'Status tiket diperbarui.');
    }

    public function discussionReply(Request $request, Discussion $discussion)
    {
        // Tanpa DiscussionPolicy (sama seperti Filament): semua staf terautentikasi boleh membalas.
        $data = $request->validate(['body' => 'required|string']);
        $discussion->replies()->create([
            'body' => $data['body'],
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('t.crud.show', ['discussions', $discussion->getKey()])->with('success', 'Balasan terkirim.');
    }

    public function invoicePay(Request $request, Invoice $invoice)
    {
        Gate::authorize('update', $invoice);
        Gate::authorize('create', Payment::class);
        $data = $request->validate([
            'amount' => 'required|numeric|min:1',
            'method' => 'required|string|max:60',
            'paid_at' => 'required|date',
        ]);
        $invoice->payments()->create([
            'amount' => $data['amount'],
            'currency_id' => $invoice->currency_id,
            'method' => $data['method'],
            'paid_at' => $data['paid_at'],
            'status' => 'completed',
        ]);

        return redirect()->route('t.crud.show', ['invoices', $invoice->getKey()])->with('success', 'Pembayaran dicatat.');
    }

    public function invoiceApplyCredit(Request $request, Invoice $invoice)
    {
        Gate::authorize('update', $invoice);
        $validator = Validator::make($request->all(), [
            'credit_note_id' => 'required|exists:credit_notes,id',
            'amount' => 'required|numeric|min:1',
        ]);
        $validator->after(function ($v) use ($request, $invoice) {
            $credit = CreditNote::find($request->input('credit_note_id'));
            if (! $credit) {
                return;
            }
            if ($credit->status !== 'open') {
                $v->errors()->add('credit_note_id', 'Nota kredit tidak dalam status terbuka.');
            }
            if ($credit->currency_id !== $invoice->currency_id) {
                $v->errors()->add('credit_note_id', 'Mata uang nota kredit berbeda.');
            }
            $remaining = (float) $credit->total - (float) $credit->applied_total;
            if ((float) $request->input('amount') > $remaining) {
                $v->errors()->add('amount', 'Nominal melebihi sisa nota kredit.');
            }
            if ((float) $request->input('amount') > (float) $invoice->balance_due) {
                $v->errors()->add('amount', 'Nominal melebihi sisa tagihan.');
            }
        });
        $data = $validator->validate();
        $credit = CreditNote::findOrFail($data['credit_note_id']);

        DB::transaction(function () use ($credit, $invoice, $data) {
            $invoice->creditNotes()->attach($credit->getKey(), [
                'amount_applied' => $data['amount'],
                'applied_at' => now(),
            ]);
            $credit->increment('applied_total', $data['amount']);
            if ((float) $credit->fresh()->applied_total >= (float) $credit->total) {
                $credit->update(['status' => 'applied']);
            }
        });

        return redirect()->route('t.crud.show', ['invoices', $invoice->getKey()])->with('success', 'Nota kredit diterapkan.');
    }

    // ---------- Web-to-lead ----------
    public function webToLead()
    {
        Gate::authorize('viewAny', Lead::class);
        $endpoint = url('/api/v1/public/leads');

        return view('tabler.webtolead', compact('endpoint'));
    }
}
