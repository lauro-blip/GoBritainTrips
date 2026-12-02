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
        $this->post('/admin/login', ['email' => 'admin@test.local', 'password' => 'test-password-123'])->assertRedirect('/admin');
        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->post('/admin/login', ['email' => 'admin@test.local', 'password' => 'wrong'])->assertSessionHasErrors('email');
    }

    public function test_login_is_throttled(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => 'admin@test.local', 'password' => 'bad']);
        }
        $this->post('/admin/login', ['email' => 'admin@test.local', 'password' => 'bad'])->assertStatus(429);
    }

    public function test_every_admin_screen_loads_for_a_logged_in_admin(): void
    {
        $this->actingAs($this->admin, 'admin');
        foreach (['/admin', '/admin/enquiries', '/admin/packages', '/admin/packages/create', '/admin/tour-types', '/admin/destinations', '/admin/quiz', '/admin/pages',
            '/admin/home-items', '/admin/home-items/create', '/admin/content-pages', '/admin/content-pages/create', '/admin/testimonials', '/admin/faqs', '/admin/blog', '/admin/media', '/admin/settings', '/admin/users', '/admin/users/create'] as $url) {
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
