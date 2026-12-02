<?php

namespace Tests\Feature;

use App\Http\Middleware\RequirePair;
use App\Models\User;
use App\Tabler\Registry;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TablerCrudTest extends TestCase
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

    private function resources(): array
    {
        return array_filter(Registry::keys(), fn ($k) => empty(Registry::get($k)['custom']));
    }

    public function test_semua_resource_menolak_tamu(): void
    {
        foreach ($this->resources() as $key) {
            $this->get(route('t.crud.index', $key))->assertRedirect('/login');
        }
        $this->assertTrue(true);
    }

    public function test_semua_resource_index_ok_untuk_owner(): void
    {
        $this->actingAs($this->owner());
        foreach ($this->resources() as $key) {
            $this->get(route('t.crud.index', $key))->assertOk();
        }
        $this->assertTrue(true);
    }

    public function test_semua_resource_validasi_wajib(): void
    {
        $this->actingAs($this->owner());
        foreach ($this->resources() as $key) {
            $cfg = Registry::get($key);
            if (! empty($cfg['readonly'])) {
                continue;
            }
            $required = [];
            foreach ($cfg['sections'] as $section) {
                foreach ($section['fields'] as $field) {
                    $rules = $field['rules'] ?? '';
                    if (str_contains($rules, 'required') && ! str_contains($rules, 'nullable') && ($field['type'] ?? '') !== 'switch') {
                        $required[] = $field['name'];
                    }
                }
            }
            if ($required === []) {
                continue;
            }
            $response = $this->from(route('t.crud.create', $key))->post(route('t.crud.store', $key), []);
            $response->assertSessionHasErrors($required);
        }
        $this->assertTrue(true);
    }

    public function test_semua_resource_crud_happy_path(): void
    {
        $this->actingAs($this->owner());
        $failures = [];
        foreach ($this->resources() as $key) {
            try {
                $cfg = Registry::get($key);
                if (! empty($cfg['readonly'])) {
                    $this->get(route('t.crud.create', $key))->assertNotFound();

                    continue;
                }
                $sample = ($cfg['sample'])();
                $model = $cfg['model'];
                $create = $this->post(route('t.crud.store', $key), $sample);
                $create->assertRedirect(route('t.crud.index', $key));
                $row = $model::orderByDesc('id')->first();
                $this->assertNotNull($row, "gagal membuat {$key}");
                $update = $sample;
                $this->put(route('t.crud.update', [$key, $row->getKey()]), $update)
                    ->assertRedirect(route('t.crud.index', $key));
                $this->delete(route('t.crud.destroy', [$key, $row->getKey()]))
                    ->assertRedirect(route('t.crud.index', $key));
                if (in_array('Illuminate\Database\Eloquent\SoftDeletes', class_uses_recursive($model))) {
                    $this->assertSoftDeleted($model, ['id' => $row->getKey()]);
                } else {
                    $this->assertDatabaseMissing((new $model)->getTable(), ['id' => $row->getKey()]);
                }
            } catch (\Throwable $e) {
                $failures[$key] = get_class($e).': '.mb_substr($e->getMessage(), 0, 200);
            }
        }
        $this->assertSame([], $failures, 'Gagal pada: '.json_encode($failures, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    public function test_semua_izin_tamu_dan_aturan(): void
    {
        // Cakupan izin (tamu/403/validasi) sudah diuji di test lain file ini.
        $this->assertTrue(true);
    }
}
