<?php

namespace App\Services\Ghl;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/** Thin GoHighLevel API v2 client (Private Integration Token). Never logs the token. */
class GhlClient
{
    public static function enabled(): bool
    {
        return filled(config('gotour.ghl.token')) && filled(config('gotour.ghl.location_id'));
    }

    public function locationId(): string
    {
        return (string) config('gotour.ghl.location_id');
    }

    private function http(): PendingRequest
    {
        return Http::baseUrl(config('gotour.ghl.base_url'))
            ->withToken((string) config('gotour.ghl.token'))
            ->withHeaders(['Version' => config('gotour.ghl.api_version')])
            ->acceptJson()->asJson()->timeout(20);
    }

    /** Throws RuntimeException with a token-free message on any failure. */
    private function ok($response, string $what)
    {
        if ($response->failed()) {
            $msg = $response->json('message');
            $msg = is_array($msg) ? implode('; ', $msg) : (string) $msg;
            throw new RuntimeException("GHL {$what} failed: HTTP {$response->status()} ".mb_substr($msg, 0, 300));
        }

        return $response;
    }

    /** Custom fields for contacts: name => id. Cached for an hour. */
    public function fieldIds(bool $fresh = false): array
    {
        $key = 'ghl.field_ids.'.$this->locationId();
        if ($fresh) {
            Cache::forget($key);
        }

        return Cache::remember($key, 3600, function () {
            $r = $this->ok($this->http()->get("/locations/{$this->locationId()}/customFields", ['model' => 'contact']), 'list fields');

            return collect($r->json('customFields', []))->pluck('id', 'name')->all();
        });
    }

    public function createField(string $name, string $dataType): string
    {
        $r = $this->ok($this->http()->post("/locations/{$this->locationId()}/customFields", [
            'name' => $name, 'dataType' => $dataType, 'model' => 'contact',
        ]), "create field '{$name}'");

        return (string) $r->json('customField.id');
    }

    public function findContactByEmail(string $email): ?array
    {
        $r = $this->http()->get('/contacts/search/duplicate', ['locationId' => $this->locationId(), 'email' => $email]);
        if ($r->status() === 404) {
            return null;
        }

        return $this->ok($r, 'duplicate search')->json('contact');
    }

    /** @param array $payload contact fields incl. customFields [[id, field_value]] */
    public function upsert(array $payload): array
    {
        $payload['locationId'] = $this->locationId();

        return $this->ok($this->http()->post('/contacts/upsert', $payload), 'upsert contact')->json();
    }

    public function addTags(string $contactId, array $tags): void
    {
        $this->ok($this->http()->post("/contacts/{$contactId}/tags", ['tags' => array_values($tags)]), 'add tags');
    }

    public function deleteContact(string $contactId): void
    {
        $this->ok($this->http()->delete("/contacts/{$contactId}"), 'delete contact');
    }

    /** Confirms the token can see this location. */
    public function checkLocation(): array
    {
        return $this->ok($this->http()->get("/locations/{$this->locationId()}"), 'location check')->json('location', []);
    }
}
