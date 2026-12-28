<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Enquiry;
use App\Models\Package;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private AdminUser $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = AdminUser::firstOrFail();
    }

    public function test_seeded_admin_can_log_in_and_password_is_hashed(): void
    {
        $this->assertNotSame('test-password-123', $this->admin->password);
        $this->post('/admin/login', ['login' => 'admin@test.local', 'password' => 'test-password-123'])->assertRedirect('/admin');
        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->post('/admin/login', ['login' => 'admin@test.local', 'password' => 'wrong'])->assertSessionHasErrors('login');
    }

    public function test_login_is_throttled(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['login' => 'admin@test.local', 'password' => 'bad']);
        }
        $this->post('/admin/login', ['login' => 'admin@test.local', 'password' => 'bad'])->assertStatus(429)->assertSee('Too many sign-in attempts');
    }

    public function test_login_works_with_email_or_username_in_any_letter_case(): void
    {
        AdminUser::create(['name' => 'Lauro', 'email' => 'lauro@test.local', 'username' => 'DG Lauro', 'password' => 'a-long-password-1', 'role' => 'editor']);

        $this->post('/admin/login', ['login' => 'dg lauro', 'password' => 'a-long-password-1'])->assertRedirect('/admin/pages');
        $this->post('/admin/logout');
        $this->post('/admin/login', ['login' => 'LAURO@test.local', 'password' => 'a-long-password-1'])->assertRedirect('/admin/pages');
        $this->post('/admin/logout');
        $this->post('/admin/login', ['login' => 'DG Lauro', 'password' => 'nope'])->assertSessionHasErrors('login');
        $this->post('/admin/login', ['login' => 'nobody', 'password' => 'a-long-password-1'])->assertSessionHasErrors('login');
        $this->assertNotNull(AdminUser::where('email', 'lauro@test.local')->first()->last_login_at);
    }

    public function test_roles_limit_what_each_user_can_open(): void
    {
        $mk = fn (string $role) => AdminUser::create(['name' => $role, 'email' => "$role@test.local", 'password' => 'a-long-password-1', 'role' => $role]);
        $enquiry = Enquiry::create(['form_name' => 'hero_quiz', 'first_name' => 'Ann', 'last_name' => 'B', 'email' => 'a@b.com', 'phone_country_code' => '+1', 'phone_national' => '5551234567', 'phone_e164' => '+15551234567',
            'consent_given' => true, 'consent_text' => 'x', 'terms_version' => 'v1', 'consented_at' => now()]);

        // Editor: content yes; enquiries, settings, design, users no (sent back to their home with a message)
        $this->actingAs($mk('editor'), 'admin');
        $this->get('/admin/packages')->assertOk();
        $this->get('/admin/media')->assertOk();
        foreach (['/admin', '/admin/enquiries', '/admin/settings', '/admin/ghl', '/admin/trust', '/admin/design', '/admin/users'] as $url) {
            $this->get($url)->assertRedirect('/admin/pages')->assertSessionHas('error');
        }
        $this->get('/admin/pages')->assertOk()->assertDontSee('Enquiries')->assertDontSee('GoHighLevel')->assertSee('Packages');

        // Sales: dashboard + enquiries (can change them), no content or settings
        $this->actingAs($mk('sales'), 'admin');
        $this->get('/admin')->assertOk();
        $this->get('/admin/enquiries/'.$enquiry->id)->assertOk()->assertSee('Retry sync')->assertDontSee('Delete enquiry');
        $this->post('/admin/enquiries/'.$enquiry->id.'/status', ['status' => 'contacted'])->assertRedirect();
        $this->assertSame('contacted', $enquiry->fresh()->status);
        $this->get('/admin/packages')->assertRedirect('/admin')->assertSessionHas('error');
        $this->delete('/admin/enquiries/'.$enquiry->id)->assertRedirect('/admin');
        $this->assertDatabaseHas('enquiries', ['id' => $enquiry->id]);

        // Viewer: read only
        $this->actingAs($mk('viewer'), 'admin');
        $this->get('/admin/enquiries')->assertOk()->assertDontSee('Export CSV');
        $this->get('/admin/enquiries/'.$enquiry->id)->assertOk()->assertDontSee('Retry sync');
        $this->post('/admin/enquiries/'.$enquiry->id.'/status', ['status' => 'won'])->assertRedirect('/admin');
        $this->assertSame('contacted', $enquiry->fresh()->status);
        $this->get('/admin/enquiries/export')->assertRedirect('/admin');
    }

    public function test_user_management_validates_username_role_and_protects_the_last_admin(): void
    {
        $this->actingAs($this->admin, 'admin');
        $base = ['name' => 'N', 'email' => 'n@test.local', 'password' => 'a-long-password-1', 'role' => 'editor'];

        $this->post('/admin/users', $base + ['username' => 'DG Lauro'])->assertRedirect('/admin/users');
        $this->assertDatabaseHas('admin_users', ['email' => 'n@test.local', 'username' => 'DG Lauro', 'role' => 'editor']);
        $this->post('/admin/users', ['email' => 'm@test.local', 'username' => 'dg lauro'] + $base)->assertSessionHasErrors('username');   // taken, case-insensitive
        $this->post('/admin/users', ['email' => 'm@test.local', 'username' => '<b>x'] + $base)->assertSessionHasErrors('username');
        $this->post('/admin/users', ['email' => 'm@test.local', 'role' => 'superuser'] + $base)->assertSessionHasErrors('role');

        // The only Admin cannot be demoted or deleted
        $this->put('/admin/users/'.$this->admin->id, ['name' => 'A', 'email' => $this->admin->email, 'role' => 'editor'])->assertSessionHasErrors('role');
        $this->assertSame('admin', $this->admin->fresh()->role);
    }

    public function test_every_admin_screen_loads_for_a_logged_in_admin(): void
    {
        $this->actingAs($this->admin, 'admin');
        foreach (['/admin', '/admin/enquiries', '/admin/packages', '/admin/packages/create', '/admin/tour-types', '/admin/destinations', '/admin/quiz', '/admin/pages',
            '/admin/home-items', '/admin/home-items/create', '/admin/content-pages', '/admin/content-pages/create', '/admin/testimonials', '/admin/faqs', '/admin/blog', '/admin/media', '/admin/settings', '/admin/trust', '/admin/ghl', '/admin/sheets', '/admin/design', '/admin/menus', '/admin/users', '/admin/users/create'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/admin/packages/'.Package::first()->id.'/edit')->assertOk();
        $this->get('/admin/quiz/steps/1')->assertOk();
        $this->get('/admin/pages/1/edit')->assertOk();
    }

    public function test_package_crud_duplicate_and_image_alt_rule(): void
    {
        $this->actingAs($this->admin, 'admin');

        $this->post('/admin/packages', ['title' => 'New Trip', 'nights' => 5, 'currency' => 'USD', 'is_published' => 1])->assertRedirect();
        $p = Package::where('title', 'New Trip')->firstOrFail();
        $this->assertSame('new-trip', $p->slug);

        $this->post("/admin/packages/{$p->id}/duplicate")->assertRedirect();
        $this->assertDatabaseHas('packages', ['slug' => 'new-trip-copy', 'is_published' => false]);

        // alt text is required for gallery images
        $this->post("/admin/packages/{$p->id}/images", ['image' => UploadedFile::fake()->image('a.jpg', 800, 600)])->assertSessionHasErrors('alt');

        $this->delete("/admin/packages/{$p->id}")->assertRedirect();
        $this->assertDatabaseMissing('packages', ['id' => $p->id]);
    }

    public function test_cannot_delete_self_or_last_admin(): void
    {
        $this->actingAs($this->admin, 'admin');
        $this->delete('/admin/users/'.$this->admin->id)->assertSessionHas('error');
        $this->assertDatabaseHas('admin_users', ['id' => $this->admin->id]);

        $other = AdminUser::create(['name' => 'B', 'email' => 'b@test.local', 'password' => 'another-long-pass']);
        $this->delete('/admin/users/'.$other->id)->assertSessionMissing('error');
        $this->assertDatabaseMissing('admin_users', ['id' => $other->id]);
    }

    public function test_dashboard_shows_period_stats_sources_and_site_health(): void
    {
        $this->actingAs($this->admin, 'admin');
        $make = fn (array $extra) => Enquiry::create($extra + [
            'form_name' => 'hero_quiz', 'first_name' => 'Ann', 'last_name' => 'B', 'email' => 'a@b.com',
            'phone_country_code' => '+1', 'phone_national' => '5551234567', 'phone_e164' => '+15551234567',
            'consent_given' => true, 'consent_text' => 'x', 'terms_version' => 'v1', 'consented_at' => now(),
        ]);
        $make(['tracking_last' => ['utm_source' => 'google', 'utm_medium' => 'cpc', 'utm_campaign' => 'spring-wales'], 'package_name' => 'Wales Grand Self-Drive', 'status' => 'won']);
        $make(['created_at' => now()->subDays(45), 'package_name' => 'Old one']);   // outside the default 30 days

        $this->get('/admin')->assertOk()->assertSee('Enquiries per day')->assertSee('google / cpc')->assertSee('spring-wales')
            ->assertSee('Wales Grand Self-Drive')->assertSee('Real reCAPTCHA keys')->assertSee('GoHighLevel connected')
            ->assertViewHas('total', 1)->assertViewHas('paidCount', 1)->assertViewHas('won', 1);   // the 45-day-old one is outside the default 30 days
        $this->get('/admin?range=90')->assertOk()->assertViewHas('total', 2);
        $this->get('/admin?range=5')->assertOk()->assertViewHas('range', 30);   // unknown period falls back to 30   // unknown period falls back to 30
    }

    public function test_trust_and_tracking_screen_drives_the_public_site(): void
    {
        $this->actingAs($this->admin, 'admin');
        $this->get('/admin/trust')->assertOk()->assertSee('Trust &amp; tracking', false);
        $this->get('/')->assertDontSee('Meet your planner')->assertDontSee('googletagmanager.com/gtag/js')->assertDontSee('clarity.ms');

        $this->put('/admin/trust', [
            'phone' => '+1 800 555 0100', 'phone_tel' => '+18005550100', 'email' => 'hello@example.com',
            'established_line' => 'Planning Britain journeys since 2012', 'review_summary' => 'Rated 4.9 from 120 Google reviews',
            'trust_mark_1_label' => 'Fully Bonded', 'planner_name' => 'Jane Smith', 'planner_role' => 'Founder', 'planner_bio' => "First paragraph.\n\nSecond paragraph.",
            'response_promise' => 'A personal reply within 1 business day',
            'google_ads_id' => 'AW-123456789', 'google_ads_conversion_label' => 'AbC-D_efG', 'meta_pixel_id' => '123456789012', 'clarity_id' => 'abc123xyz9',
        ])->assertSessionHasNoErrors();

        config(['gotour.tracking_envs' => ['testing']]);
        $this->get('/')->assertOk()->assertSee('Planning Britain journeys since 2012')->assertSee('Fully Bonded')->assertSee('Rated 4.9 from 120 Google reviews')
            ->assertSee('Meet your planner')->assertSee('Jane Smith')->assertSee('A personal reply within 1 business day')
            ->assertSee('window.gbtTracking', false)->assertSee('AW-123456789', false)->assertSee('123456789012', false)->assertSee('abc123xyz9', false)
            // the tags themselves are injected by app.js only after cookie consent, never in the page source
            ->assertDontSee('googletagmanager.com/gtag/js', false)->assertDontSee('fbevents.js', false)->assertDontSee('clarity.ms/tag/', false);

        // The site settings screen no longer carries (or wipes) the contact numbers.
        $this->put('/admin/settings', ['brand_name' => 'Go Britain Trips', 'company_name' => 'GoTour Ltd'])->assertSessionHasNoErrors();
        $this->assertSame('+18005550100', \App\Models\Setting::get('phone_tel'));

        $this->put('/admin/trust', ['gtm_id' => 'not-a-gtm-id'])->assertSessionHasErrors('gtm_id');
        $this->put('/admin/trust', ['google_ads_id' => 'AW-1'])->assertSessionHasErrors('google_ads_id');
    }

    public function test_ghl_screen_stores_the_token_encrypted_and_tests_the_connection(): void
    {
        $this->actingAs($this->admin, 'admin');
        $this->assertFalse(\App\Services\Ghl\GhlClient::enabled());   // blank in tests
        $this->post('/admin/ghl/test')->assertSessionHasErrors('ghl');   // nothing saved yet

        $this->put('/admin/ghl', ['ghl_location_id' => 'LOC123abc', 'ghl_api_token' => 'pit-secret-token-9999'])->assertSessionHasNoErrors();
        $stored = \App\Models\Setting::get('ghl_api_token');
        $this->assertNotSame('pit-secret-token-9999', $stored);   // encrypted at rest
        $this->assertSame('pit-secret-token-9999', \App\Services\Ghl\GhlClient::savedToken());
        $this->assertTrue(\App\Services\Ghl\GhlClient::enabled());
        $this->get('/admin/ghl')->assertOk()->assertSee('...9999')->assertDontSee('pit-secret-token-9999');
        $this->put('/admin/ghl', ['ghl_api_token' => 'has space'])->assertSessionHasErrors('ghl_api_token');

        \Illuminate\Support\Facades\Http::fake([
            '*/customFields*' => \Illuminate\Support\Facades\Http::sequence()
                ->push(['customFields' => [['id' => 'f1', 'name' => 'Some Field']]])
                ->push(['customFields' => [['id' => 'f1', 'name' => 'Some Field']]])
                ->push(['customField' => ['id' => 'new']])->whenEmpty(\Illuminate\Support\Facades\Http::response(['customField' => ['id' => 'new'], 'customFields' => []])),
        ]);
        $this->post('/admin/ghl/test')->assertSessionHas('status');
        \Illuminate\Support\Facades\Http::assertSent(fn ($r) => $r->hasHeader('Authorization', 'Bearer pit-secret-token-9999') && str_contains($r->url(), '/locations/LOC123abc/'));

        $this->put('/admin/ghl', ['clear' => 1])->assertSessionHasNoErrors();
        $this->assertFalse(\App\Services\Ghl\GhlClient::enabled());
    }

    public function test_google_sheet_log_saves_encrypted_secret_sends_rows_and_retries(): void
    {
        $this->actingAs($this->admin, 'admin');
        $this->assertFalse(\App\Jobs\SyncEnquiryToSheet::enabled());   // blank in tests
        $this->post('/admin/sheets/test')->assertSessionHasErrors('sheets');
        $this->put('/admin/sheets', ['sheets_webhook_url' => 'https://example.com/exec', 'sheets_secret' => 'a-long-secret-123'])->assertSessionHasErrors('sheets_webhook_url');

        $this->put('/admin/sheets', ['sheets_webhook_url' => 'https://script.google.com/macros/s/ABC/exec', 'sheets_secret' => 'a-long-secret-123'])->assertSessionHasNoErrors();
        $this->assertNotSame('a-long-secret-123', \App\Models\Setting::get('sheets_secret'));   // encrypted at rest
        $this->get('/admin/sheets')->assertOk()->assertSee('Saved (...123)')->assertDontSee('a-long-secret-123');
        $this->assertTrue(\App\Jobs\SyncEnquiryToSheet::enabled());

        \Illuminate\Support\Facades\Http::fake(['script.google.com/*' => \Illuminate\Support\Facades\Http::response(['ok' => true])]);
        $this->post('/admin/sheets/test')->assertSessionHas('status');

        $e = Enquiry::create([
            'form_name' => 'hero_quiz', 'first_name' => 'Ann', 'last_name' => 'B', 'email' => 'a@b.com', 'quiz_answers' => ['destination' => ['value' => 'wales', 'label' => 'Wales']],
            'phone_country_code' => '+1', 'phone_national' => '5551234567', 'phone_e164' => '+15551234567', 'tracking_last' => ['utm_source' => 'google'],
            'consent_given' => true, 'consent_text' => 'x', 'terms_version' => 'v1', 'consented_at' => now(), 'sheet_status' => 'failed',
        ]);
        $this->post("/admin/enquiries/{$e->id}/sheet")->assertSessionHas('status');
        $this->assertSame('synced', $e->fresh()->sheet_status);   // queue is sync in tests
        \Illuminate\Support\Facades\Http::assertSent(fn ($r) => ($r['tab'] ?? null) === 'Hero Quiz' && ($r['secret'] ?? null) === 'a-long-secret-123'
            && ($r['row']['Quiz - Destination'] ?? null) === 'Wales' && ($r['row']['UTM Source Last'] ?? null) === 'google' && ($r['row']['Enquiry ID'] ?? null) === (string) $e->id);

        \Illuminate\Support\Facades\Http::swap(new \Illuminate\Http\Client\Factory);   // drop the earlier fake (the first matching stub wins)
        \Illuminate\Support\Facades\Http::fake(['script.google.com/*' => \Illuminate\Support\Facades\Http::response(['ok' => false, 'error' => 'wrong secret'])]);
        $this->post("/admin/enquiries/{$e->id}/sheet");
        $this->assertSame('failed', $e->fresh()->sheet_status);
        $this->assertStringContainsString('wrong secret', $e->fresh()->sheet_error);
    }

    public function test_design_screen_overrides_theme_variables_previews_and_resets(): void
    {
        // Every ready-made palette stays readable.
        foreach (\App\Support\Design::PRESETS as $key => $p) {
            $this->assertGreaterThanOrEqual(4.5, \App\Support\Design::contrast($p['ink'], $p['surface']), "$key body text");
            $this->assertGreaterThanOrEqual(4.5, \App\Support\Design::contrast($p['brand'], $p['surface']), "$key headings");
            $this->assertGreaterThanOrEqual(4.5, \App\Support\Design::contrast('#ffffff', $p['cta']), "$key button text");
            $this->assertGreaterThanOrEqual(4.5, \App\Support\Design::contrast($p['accent_ink'], $p['surface']), "$key small gold text");
            $this->assertGreaterThanOrEqual(4.5, \App\Support\Design::contrast('#ffffff', $p['brand_dark']), "$key dark sections");
        }

        $this->actingAs($this->admin, 'admin');
        $this->get('/')->assertOk()->assertDontSee('--color-cta:', false);   // brand default adds nothing
        $this->get('/admin/design')->assertOk()->assertSee('Colour palettes');

        $all = \App\Support\Design::PRESETS['highland'];
        unset($all['label']);
        $this->put('/admin/design', $all + ['font_heading' => 'georgia', 'font_body' => 'system', 'buttons' => 'pill'])->assertSessionHasNoErrors();
        $this->get('/')->assertSee('--color-brand: #1f3d33', false)->assertSee('--color-cta: #b3261e', false)->assertSee('--color-cta-dark:', false)
            ->assertSee('--font-serif: Georgia', false)->assertSee('border-radius: 999px', false);

        $this->put('/admin/design', ['brand' => 'navy'] + $all)->assertSessionHasErrors('brand');   // not a hex colour

        // An unsaved preview is shown to this admin only, then discarded when they go back to the form.
        $this->put('/admin/design/reset')->assertStatus(405);
        $this->post('/admin/design/reset')->assertRedirect('/admin/design');
        $this->post('/admin/design/preview', ['cta' => '#0000ff'] + $all)->assertRedirect('/');
        $this->get('/')->assertSee('--color-cta: #0000ff', false)->assertSee('Previewing an unsaved design');
        $this->get('/admin/design')->assertOk();
        $this->get('/')->assertDontSee('--color-cta: #0000ff', false);
        $this->assertNull(\App\Models\Setting::get('design_cta'));   // preview never saved
    }

    public function test_menus_screen_controls_the_header_top_bar_and_footer(): void
    {
        $this->actingAs($this->admin, 'admin');
        $this->get('/')->assertOk()->assertSee('Vacations &amp; Experiences', false)->assertSee('Start Your Adventure')->assertSee('All rights reserved');
        $this->get('/admin/menus')->assertOk()->assertSee('Header menu');

        $header = \App\Support\Menus::defaultHeader();
        $header['items'][2]['hidden'] = true;                     // hide "Vacations & Experiences"
        $header['items'][1]['label'] = 'Where to go';             // rename "Destinations"
        $header['items'][] = ['key' => 'link', 'label' => 'Spring offers', 'url' => '/packages', 'hidden' => false];
        $header['items'][] = ['key' => 'link', 'label' => 'Bad link', 'url' => 'javascript:alert(1)', 'hidden' => false];   // dropped
        $header['cta_label'] = 'Get a quote'; $header['cta_url'] = '/contact-us';
        $footer = \App\Support\Menus::defaultFooter();
        $footer['columns'][1]['hidden'] = true;                   // hide Explore
        $footer['columns'][] = ['key' => 'links', 'title' => 'Plan', 'hidden' => false, 'links' => [['label' => 'Our FAQs', 'url' => '/faqs']]];
        $footer['bottom_links'][] = ['label' => 'Blog', 'url' => '/blog'];
        $footer['copyright'] = '(c) {year} {brand}';

        $this->put('/admin/menus', ['header_json' => json_encode($header), 'footer_json' => json_encode($footer)])->assertRedirect('/admin/menus');

        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('Where to go', $html);
        $this->assertStringContainsString('Spring offers', $html);
        $this->assertStringNotContainsString('javascript:alert', $html);
        $this->assertStringNotContainsString('aria-label="Vacations &amp; Experiences menu"', $html);   // hidden item is gone
        $this->assertStringContainsString('Get a quote', $html);
        $this->assertStringContainsString('(c) '.date('Y').' ', $html);
        $this->assertStringContainsString('>Plan<', $html);
        $this->assertStringContainsString('Our FAQs', $html);
        $this->assertStringContainsString('>Blog<', $html);
        $this->assertStringNotContainsString('>Explore<', $html);

        $this->post('/admin/menus/reset')->assertRedirect('/admin/menus');
        $this->get('/')->assertSee('Vacations &amp; Experiences', false)->assertSee('Start Your Adventure');
    }

    public function test_enquiry_status_notes_and_csv_export(): void
    {
        $this->actingAs($this->admin, 'admin');
        $e = Enquiry::create([
            'form_name' => 'contact_page', 'first_name' => '=cmd', 'last_name' => 'B', 'email' => 'a@b.com',
            'phone_country_code' => '+1', 'phone_national' => '5551234567', 'phone_e164' => '+15551234567',
            'consent_given' => true, 'consent_text' => 'x', 'terms_version' => 'v1', 'consented_at' => now(),
        ]);

        $this->post("/admin/enquiries/{$e->id}/status", ['status' => 'quoted'])->assertRedirect();
        $this->assertSame('quoted', $e->fresh()->status);
        $this->post("/admin/enquiries/{$e->id}/notes", ['body' => 'Called them'])->assertRedirect();
        $this->assertSame(1, $e->notes()->count());
        $this->get("/admin/enquiries/{$e->id}")->assertOk()->assertSee('Called them');

        $csv = $this->get('/admin/enquiries/export')->assertOk()->streamedContent();
        $this->assertStringContainsString("'=cmd", $csv);   // formula injection neutralised
        $this->post("/admin/enquiries/{$e->id}/ghl")->assertSessionHas('error');   // GHL is off in tests
    }
}
