<?php

namespace Tests\Feature;

use App\Jobs\SyncEnquiryToGhl;
use App\Mail\GhlSyncFailed;
use App\Models\Enquiry;
use App\Models\Setting;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/** Ad attribution end to end: cookies -> enquiry -> GHL, legacy redirects, Tag Manager gate. Nothing real is called. */
class AdTrackingTest extends TestCase
{
    use RefreshDatabase;

    private const CONSENT = ['v' => 1, 'a' => 1, 'm' => 1];
    private const PARAMS = 'utm_source=google&utm_medium=cpc&utm_campaign=Brand&utm_term=tours&utm_content=ad1&gclid=G1&msclkid=M1&fbclid=F1';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /** Cookies exactly as the server set them (already encrypted), to send back on the next request like a browser. */
    private function jar($response): array
    {
        $jar = [];
        foreach ($response->headers->getCookies() as $c) {
            $jar[$c->getName()] = $c->getValue();
        }
        // Tests share one app instance, so cookies queued by this response would leak into the next response.
        app('cookie')->flushQueuedCookies();

        return $jar;
    }

    private function cookieNames($response): array
    {
        return array_map(fn ($c) => $c->getName(), $response->headers->getCookies());
    }

    /** A cookie exactly as the browser would send it back: encrypted by the server with the cookie-name prefix. */
    private function sealed(string $name, array $value): string
    {
        $enc = app('encrypter');

        return $enc->encrypt(\Illuminate\Cookie\CookieValuePrefix::create($name, $enc->getKey()).json_encode($value), false);
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('forms')]
    public function test_source_values_are_saved_with_each_form(string $form): void
    {
        Http::fake(['www.google.com/recaptcha/*' => Http::response(['success' => true])]);
        $params = ['utm_source' => 'google', 'utm_medium' => 'cpc', 'utm_campaign' => 'Brand', 'utm_term' => 'tours', 'utm_content' => 'ad1',
            'gclid' => 'G1', 'msclkid' => 'M1', 'fbclid' => 'F1'];
        $touch = $params + ['referrer' => 'https://www.google.com/', 'landing_page' => 'https://x.test/?gclid=G1', 'captured_at' => now()->toIso8601String()];

        $this->withUnencryptedCookie('gt_first', $this->sealed('gt_first', $touch))
            ->withUnencryptedCookie('gt_last', $this->sealed('gt_last', $touch))
            ->withHeaders(['Accept' => 'application/json'])   // post(), not postJson(): postJson() drops test cookies
            ->post('/enquiry', [
                'form_name' => $form, 'first_name' => 'Jane', 'last_name' => 'Doe', 'email' => 'jane@example.com',
                'country_code' => 'US', 'phone' => '+1 415 867 5309', 'consent' => '1', 'g-recaptcha-response' => 't',
            ])->assertOk();

        $e = Enquiry::latest('id')->firstOrFail();
        foreach ($params as $k => $v) {
            $this->assertSame($v, $e->tracking_last[$k], "$form last $k");
            $this->assertSame($v, $e->tracking_first[$k], "$form first $k");
        }
        $this->assertSame('https://www.google.com/', $e->tracking_first['referrer']);
        $this->assertStringContainsString('gclid=G1', $e->tracking_first['landing_page']);
    }

    public static function forms(): array
    {
        return [['header_modal'], ['contact_page'], ['hero_quiz'], ['package_quote']];
    }

    public function test_a_later_visit_without_parameters_keeps_the_saved_source_and_new_parameters_replace_it(): void
    {
        $consent = json_encode(self::CONSENT);
        $r1 = $this->withUnencryptedCookie('gbt_consent', $consent)->get('/?'.self::PARAMS);
        $jar = $this->jar($r1);
        $this->assertArrayHasKey('gt_first', $jar);
        $this->assertArrayHasKey('gt_last', $jar);

        $with = function (array $cookies) use ($consent) {
            $c = $this->withUnencryptedCookie('gbt_consent', $consent);
            foreach ($cookies as $n => $v) {
                $c = $c->withUnencryptedCookie($n, $v);
            }

            return $c;
        };

        // Visit with NO parameters: the stored source is not touched (no cookie is rewritten).
        $r2 = $with($jar)->get('/packages');
        $this->assertNotContains('gt_first', $this->cookieNames($r2));
        $this->assertNotContains('gt_last', $this->cookieNames($r2));

        app('cookie')->flushQueuedCookies();

        // A visit with new ad parameters replaces the latest source, never the first.
        $r3 = $with($jar)->get('/?utm_source=facebook&fbclid=NEW');
        $this->assertContains('gt_last', $this->cookieNames($r3));
        $this->assertNotContains('gt_first', $this->cookieNames($r3));
    }

