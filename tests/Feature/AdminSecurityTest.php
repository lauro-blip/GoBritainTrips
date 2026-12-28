<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Setting;
use App\Support\VisitorStats;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdminSecurityTest extends TestCase
{
    use RefreshDatabase;

    private AdminUser $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = AdminUser::firstOrFail();
    }

    private function visit(string $path, string $ua = 'Mozilla/5.0 (iPhone) Safari', array $headers = [], string $ip = '203.0.113.5')
    {
        return $this->withServerVariables(['REMOTE_ADDR' => $ip])->get($path, ['User-Agent' => $ua] + $headers);
    }

    public function test_visits_are_counted_without_cookies_or_stored_ips(): void
    {
        $res = $this->visit('/packages');
        $this->assertNotContains('visitor', array_map(fn ($c) => strtolower($c->getName()), $res->headers->getCookies()));
        $this->visit('/packages');                                   // same visitor again
        $this->visit('/about', ip: '198.51.100.7');                  // another visitor

        $today = now()->startOfDay();
        $this->assertSame(2, VisitorStats::unique($today, now()->endOfDay()));
        $this->assertSame(3, VisitorStats::pageViews($today, now()->endOfDay()));
        $this->assertSame(2, (int) DB::table('page_views_daily')->where('path', '/packages')->value('views'));

        $dump = json_encode(DB::table('visitor_days')->get()).json_encode(DB::table('page_views_daily')->get());
        $this->assertStringNotContainsString('203.0.113.5', $dump);
        $this->assertStringNotContainsString('Safari', $dump);
    }

    public function test_bots_admin_ajax_dnt_and_gpc_are_not_counted(): void
    {
        $this->visit('/packages', 'Mozilla/5.0 (compatible; Googlebot/2.1)');
        $this->visit('/packages', headers: ['DNT' => '1']);
        $this->visit('/packages', headers: ['Sec-GPC' => '1']);
        $this->visit('/packages', headers: ['X-Requested-With' => 'XMLHttpRequest']);
        $this->visit('/admin/login');
        $this->assertSame(0, DB::table('visitor_days')->count());
        $this->assertSame(0, DB::table('page_views_daily')->count());
    }

    public function test_same_visitor_in_two_months_counts_once_in_each(): void
    {
        $a = \App\Http\Middleware\CountVisit::hash('203.0.113.5', 'UA', '2026-11');
        $b = \App\Http\Middleware\CountVisit::hash('203.0.113.5', 'UA', '2026-12');
        $this->assertNotSame($a, $b);
        $this->assertSame($a, \App\Http\Middleware\CountVisit::hash('203.0.113.5', 'UA', '2026-11'));
    }

    public function test_dashboard_shows_visitor_numbers(): void
    {
        $this->visit('/packages');
        $this->actingAs($this->admin, 'admin')->get('/admin')->assertOk()->assertSee('Website visitors')->assertSee('Unique visitors, last 30 days')->assertSee('/packages');
    }

    public function test_idle_admin_is_signed_out(): void
    {
        $this->actingAs($this->admin, 'admin');
        $this->get('/admin')->assertOk();
        $this->withSession(['admin_last_activity' => time() - 3 * 3600])->get('/admin')->assertRedirect('/admin/login');
        $this->assertGuest('admin');

        $this->actingAs($this->admin, 'admin')->withSession(['admin_last_activity' => time() - 600])->get('/admin')->assertOk();
    }

    public function test_idle_limit_is_editable_and_capped_by_the_server_session(): void
    {
        $this->actingAs($this->admin, 'admin');
        $this->get('/admin/security')->assertOk()->assertSee('Sign in with Google');
        $this->put('/admin/security', ['admin_idle_minutes' => 30])->assertSessionHasNoErrors();
        $this->assertSame('30', Setting::get('admin_idle_minutes'));
        $this->withSession(['admin_last_activity' => time() - 31 * 60])->get('/admin')->assertRedirect('/admin/login');

        $this->actingAs($this->admin, 'admin');
        $this->put('/admin/security', ['admin_idle_minutes' => 4])->assertSessionHasErrors('admin_idle_minutes');
        $this->put('/admin/security', ['admin_idle_minutes' => 99999])->assertSessionHasErrors('admin_idle_minutes');
    }

    public function test_security_screen_is_admin_only(): void
    {
        $editor = AdminUser::create(['name' => 'Ed', 'email' => 'ed@test.local', 'password' => 'secret-pass-123', 'role' => 'editor']);
        $this->actingAs($editor, 'admin')->get('/admin/security')->assertRedirect();
    }

    public function test_google_secret_is_stored_encrypted_and_button_appears(): void
    {
        $this->get('/admin/login')->assertDontSee('Sign in with Google');
        $this->actingAs($this->admin, 'admin');
        $this->put('/admin/security', ['admin_idle_minutes' => 60, 'google_client_id' => 'abc.apps.googleusercontent.com', 'google_client_secret' => 'GOCSPX-supersecret'])->assertSessionHasNoErrors();
        $this->assertStringNotContainsString('supersecret', (string) Setting::get('google_client_secret'));
        $this->post('/admin/logout');
        $this->get('/admin/login')->assertSee('Sign in with Google');
    }

    private function enableGoogle(): void
    {
        Setting::put('google_client_id', 'abc.apps.googleusercontent.com');
        Setting::put('google_client_secret', \Illuminate\Support\Facades\Crypt::encryptString('GOCSPX-x'));
    }

    public function test_google_sign_in_matches_a_verified_email_to_an_existing_admin(): void
    {
        $this->enableGoogle();
        $res = $this->get('/admin/google');
        $res->assertRedirectContains('accounts.google.com')->assertRedirectContains('code_challenge_method=S256');
        $state = session('google_state');

        Http::fake([
            'oauth2.googleapis.com/*' => Http::response(['access_token' => 'tok']),
            'openidconnect.googleapis.com/*' => Http::response(['email' => strtoupper($this->admin->email), 'email_verified' => true]),
        ]);
        $this->get('/admin/google/callback?code=abc&state='.$state)->assertRedirect('/admin');
        $this->assertAuthenticatedAs($this->admin, 'admin');
    }

    public function test_google_sign_in_rejects_unknown_unverified_or_forged_requests(): void
    {
        $this->enableGoogle();
        $this->get('/admin/google');
        $state = session('google_state');
        Http::fake([
            'oauth2.googleapis.com/*' => Http::response(['access_token' => 'tok']),
            'openidconnect.googleapis.com/*' => Http::response(['email' => 'stranger@gmail.com', 'email_verified' => true]),
        ]);
        $this->get('/admin/google/callback?code=abc&state='.$state)->assertRedirect('/admin/login')->assertSessionHasErrors('login');
        $this->assertGuest('admin');

        $this->get('/admin/google');
        Http::fake(['openidconnect.googleapis.com/*' => Http::response(['email' => $this->admin->email, 'email_verified' => false]), 'oauth2.googleapis.com/*' => Http::response(['access_token' => 'tok'])]);
        $this->get('/admin/google/callback?code=abc&state='.session('google_state'))->assertSessionHasErrors('login');
        $this->assertGuest('admin');

        $this->get('/admin/google');
        $this->get('/admin/google/callback?code=abc&state=forged')->assertSessionHasErrors('login');
        $this->assertGuest('admin');
    }
}
