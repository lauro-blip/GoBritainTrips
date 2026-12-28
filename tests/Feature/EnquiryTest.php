<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\Package;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class EnquiryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function payload(array $over = []): array
    {
        return array_merge([
            'form_name' => 'contact_page',
            'first_name' => 'Jane', 'last_name' => 'Doe', 'email' => 'jane@example.com',
            'country_code' => 'AU', 'phone' => '+61 431 862 705',
            'consent' => '1', 'g-recaptcha-response' => 'token',
        ], $over);
    }

    private function captcha(bool $ok): void
    {
        Http::fake(['www.google.com/recaptcha/*' => Http::response(['success' => $ok])]);
    }

    public function test_enquiry_fails_without_consent(): void
    {
        $this->captcha(true);
        $data = $this->payload();
        unset($data['consent']);

        $this->postJson('/enquiry', $data)->assertStatus(422)->assertJsonValidationErrors('consent');
        $this->assertSame(0, Enquiry::count());
    }

    public function test_enquiry_fails_without_valid_recaptcha(): void
    {
        $this->captcha(false);
        $this->postJson('/enquiry', $this->payload())->assertStatus(422)->assertJsonValidationErrors('g-recaptcha-response');

        $data = $this->payload();
        unset($data['g-recaptcha-response']);
        $this->postJson('/enquiry', $data)->assertStatus(422)->assertJsonValidationErrors('g-recaptcha-response');
        $this->assertSame(0, Enquiry::count());
    }

    public function test_recaptcha_fails_closed_when_google_is_unreachable(): void
    {
        Http::fake(fn () => throw new \Illuminate\Http\Client\ConnectionException('down'));
        $this->postJson('/enquiry', $this->payload())->assertStatus(422)->assertJsonValidationErrors('g-recaptcha-response');
        $this->assertSame(0, Enquiry::count());
    }

    public function test_valid_enquiry_is_saved_with_consent_evidence(): void
    {
        $this->captcha(true);
        $package = Package::first();

        $this->withHeaders(['Referer' => 'https://gobritaintrips.test/packages/x', 'User-Agent' => 'PHPUnit-UA'])
            ->postJson('/enquiry', $this->payload(['form_name' => 'package_quote', 'package_id' => $package->id]))
            ->assertOk()->assertJson(['ok' => true]);

        $e = Enquiry::firstOrFail();
        $this->assertTrue($e->consent_given);
        $this->assertStringContainsString('Consent is not a condition of purchase.', $e->consent_text);
        $this->assertStringContainsString(company_name(), $e->consent_text);
        $this->assertSame(config('gotour.terms_version'), $e->terms_version);
        $this->assertNotNull($e->consented_at);
        $this->assertNotNull($e->ip_address);
        $this->assertSame('PHPUnit-UA', $e->user_agent);
        $this->assertSame('https://gobritaintrips.test/packages/x', $e->page_url);
        $this->assertSame('+61431862705', $e->phone_e164);
        $this->assertSame('+61', $e->phone_country_code);
        $this->assertSame('431862705', $e->phone_national);
        $this->assertSame($package->id, $e->package_id);
        $this->assertSame($package->title, $e->package_name);
        $this->assertSame('disabled', $e->ghl_status);
    }

    /** @dataProvider goodPhones */
    public function test_real_looking_phone_numbers_are_accepted(string $country, string $phone, string $e164): void
    {
        $this->captcha(true);
        $this->postJson('/enquiry', $this->payload(['country_code' => $country, 'phone' => $phone]))->assertOk();
        $this->assertSame($e164, Enquiry::firstOrFail()->phone_e164);
    }

    public static function goodPhones(): array
    {
        return [
            'US typed with the code' => ['US', '+1 415 867 2043', '+14158672043'],
            'US national only (no JS)' => ['US', '(415) 867-2043', '+14158672043'],
            'US with trunk 1' => ['US', '1 415 867 2043', '+14158672043'],
            'Canada' => ['CA', '+1 604 782 9145', '+16047829145'],
            'US Virgin Islands' => ['VI', '+1 340 774 6283', '+13407746283'],
            'Australia mobile' => ['AU', '+61 431 862 705', '+61431862705'],
            'Australia national with 0' => ['AU', '0431 862 705', '+61431862705'],
            'Australia landline' => ['AU', '+61 2 9374 4821', '+61293744821'],
        ];
    }

    /** @dataProvider badPhones */
    public function test_spam_and_invalid_phone_numbers_are_rejected(string $country, string $phone): void
    {
        $this->captcha(true);
        $this->postJson('/enquiry', $this->payload(['country_code' => $country, 'phone' => $phone]))
            ->assertStatus(422)->assertJsonValidationErrors('phone');
        $this->assertSame(0, Enquiry::count());
    }

    public static function badPhones(): array
    {
        return [
            'too short' => ['US', '+1 415 867'],
            'too long' => ['US', '+1 415 867 2043 99'],
            'area code starts with 1' => ['US', '+1 115 867 2043'],
            'exchange starts with 0' => ['US', '+1 415 067 2043'],
            'all the same digit' => ['US', '+1 555 555 5555'],
            'ascending run' => ['US', '+1 212 345 6789'],
            '1234567890' => ['US', '+1 123 456 7890'],
            'fictional 555-01xx' => ['US', '+1 212 555 0123'],
            'toll free' => ['US', '+1 800 867 2043'],
            'N11 area code' => ['US', '+1 911 867 2043'],
            'repeating pair' => ['US', '+1 415 212 1212'],
            'VI must be 340' => ['VI', '+1 415 867 2043'],
            'code does not match country' => ['AU', '+1 415 867 2043'],
            'AU too short' => ['AU', '+61 431 862'],
            'AU bad leading digit' => ['AU', '+61 931 862 705'],
            'AU repeated' => ['AU', '0444 444 444'],
            'letters' => ['US', '+1 415 abc 2043'],
            'unknown country' => ['GB', '+44 7700 900123'],
        ];
    }

    public function test_honeypot_stores_nothing(): void
    {
        $this->captcha(true);
        $this->postJson('/enquiry', $this->payload(['website' => 'http://spam']))->assertOk();
        $this->assertSame(0, Enquiry::count());
    }

    public function test_tracking_is_stored_from_cookies(): void
    {
        $first = json_encode(['utm_source' => 'google', 'gclid' => 'abc123']);
        $last = json_encode(['utm_source' => 'facebook', 'gclid' => 'zzz999']);
        $request = \Illuminate\Http\Request::create('/enquiry', 'POST', [], ['gt_first' => $first, 'gt_last' => $last]);

        $data = $this->payload();
        $e =app(\App\Services\EnquiryService::class)->create($request, $data);

        $this->assertSame('google', $e->tracking_first['utm_source']);
        $this->assertSame('facebook', $e->tracking_last['utm_source']);
        $this->assertSame('zzz999', $e->tracking_last['gclid']);
    }

    public function test_tracking_cookies_are_only_set_after_marketing_consent(): void
    {
        $none = $this->get('/?utm_source=google&gclid=abc123');
        $names = array_map(fn ($c) => $c->getName(), $none->headers->getCookies());
        $this->assertNotContains('gt_first', $names);
        $this->assertNotContains('gt_last', $names);

        $analyticsOnly = $this->withUnencryptedCookie('gbt_consent', json_encode(['v' => 1, 'a' => 1, 'm' => 0]))->get('/?utm_source=google');
        $this->assertNotContains('gt_first', array_map(fn ($c) => $c->getName(), $analyticsOnly->headers->getCookies()));

        $res = $this->withUnencryptedCookie('gbt_consent', json_encode(['v' => 1, 'a' => 1, 'm' => 1]))->get('/?utm_source=google&gclid=abc123');
        $names = array_map(fn ($c) => $c->getName(), $res->headers->getCookies());
        $this->assertContains('gt_first', $names);
        $this->assertContains('gt_last', $names);
    }

    public function test_global_privacy_control_blocks_tracking_cookies(): void
    {
        $res = $this->withUnencryptedCookie('gbt_consent', json_encode(['v' => 1, 'a' => 1, 'm' => 1]))
            ->get('/?utm_source=google', ['Sec-GPC' => '1']);
        $this->assertNotContains('gt_first', array_map(fn ($c) => $c->getName(), $res->headers->getCookies()));
    }

    public function test_campaign_params_come_from_the_page_url_when_there_are_no_cookies(): void
    {
        $request = \Illuminate\Http\Request::create('/enquiry', 'POST', [], [], [], ['HTTP_REFERER' => 'https://example.test/?utm_source=google&utm_campaign=spring&gclid=zz1']);
        $e = app(\App\Services\EnquiryService::class)->create($request, $this->payload());

        $this->assertSame('google', $e->tracking_first['utm_source']);
        $this->assertSame('spring', $e->tracking_last['utm_campaign']);
        $this->assertSame('zz1', $e->tracking_last['gclid']);
    }

    public function test_tracking_scripts_are_not_in_the_page_source_and_banner_is_present(): void
    {
        config(['gotour.tracking_envs' => ['testing']]);
        \App\Models\Setting::query()->updateOrCreate(['key' => 'gtm_id'], ['value' => 'GTM-TEST123']);
        $html = $this->get('/')->getContent();
        $this->assertStringNotContainsString('googletagmanager.com/gtm.js', $html);
        $this->assertStringNotContainsString('<iframe src="https://www.googletagmanager.com', $html);
        $this->assertStringContainsString('GTM-TEST123', $html);
        $this->assertStringContainsString('id="cookie-banner"', $html);
    }

    public function test_legal_pages_exist_with_the_cookie_policy_and_footer_link(): void
    {
        foreach (['/terms-and-conditions' => 'Terms', '/privacy-policy' => 'Privacy', '/cookie-policy' => 'Cookie'] as $url => $word) {
            $this->get($url)->assertOk()->assertSee($word);
        }
        $this->get('/privacy-policy')->assertSee('Data Protection Commission')->assertSee('Global Privacy Control');
        $this->get('/cookie-policy')->assertSee('gbt_consent');
        $this->get('/')->assertSee('Cookie settings')->assertSee('/cookie-policy', false);
    }
}
