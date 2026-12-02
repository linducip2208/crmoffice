<?php

namespace Tests\Feature;

use App\Http\Middleware\RequirePair;
use App\Models\Setting;
use App\Services\NumberSequence;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class NumberSequenceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(RequirePair::class);

        // Prefix produksi hasil ReferenceDataSeeder.
        Setting::set('ticket_prefix', 'T');
    }

    public function test_ticket_sequence_increments_and_formats_like_production(): void
    {
        $this->assertSame('T-0001', NumberSequence::next('ticket'));
        $this->assertSame('T-0002', NumberSequence::next('ticket'));
    }

    public function test_sequence_row_uses_zero_instead_of_null_year(): void
    {
        NumberSequence::next('ticket');

        // NULL tidak dianggap duplikat oleh unique index MySQL — pastikan 0.
        $this->assertSame(0, (int) DB::table('number_sequences')
            ->where('key', 'ticket')
            ->value('year'));

        $this->assertDatabaseCount('number_sequences', 1);
    }

    public function test_peek_does_not_consume_a_number(): void
    {
        $this->assertSame('T-0001', NumberSequence::peek('ticket'));

        NumberSequence::next('ticket');

        $this->assertSame('T-0002', NumberSequence::peek('ticket'));
        $this->assertSame('T-0002', NumberSequence::next('ticket'));
    }

    public function test_rapid_sequential_calls_stay_unique_and_single_row(): void
    {
        // Simulasi race sederhana: dua insertOrIgnore bersamaan tetap satu row,
        // lalu 10 next() berurutan memberi nomor unik tanpa duplikat.
        DB::table('number_sequences')->insertOrIgnore([
            'key' => 'ticket', 'year' => 0, 'current' => 0, 'updated_at' => now(),
        ]);
        DB::table('number_sequences')->insertOrIgnore([
            'key' => 'ticket', 'year' => 0, 'current' => 0, 'updated_at' => now(),
        ]);

        $this->assertDatabaseCount('number_sequences', 1);

        $numbers = [];
        for ($i = 0; $i < 10; $i++) {
            $numbers[] = NumberSequence::next('ticket');
        }

        $this->assertCount(10, array_unique($numbers));
        $this->assertSame('T-0001', $numbers[0]);
        $this->assertSame('T-0010', $numbers[9]);
        $this->assertDatabaseCount('number_sequences', 1);
    }
}
