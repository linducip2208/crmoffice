<?php

namespace Tests\Feature;

use App\Http\Middleware\RequirePair;
use App\Models\Client;
use App\Models\CreditNote;
use App\Models\Currency;
use App\Models\Department;
use App\Models\Discussion;
use App\Models\Invoice;
use App\Models\Item;
use App\Models\Lead;
use App\Models\LeadStatus;
use App\Models\Project;
use App\Models\Provider;
use App\Models\Setting;
use App\Models\Task;
use App\Models\Ticket;
use App\Models\TicketPriority;
use App\Models\TicketStatus;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class TablerPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(RequirePair::class);
        $this->seed([PermissionSeeder::class, RoleSeeder::class]);
    }

    private function owner(): User
    {
        $owner = User::factory()->create(['is_active' => true, 'two_factor_secret' => null]);
        $owner->assignRole('owner');

        return $owner;
    }

    private function accountant(): User
    {
        $user = User::factory()->create(['is_active' => true, 'two_factor_secret' => null]);
        $user->assignRole('accountant');

        return $user;
    }

    public function test_tamu_dialihkan_dan_dashboard_owner_ok(): void
    {
        $this->get('/t')->assertRedirect('/login');
        $this->get('/t/reports/sales')->assertRedirect('/login');
        $this->actingAs($this->owner())->get('/t')->assertOk()->assertSee('Dasbor');
    }

    public function test_laporan_butuh_izin_spesifik(): void
    {
        $this->actingAs($this->accountant())->get('/t/reports/sales')->assertOk();
        $this->actingAs($this->accountant())->get('/t/reports/leads')->assertForbidden();
    }

    public function test_semua_laporan_merender_untuk_owner(): void
    {
        $this->actingAs($this->owner());
        foreach (['sales', 'aging', 'leads', 'time', 'tickets', 'profitability', 'expenses'] as $report) {
            $this->get(route('t.reports.show', $report))->assertOk();
        }
        $this->assertTrue(true);
    }

    public function test_kanban_dan_pindah_status(): void
    {
        $owner = $this->owner();
        $s1 = LeadStatus::create(['name' => 'Baru', 'color' => '#3b82f6', 'order' => 0]);
        $s2 = LeadStatus::create(['name' => 'Lanjut', 'color' => '#10b981', 'order' => 1]);
        $lead = Lead::factory()->create(['lead_status_id' => $s1->id]);

        $this->actingAs($owner)->get('/t/kanban')->assertOk()->assertSee($s1->name);

        $this->actingAs($owner)->postJson('/t/kanban/move', ['lead_id' => $lead->id, 'status_id' => $s2->id])
            ->assertOk()->assertJson(['ok' => true]);
        $this->assertDatabaseHas('leads', ['id' => $lead->id, 'lead_status_id' => $s2->id]);
    }

    public function test_gantt_dan_update_tanggal(): void
    {
        $owner = $this->owner();
        $project = Project::factory()->create(['status' => 'in_progress']);
        $task = Task::factory()->create(['project_id' => $project->id, 'status' => 'todo']);

        $this->actingAs($owner)->get('/t/gantt')->assertOk()->assertSee($project->name);

        $this->actingAs($owner)->postJson('/t/gantt/move', [
            'task_id' => $task->id, 'start' => now()->toDateString(), 'end' => now()->addDays(5)->toDateString(),
        ])->assertOk();
        $this->assertDatabaseHas('tasks', ['id' => $task->id]);
    }

    public function test_kalender_audit_dan_pengiriman(): void
    {
        $owner = $this->owner();
        $this->actingAs($owner)->get('/t/calendar')->assertOk();
        $this->actingAs($owner)->get('/t/audit-log')->assertOk();
        $this->actingAs($owner)->get('/t/webhook-deliveries')->assertOk();

        $staff = User::factory()->create(['is_active' => true, 'two_factor_secret' => null]);
        $staff->assignRole('staff');
        $this->actingAs($staff)->get('/t/audit-log')->assertForbidden();
        $this->actingAs($staff)->get('/t/settings')->assertForbidden();
    }

    public function test_profil_dan_notifikasi(): void
    {
        $owner = $this->owner();
        $this->actingAs($owner)->get('/t/profile')->assertOk()->assertSee('Notifikasi');

        $this->actingAs($owner)->put('/t/profile', [
            'name' => 'Nama Baru', 'email' => $owner->email, 'locale' => 'en', 'timezone' => 'Asia/Jakarta',
            'notif' => ['task.assigned|database'],
        ])->assertRedirect('/t/profile');
        $this->assertDatabaseHas('users', ['id' => $owner->id, 'name' => 'Nama Baru']);
        $this->assertTrue(auth()->user()->fresh()->notification_preferences['task.assigned']['database']);
    }

    public function test_pengaturan_dan_ai_toggle(): void
    {
        Setting::create(['key' => 'app.tagline', 'value' => 'lama', 'type' => 'string', 'group' => 'umum', 'is_encrypted' => false]);
        $provider = Provider::create(['name' => 'LLM X', 'type' => 'llm', 'api_format' => 'openai_compatible', 'priority' => 0, 'is_active' => false]);

        $this->actingAs($this->owner())->get('/t/settings')->assertOk();
        $this->actingAs($this->owner())->put('/t/settings', ['s_'.$provider->id => 'x'])->assertRedirect();
        $this->actingAs($this->owner())->get('/t/ai-settings')->assertOk()->assertSee('LLM X');

        $this->actingAs($this->owner())->post("/t/ai-settings/{$provider->id}/toggle")->assertRedirect('/t/ai-settings');
        $this->assertTrue($provider->fresh()->is_active);
    }

    public function test_webtolead_terbuka(): void
    {
        $this->actingAs($this->owner())->get(route('t.webtolead'))->assertOk()->assertSee('/api/v1/public/leads');
    }

    public function test_detail_tiket_diskusi_invoice_dan_aksi(): void
    {
        $owner = $this->owner();
        $dept = Department::firstOrCreate(['name' => 'Umum']);
        $pri = TicketPriority::firstOrCreate(['name' => 'Sedang'], ['color' => '#6b7280', 'order' => 0]);
        $sta = TicketStatus::firstOrCreate(['name' => 'Terbuka'], ['color' => '#3b82f6', 'order' => 0]);
        $ticket = Ticket::create(['number' => 'TCK-'.uniqid(), 'subject' => 'Butuh bantuan', 'department_id' => $dept->id, 'priority_id' => $pri->id, 'status_id' => $sta->id]);

        $this->actingAs($owner)->get(route('t.crud.show', ['tickets', $ticket->id]))->assertOk()->assertSee('Butuh bantuan');
        $this->actingAs($owner)->post(route('t.tickets.reply', $ticket), ['body' => 'Kami bantu ya'])->assertRedirect();
        $this->assertDatabaseHas('ticket_replies', ['ticket_id' => $ticket->id, 'body' => 'Kami bantu ya']);
        $s2 = TicketStatus::create(['name' => 'Selesai X', 'color' => '#10b981', 'order' => 99]);
        $this->actingAs($owner)->post(route('t.tickets.status', $ticket), ['status_id' => $s2->id])->assertRedirect();
        $this->assertEquals($s2->id, $ticket->fresh()->status_id);

        $discussion = Discussion::create(['project_id' => Project::factory()->create()->id, 'subject' => 'Diskusi X']);
        $this->actingAs($owner)->get(route('t.crud.show', ['discussions', $discussion->id]))->assertOk();
        $this->actingAs($owner)->post(route('t.discussions.reply', $discussion), ['body' => 'Setuju'])->assertRedirect();
        $this->assertDatabaseHas('discussion_replies', ['discussion_id' => $discussion->id, 'body' => 'Setuju']);

        $currency = Currency::firstOrCreate(['code' => 'IDR'], ['name' => 'Rupiah', 'symbol' => 'Rp', 'exchange_rate' => 1, 'decimal_separator' => ',', 'thousand_separator' => '.']);
        $invoice = Invoice::create(['number' => 'INV-D-'.uniqid(), 'client_id' => Client::factory()->create()->id, 'invoice_date' => now()->toDateString(), 'due_date' => now()->addDays(7)->toDateString(), 'currency_id' => $currency->id, 'status' => 'sent', 'public_token' => Str::random(40)]);
        $this->actingAs($owner)->get(route('t.crud.show', ['invoices', $invoice->id]))->assertOk()->assertSee('Catat pembayaran');
        $this->actingAs($owner)->post(route('t.invoices.pay', $invoice), ['amount' => 50000, 'method' => 'transfer', 'paid_at' => now()->toDateTimeString()])->assertRedirect();
        $this->assertDatabaseHas('payments', ['invoice_id' => $invoice->id, 'amount' => 50000]);
        $this->assertEquals(50000.0, (float) $invoice->fresh()->paid_total);
    }

    public function test_terapkan_nota_kredit(): void
    {
        $owner = $this->owner();
        $currency = Currency::firstOrCreate(['code' => 'IDR'], ['name' => 'Rupiah', 'symbol' => 'Rp', 'exchange_rate' => 1, 'decimal_separator' => ',', 'thousand_separator' => '.']);
        $client = Client::factory()->create();
        $invoice = Invoice::create(['number' => 'INV-CN-'.uniqid(), 'client_id' => $client->id, 'invoice_date' => now()->toDateString(), 'due_date' => now()->addDays(7)->toDateString(), 'currency_id' => $currency->id, 'status' => 'sent', 'balance_due' => 80000, 'public_token' => Str::random(40)]);
        $cn = CreditNote::create(['number' => 'CN-'.uniqid(), 'client_id' => $client->id, 'issue_date' => now()->toDateString(), 'total' => 50000, 'applied_total' => 0, 'refunded_total' => 0, 'currency_id' => $currency->id, 'status' => 'open']);

        $this->actingAs($owner)->post(route('t.invoices.applyCredit', $invoice), ['credit_note_id' => $cn->id, 'amount' => 30000])->assertRedirect();
        $this->assertDatabaseHas('credit_note_invoices', ['credit_note_id' => $cn->id, 'invoice_id' => $invoice->id, 'amount_applied' => 30000]);
        $this->assertEquals(30000.0, (float) $cn->fresh()->applied_total);
        $this->assertEquals('open', $cn->fresh()->status);

        // Sisa habis -> status applied; nominal berlebih ditolak
        $this->actingAs($owner)->post(route('t.invoices.applyCredit', $invoice), ['credit_note_id' => $cn->id, 'amount' => 999999])->assertSessionHasErrors();
        $this->actingAs($owner)->post(route('t.invoices.applyCredit', $invoice), ['credit_note_id' => $cn->id, 'amount' => 20000])->assertRedirect();
        $this->assertEquals('applied', $cn->fresh()->status);
    }

    public function test_invoice_dengan_item_menghitung_ulang_total(): void
    {
        $owner = $this->owner();
        $currency = Currency::firstOrCreate(['code' => 'IDR'], ['name' => 'Rupiah', 'symbol' => 'Rp', 'exchange_rate' => 1, 'decimal_separator' => ',', 'thousand_separator' => '.']);
        $client = Client::factory()->create();
        $item = Item::create(['name' => 'Jasa Test', 'default_price' => 50000, 'is_active' => true]);

        $response = $this->actingAs($owner)->post('/t/r/invoices', [
            'number' => 'INV-TEST-1',
            'client_id' => $client->id,
            'invoice_date' => now()->toDateString(),
            'due_date' => now()->addDays(14)->toDateString(),
            'currency_id' => $currency->id,
            'status' => 'draft',
            'items' => [[
                'item_id' => $item->id, 'description' => 'Jasa X', 'quantity' => 2,
                'unit_price' => 50000, 'discount_pct' => 10,
            ]],
        ]);
        $response->assertRedirect(route('t.crud.index', 'invoices'));

        $invoice = Invoice::where('number', 'INV-TEST-1')->first();
        $this->assertNotNull($invoice);
        $this->assertEquals(90000, (float) $invoice->items()->first()->line_total);
        $this->assertEquals(90000, (float) $invoice->fresh()->subtotal);
    }
}