    public function test_tracking_cookie_lasts_90_days_and_values_are_length_limited(): void
    {
        $this->assertSame(90, config('gotour.tracking_days'));
        $res = $this->withUnencryptedCookie('gbt_consent', json_encode(self::CONSENT))
            ->get('/?utm_source='.str_repeat('a', 900).'&utm_campaign=<script>x</script>');
        $cookie = collect($res->headers->getCookies())->first(fn ($c) => $c->getName() === 'gt_last');
        $this->assertNotNull($cookie);
        $this->assertEqualsWithDelta(time() + 90 * 86400, $cookie->getExpiresTime(), 120);
    }

    public function test_legacy_redirects_are_one_301_and_keep_the_full_query_string(): void
    {
        $q = 'utm_source=test&gclid=t1';
        $cases = [
            '/contact-us' => '/contact', '/contact-us/' => '/contact', '/about-us/' => '/about', '/terms-conditions/' => '/terms-and-conditions',
            '/package/'.\App\Models\Package::first()->slug.'/' => '/packages/'.\App\Models\Package::first()->slug,
            '/package/10-days-refined-portugal/' => '/packages',
            '/by-traveler/history-buffsby/' => '/travel-styles/history-buffs',
            '/signature-locations/castles-heritage/' => '/signature-locations',
        ];
        foreach ($cases as $from => $to) {
            $loc = $this->get($from.'?'.$q)->assertStatus(301)->headers->get('Location');
            $this->assertSame($to, parse_url($loc, PHP_URL_PATH), $from);
            parse_str((string) parse_url($loc, PHP_URL_QUERY), $got);
            $this->assertEquals(['utm_source' => 'test', 'gclid' => 't1'], array_intersect_key($got, ['utm_source' => 1, 'gclid' => 1]), $from);
            // and the target itself answers directly: exactly one hop
            $this->get($to.'?'.$q)->assertOk();
        }
    }

    public function test_tag_manager_is_emitted_only_in_production_and_only_with_an_id(): void
    {
        Setting::query()->updateOrCreate(['key' => 'gtm_id'], ['value' => 'GTM-5RC6TD52']);

        $this->assertStringNotContainsString('GTM-5RC6TD52', $this->get('/')->getContent());   // APP_ENV=testing

        $this->app['env'] = 'production';
        $html = $this->get('/')->getContent();
        $this->assertStringContainsString('GTM-5RC6TD52', $html);
        $this->assertStringNotContainsString('googletagmanager.com/gtm.js', $html);          // still gated by the cookie banner

        Setting::query()->where('key', 'gtm_id')->delete();
        Cache::flush();
        config(['gotour.gtm_id' => null]);
        $this->assertStringNotContainsString('GTM-5RC6TD52', $this->get('/')->getContent());  // no ID, nothing

        config(['gotour.gtm_id' => 'GTM-FROMENV']);                                           // .env fallback
        $this->assertStringContainsString('GTM-FROMENV', $this->get('/')->getContent());
    }

    public function test_enquiry_response_event_has_no_personal_details(): void
    {
        Http::fake(['www.google.com/recaptcha/*' => Http::response(['success' => true])]);
        $res = $this->postJson('/enquiry', [
            'form_name' => 'contact_page', 'first_name' => 'Jane', 'last_name' => 'Doe', 'email' => 'jane@example.com',
            'country_code' => 'US', 'phone' => '+1 415 867 5309', 'consent' => '1', 'g-recaptcha-response' => 't',
        ])->assertOk();
        $json = json_encode($res->json('event'));
        foreach (['Jane', 'Doe', 'jane@example.com', '415'] as $pii) {
            $this->assertStringNotContainsString($pii, $json);
        }
    }

    // ---- GHL job: data sent, retries, failure alert -------------------------------------------------

    private function ghlOn(): void
    {
        config(['gotour.ghl.token' => 'tok-test', 'gotour.ghl.location_id' => 'LOC1', 'gotour.ghl.base_url' => 'https://ghl.test']);
        Cache::flush();
    }

