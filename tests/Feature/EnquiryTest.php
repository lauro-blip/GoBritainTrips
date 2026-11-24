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
            'country_code' => '+44', 'phone' => '07700 900123',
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
        $this->assertSame('+447700900123', $e->phone_e164);
        $this->assertSame($package->id, $e->package_id);
        $this->assertSame($package->title, $e->package_name);
        $this->assertSame('disabled', $e->ghl_status);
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
        $data['country_code'] = '+44';
        $e = app(\App\Services\EnquiryService::class)->create($request, $data);

        $this->assertSame('google', $e->tracking_first['utm_source']);
        $this->assertSame('facebook', $e->tracking_last['utm_source']);
        $this->assertSame('zzz999', $e->tracking_last['gclid']);
    }

    public function test_first_visit_sets_tracking_cookies(): void
    {
        $res = $this->get('/?utm_source=google&gclid=abc123');
        $names = array_map(fn ($c) => $c->getName(), $res->headers->getCookies());
        $this->assertContains('gt_first', $names);
        $this->assertContains('gt_last', $names);
    }
}
