<?php

namespace App\Jobs;

use App\Models\Enquiry;
use App\Services\Ghl\GhlClient;
use App\Services\Ghl\GhlPayloadBuilder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\GhlSyncFailed;
use Throwable;

/** Upserts the enquiry's contact in GoHighLevel. Retries with backoff; never affects the enquiry itself. */
class SyncEnquiryToGhl implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 5;

    public function __construct(public int $enquiryId)
    {
    }

    public function backoff(): array
    {
        return [30, 120, 300, 900];
    }

    /** GHL sync is OFF whenever the token or location ID is empty. */
    public static function isEnabled(): bool
    {
        return GhlClient::enabled();
    }

    public function handle(GhlClient $ghl, GhlPayloadBuilder $builder): void
    {
        $enquiry = Enquiry::find($this->enquiryId);
        if (! $enquiry || ! GhlClient::enabled()) {
            return;
        }

        $ids = $ghl->fieldIds();
        $names = array_flip($ids);

        // Existing values (by field name) so first-touch data is preserved for returning contacts.
        $existing = [];
        $found = $ghl->findContactByEmail($enquiry->email);
        foreach (($found['customFields'] ?? []) as $cf) {
            if (isset($names[$cf['id']])) {
                $existing[$names[$cf['id']]] = $cf['value'] ?? $cf['field_value'] ?? null;
            }
        }

        $custom = [];
        $missing = [];
        foreach ($builder->fieldValues($enquiry, $existing) as $name => $value) {
            if (isset($ids[$name])) {
                $custom[] = ['id' => $ids[$name], 'field_value' => $value];
            } else {
                $missing[] = $name;
            }
        }
        if ($missing) {
            Log::warning('GHL custom fields missing (run php artisan ghl:setup): '.implode(', ', $missing));
        }

        $result = $ghl->upsert($builder->contact($enquiry) + ['customFields' => $custom]);
        $contactId = $result['contact']['id'] ?? null;
        if (! $contactId) {
            throw new \RuntimeException('GHL upsert returned no contact id.');
        }
        $ghl->addTags($contactId, $builder->tags($enquiry));

        $enquiry->update([
            'ghl_status' => 'synced', 'ghl_contact_id' => $contactId,
            'ghl_error' => $missing ? 'Synced, but missing custom fields: '.implode(', ', $missing) : null,
            'ghl_synced_at' => now(),
        ]);
    }

    public function failed(Throwable $e): void
    {
        Log::error('GHL sync failed for enquiry '.$this->enquiryId.': '.$this->scrub($e->getMessage()));
        Enquiry::whereKey($this->enquiryId)->update(['ghl_status' => 'failed', 'ghl_error' => mb_substr($this->scrub($e->getMessage()), 0, 1000)]);
        $this->alertStaff($this->scrub($e->getMessage()));
    }

    /** After the last retry: tell the team that this lead is NOT in GHL (it is still saved and visible in the admin). */
    private function alertStaff(string $error): void
    {
        $to = array_filter(array_map('trim', explode(',', (string) setting('notification_emails', ''))));
        if (! $to) {
            return;
        }
        try {
            Mail::to($to)->send(new GhlSyncFailed($this->enquiryId, mb_substr($error, 0, 300)));
        } catch (Throwable $m) {
            Log::error('GHL failure alert could not be sent: '.$m->getMessage());
        }
    }

    private function scrub(string $msg): string
    {
        $token = \App\Services\Ghl\GhlClient::token();

        return $token !== '' ? str_replace($token, '[token]', $msg) : $msg;
    }
}
