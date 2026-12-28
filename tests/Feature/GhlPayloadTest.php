<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Services\Ghl\GhlClient;
use App\Services\Ghl\GhlFields;
use App\Services\Ghl\GhlPayloadBuilder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GhlPayloadTest extends TestCase
{
    use RefreshDatabase;

    public function test_ghl_is_off_in_tests(): void
    {
        $this->assertFalse(GhlClient::enabled());
        $this->assertSame('', (string) config('gotour.ghl.token'));
    }

    /** @dataProvider forms */
    public function test_payload_includes_utm_and_tracking_for_every_form_type(string $form): void
    {
        $this->seed(DatabaseSeeder::class);
        Http::fake();

        $first = ['utm_source' => 'google', 'utm_medium' => 'cpc', 'utm_campaign' => 'first-camp', 'utm_term' => 't1', 'utm_content' => 'c1', 'gclid' => 'G1', 'gbraid' => 'GB1', 'wbraid' => 'WB1', 'msclkid' => 'MS1', 'fbclid' => 'FB1', 'referrer' => 'https://google.com', 'landing_page' => 'https://s.test/?a=1'];
        $last = ['utm_source' => 'facebook', 'utm_campaign' => 'last-camp', 'gclid' => 'G2'] + $first;

        $e = Enquiry::create([
            'form_name' => $form, 'first_name' => 'A', 'last_name' => 'B', 'email' => 'a@b.com',
            'phone_country_code' => '+1', 'phone_national' => '5551234567', 'phone_e164' => '+15551234567',
            'quiz_answers' => ['destination' => ['value' => 'wales', 'label' => 'Wales']],
            'consent_given' => true, 'consent_text' => 'x', 'terms_version' => 'v1', 'consented_at' => now(),
            'tracking_first' => $first, 'tracking_last' => $last,
        ]);

        $v = (new GhlPayloadBuilder)->fieldValues($e);

        $this->assertSame($form, $v[GhlFields::FORM_NAME]);
        foreach (array_keys(GhlFields::TRACKING) as $param) {
            $this->assertSame($first[$param], $v[GhlFields::tracking($param, 'First')], "first $param");
            $this->assertSame($last[$param], $v[GhlFields::tracking($param, 'Last')], "last $param");
        }
        $this->assertSame('Wales', $v[GhlFields::quizStep('destination')]);
        $this->assertSame('Yes', $v[GhlFields::CONSENT_GIVEN]);
        Http::assertNothingSent();
    }

    public static function forms(): array
    {
        return array_map(fn ($f) => [$f], ['hero_quiz', 'header_modal', 'package_quote', 'package_question', 'contact_page']);
    }

    public function test_existing_first_touch_is_not_overwritten(): void
    {
        $this->seed(DatabaseSeeder::class);
        $e = Enquiry::create([
            'form_name' => 'contact_page', 'first_name' => 'A', 'last_name' => 'B', 'email' => 'a@b.com',
            'phone_country_code' => '+1', 'phone_national' => '5551234567', 'phone_e164' => '+15551234567',
            'consent_given' => true, 'consent_text' => 'x', 'terms_version' => 'v1', 'consented_at' => now(),
            'tracking_first' => ['utm_source' => 'new'], 'tracking_last' => ['utm_source' => 'new'],
        ]);
        $existing = [GhlFields::tracking('utm_source', 'First') => 'original'];

        $v = (new GhlPayloadBuilder)->fieldValues($e, $existing);

        $this->assertArrayNotHasKey(GhlFields::tracking('utm_source', 'First'), $v);
        $this->assertSame('new', $v[GhlFields::tracking('utm_source', 'Last')]);
    }
}
