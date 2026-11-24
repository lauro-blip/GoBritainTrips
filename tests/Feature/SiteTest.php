<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_requires_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/enquiries')->assertRedirect('/admin/login');
    }

    public function test_sitemap_lists_pages_and_excludes_thank_you(): void
    {
        $res = $this->get('/sitemap.xml')->assertOk();
        $res->assertHeader('Content-Type', 'application/xml');
        $res->assertSee('/packages', false)->assertSee('/tours/self-drive', false)->assertSee('/destinations/wales', false);
        $res->assertDontSee('thank-you', false)->assertDontSee('/admin', false);
    }

    public function test_robots_blocks_admin_and_thank_you(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin')->assertSee('Disallow: /thank-you')->assertSee('Sitemap:');
    }

    public function test_public_pages_render_with_one_h1(): void
    {
        foreach (['/', '/packages', '/packages/classic-england-self-drive', '/tours/self-drive', '/destinations/wales', '/about', '/contact', '/terms-and-conditions', '/privacy-policy', '/blog'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertSame(1, substr_count($html, '<h1'), "$url should have exactly one h1");
            $this->assertStringContainsString('rel="canonical"', $html);
        }
    }

    public function test_thank_you_is_noindex_and_404_works(): void
    {
        $this->get('/thank-you')->assertOk()->assertSee('noindex', false);
        $this->get('/nope')->assertNotFound();
    }

    public function test_every_form_shows_the_exact_consent_text(): void
    {
        $html = $this->get('/contact')->getContent();
        $this->assertStringContainsString('Consent is not a condition of purchase.', $html);
        $this->assertStringContainsString('Reply STOP to unsubscribe or HELP for assistance.', $html);
    }
}
