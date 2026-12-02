<?php

namespace Tests\Feature;

use App\Http\Middleware\RequirePair;
use App\Models\Client;
use App\Models\Currency;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TablerClientsTest extends TestCase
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

    public function test_guest_dialihkan_ke_login(): void
    {
        $this->get('/t/clients')->assertRedirect('/login');
    }

    public function test_tanpa_izin_mendapat_403(): void
    {
        $staff = User::factory()->create(['is_active' => true, 'two_factor_secret' => null]);
        $staff->assignRole('staff'); // staff hanya punya view.client, tanpa view_any

        $this->actingAs($staff)->get('/t/clients')->assertForbidden();
    }

    public function test_index_menampilkan_data_dan_paginasi(): void
    {
        Client::factory()->count(20)->create();

        $response = $this->actingAs($this->owner())->get('/t/clients');
        $response->assertOk();
        $response->assertSee('Menampilkan 1–15 dari 20 klien');
    }

    public function test_pencarian_dan_filter_status(): void
    {
        Client::factory()->create(['company_name' => 'UnikCari Corp', 'status' => 'active']);
        Client::factory()->create(['company_name' => 'Lainnya', 'status' => 'inactive']);

        $this->actingAs($this->owner())->get('/t/clients?q=UnikCari')
            ->assertOk()->assertSee('UnikCari Corp')->assertDontSee('Lainnya');

        $this->actingAs($this->owner())->get('/t/clients?status=inactive')
            ->assertOk()->assertSee('Lainnya')->assertDontSee('UnikCari Corp');
    }

    public function test_validasi_store(): void
    {
        $currency = Currency::factory()->create();

        $response = $this->actingAs($this->owner())->from('/t/clients/create')->post('/t/clients', [
            'company_name' => '',
            'website' => 'http://',
            'status' => 'ngawur',
            'default_currency_id' => $currency->id,
            'default_language' => 'id',
        ]);

        $response->assertRedirect('/t/clients/create');
        $response->assertSessionHasErrors(['company_name', 'website', 'status']);
        $this->assertDatabaseCount('clients', 0);
    }

    public function test_store_membuat_klien_dan_redirect(): void
    {
        $currency = Currency::factory()->create();
        $manager = User::factory()->create();

        $response = $this->actingAs($this->owner())->post('/t/clients', [
            'company_name' => 'PT Tabler Murni',
            'industry' => 'Teknologi',
            'website' => 'tabler-murni.id',
            'phone' => '021-123',
            'account_manager_id' => $manager->id,
            'default_currency_id' => $currency->id,
            'default_language' => 'id',
            'status' => 'prospect',
            'billing_country' => 'ID',
            'notes' => 'PoC',
        ]);

        $response->assertRedirect('/t/clients');
        $this->assertDatabaseHas('clients', ['company_name' => 'PT Tabler Murni', 'website' => 'https://tabler-murni.id']);
    }

    public function test_update_dan_soft_delete(): void
    {
        $client = Client::factory()->create(['company_name' => 'Lama']);

        $this->actingAs($this->owner())->put("/t/clients/{$client->id}", [
            'company_name' => 'Baru',
            'default_currency_id' => $client->default_currency_id,
            'default_language' => 'id',
            'status' => 'active',
        ])->assertRedirect('/t/clients');
        $this->assertDatabaseHas('clients', ['id' => $client->id, 'company_name' => 'Baru']);

        $this->actingAs($this->owner())->delete("/t/clients/{$client->id}")->assertRedirect('/t/clients');
        $this->assertSoftDeleted('clients', ['id' => $client->id]);
    }
}