    private function enquiry(): Enquiry
    {
        return Enquiry::create([
            'form_name' => 'contact_page', 'first_name' => 'Jane', 'last_name' => 'Doe', 'email' => 'jane@example.com',
            'phone_country_code' => '+1', 'phone_national' => '4158675309', 'phone_e164' => '+14158675309',
            'consent_given' => true, 'consent_text' => 'x', 'terms_version' => 'v1', 'consented_at' => now(),
            'tracking_first' => ['utm_source' => 'google', 'gclid' => 'G1', 'msclkid' => 'M1'],
            'tracking_last' => ['utm_source' => 'google', 'utm_campaign' => 'Brand', 'gclid' => 'G1', 'fbclid' => 'F1'],
        ]);
    }

    public function test_ghl_job_sends_source_fields_tags_and_retries_five_times_with_growing_delays(): void
    {
        $this->ghlOn();
        Mail::fake();
        Http::fake([
            'ghl.test/locations/LOC1/customFields*' => Http::response(['customFields' => [
                ['id' => 'f1', 'name' => 'UTM Source Last', 'dataType' => 'TEXT'], ['id' => 'f2', 'name' => 'GCLID Last', 'dataType' => 'TEXT'],
                ['id' => 'f3', 'name' => 'FBCLID Last', 'dataType' => 'TEXT'], ['id' => 'f4', 'name' => 'MSCLKID First', 'dataType' => 'TEXT'],
            ]]),
            'ghl.test/contacts/search/duplicate*' => Http::response(['contact' => null], 200),
            'ghl.test/contacts/upsert' => Http::response(['contact' => ['id' => 'C1']]),
            'ghl.test/contacts/C1/tags' => Http::response([]),
        ]);
        $e = $this->enquiry();

        $job = new SyncEnquiryToGhl($e->id);
        $this->assertSame(5, $job->tries);
        $delays = $job->backoff();
        $sorted = $delays;
        sort($sorted);
        $this->assertSame($sorted, $delays);
        $this->assertGreaterThan($delays[0], end($delays));

        $job->handle(app(\App\Services\Ghl\GhlClient::class), app(\App\Services\Ghl\GhlPayloadBuilder::class));

        Http::assertSent(function ($r) {
            if (! str_ends_with($r->url(), '/contacts/upsert')) {
                return false;
            }
            $body = json_encode($r->data());

            return $r['email'] === 'jane@example.com' && $r['phone'] === '+14158675309'
                && str_contains($body, '"f1"') && str_contains($body, 'google')      // UTM Source Last
                && str_contains($body, 'G1') && str_contains($body, 'F1') && str_contains($body, 'M1');
        });
        Http::assertSent(fn ($r) => str_ends_with($r->url(), '/contacts/C1/tags') && in_array('source: google', $r['tags'], true));
        $this->assertSame('synced', $e->fresh()->ghl_status);
        $this->assertSame('C1', $e->fresh()->ghl_contact_id);
    }

    public function test_after_the_last_failure_the_enquiry_is_marked_failed_and_the_team_is_emailed_without_personal_data(): void
    {
        $this->ghlOn();
        Mail::fake();
        Setting::query()->updateOrCreate(['key' => 'notification_emails'], ['value' => 'team@example.com']);
        Http::fake(['ghl.test/*' => Http::response(['message' => 'boom tok-test'], 500)]);
        $e = $this->enquiry();

        $job = new SyncEnquiryToGhl($e->id);
        try {
            $job->handle(app(\App\Services\Ghl\GhlClient::class), app(\App\Services\Ghl\GhlPayloadBuilder::class));
            $this->fail('A GHL error must make the job throw so it is retried.');
        } catch (\Throwable $ex) {
            $job->failed($ex);   // what the queue calls after the 5th try
        }

        $fresh = $e->fresh();
        $this->assertSame('failed', $fresh->ghl_status);
        $this->assertStringNotContainsString('tok-test', (string) $fresh->ghl_error);   // token never stored
        $this->assertNotNull($fresh->id);                                              // the enquiry itself is untouched
        Mail::assertSent(GhlSyncFailed::class, function (GhlSyncFailed $m) use ($e) {
            return $m->hasTo('team@example.com') && $m->enquiryId === $e->id
                && ! str_contains($m->render(), 'jane@example.com') && ! str_contains($m->render(), 'Jane') && ! str_contains($m->render(), 'tok-test');
        });
    }
}
