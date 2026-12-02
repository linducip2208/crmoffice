<?php

namespace App\Console\Commands;

use App\Models\Department;
use Illuminate\Console\Command;

class PollInboundEmail extends Command
{
    protected $signature = 'crmoffice:poll-inbound-email';

    protected $description = 'DEFERRED/STUB: IMAP polling is not implemented. Use the inbound-email webhook instead (see routes/webhooks.php).';

    public function handle(): int
    {
        // DEFERRED STUB — IMAP polling is not implemented (no webklex/laravel-imap in composer.json).
        // Canonical inbound path is the provider webhook: POST /webhooks/inbound-email/{token}
        // (see App\Http\Controllers\Webhook\InboundEmailWebhookController).
        // Kept as a no-op so `artisan list` documents the deferred option without
        // implying real polling. Do NOT re-enable on a schedule until a real
        // IMAP/OAuth implementation lands.
        // Deferred implementation sketch (for future work):
        //   1. Connect via IMAP/OAuth
        //   2. Fetch UNSEEN
        //   3. Parse subject for [#TICKET-NUMBER] → append reply
        //   4. Else create new Ticket with email_from
        //   5. Mark message as seen
        $count = Department::query()
            ->where('is_active', true)
            ->whereNotNull('email_pipe')
            ->count();

        $this->info("Polling stub: {$count} departments have email_pipe configured. Implement IMAP fetch when mail provider is added.");

        return self::SUCCESS;
    }
}
