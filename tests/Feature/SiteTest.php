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

    public function test_unconfirmed_faq_answers_stay_out_of_structured_data_and_city_titles_say_tours(): void
    {
        $html = $this->get('/')->getContent();
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $this->assertStringNotContainsString('[CONFIRM', implode('', $m[1]));

        $this->get('/england/london')->assertSee('<title>London Tours &amp; Itineraries | ', false);
    }

    public function test_form_uses_a_date_picker_and_dropdowns_for_group_size_and_nights(): void
    {
        $html = $this->get('/contact')->getContent();
        $this->assertMatchesRegularExpression('#<input id="contact_page-travel_date"[^>]*type="date"[^>]*min="\d{4}-\d{2}-\d{2}"#', $html);
        $this->assertMatchesRegularExpression('#<select id="contact_page-group_size".*?<option value="26\+"#s', $html);
        $this->assertMatchesRegularExpression('#<select id="contact_page-nights".*?<option value="7"#s', $html);
        $this->assertStringNotContainsString('placeholder="e.g. 7"', $html);
    }

    public function test_old_urls_redirect_and_keep_utm_and_click_id_parameters(): void
    {
        $q = 'utm_source=google&utm_medium=cpc&utm_campaign=Brand&gclid=ABC123&fbclid=FB1';
        $cases = ['/about-us' => '/about', '/contact-us' => '/contact', '/terms-conditions' => '/terms-and-conditions',
            '/destinations/england' => '/england', '/countries/wales' => '/wales', '/category/blog' => '/blog',
            '/cities/city_london' => '/england/london', '/by_traveler-list/couples' => '/by-traveler/couples'];
        foreach ($cases as $from => $to) {
            $r = $this->get($from.'?'.$q)->assertStatus(301);
            $loc = $r->headers->get('Location');
            $this->assertStringContainsString($to.'?', $loc, $from);
            parse_str((string) parse_url($loc, PHP_URL_QUERY), $got);
            parse_str($q, $want);
            $this->assertEquals($want, $got, $from);
        }
        $this->get('/about-us')->assertRedirect('/about');   // no query: no stray "?"
    }

    public function test_late_capture_request_writes_attribution_cookies_and_is_not_counted_as_a_visit(): void
    {
        $consent = json_encode(['v' => 1, 'a' => 0, 'm' => 1, 't' => 1]);
        $r = $this->withUnencryptedCookie('gbt_consent', $consent)
            ->withHeaders(['X-Gbt-Capture' => '1', 'X-Gbt-Referrer' => 'https://www.google.com/'])
            ->get('/?utm_source=google&utm_medium=cpc&gclid=ZZ');
        $r->assertOk()->assertCookie('gt_last')->assertCookie('gt_first');
        $this->assertSame(0, \DB::table('page_views_daily')->count());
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
        $res->assertSee('/packages', false)->assertSee('/tours/self-drive', false)->assertSee('/wales', false)->assertSee('/england/london', false);
        $res->assertDontSee('thank-you', false)->assertDontSee('/admin', false);
    }

    public function test_robots_blocks_admin_and_thank_you(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin')->assertSee('Disallow: /thank-you')->assertSee('Sitemap:');
    }

    public function test_public_pages_render_with_one_h1(): void
    {
        foreach (['/', '/packages', '/packages/from-stonehenge-to-st-ives-a-7-day-chauffeur-journey', '/tours/self-drive', '/wales', '/england/london', '/destinations', '/faqs', '/testimonials', '/about', '/contact', '/terms-and-conditions', '/privacy-policy', '/cookie-policy', '/blog'] as $url) {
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
    public function test_home_page_shows_live_site_content_and_paginates_packages(): void
    {
        $html = $this->get("/")->assertOk()->getContent();
        foreach (["Spirit Of Britain", "Journeys Worth The Crossing", "Explore Iconic Britain Destinations", "A Closer Look At Britain", "Discover Britain Your Way", "Why Choose Go Britain Trips", "Beyond The Postcard", "A Legacy Of British Journeys", "Our Partners"] as $text) {
            $this->assertStringContainsString($text, $html, "home should contain: $text");
        }
        $this->assertStringContainsString("From Stonehenge To St Ives", $html);
        $this->assertStringContainsString("Get a quote", $html);
        $this->assertStringContainsString("application/ld+json", $html);

        $this->assertSame(28, \App\Models\Package::count());
        $page2 = $this->get("/?page=2")->assertOk()->getContent();
        // (the gallery hover lists may mention it on any page, so look at the package cards only)
        $this->assertStringContainsString('<span class="sr-only"> about From Stonehenge To St Ives', $html);
        $this->assertStringNotContainsString('<span class="sr-only"> about From Stonehenge To St Ives', $page2);
        $this->assertMatchesRegularExpression('/\d+ journeys/', $html);   // gallery tile badge
    }

    public function test_package_pagination_loads_by_ajax_as_a_partial(): void
    {
        foreach (['/?page=2', '/packages?page=2'] as $url) {
            $res = $this->get($url, ['X-Requested-With' => 'XMLHttpRequest'])->assertOk();
            $html = $res->getContent();
            $this->assertStringNotContainsString('<html', $html, "$url should return only the list");
            $this->assertStringContainsString('aria-label="Pagination"', $html);
            $this->assertStringContainsString('aria-current="page"', $html);
            $this->assertStringContainsString('no-store', (string) $res->headers->get('Cache-Control'));
            $this->assertSame('X-Requested-With', $res->headers->get('Vary'));
        }
        // a normal request still gets the full page, with the hook for the script
        $this->get('/packages')->assertOk()->assertSee('data-ajax-list', false)->assertSee('<html', false);
    }

    public function test_package_page_has_itinerary_and_struck_through_price(): void
    {
        $slug = "from-stonehenge-to-st-ives-a-7-day-chauffeur-journey";
        $html = $this->get("/packages/$slug")->assertOk()->assertSee(",099", false)->assertSee("People going", false)->getContent();
        foreach (["Package Itinerary", "Itinerary Details", "Tour Highlights", "Overnights", "Package Includes", "Stonehenge", "img/pk-day-", "img/pk-map-"] as $text) {
            $this->assertStringContainsString($text, $html, "package page should contain: $text");
        }
        $this->assertSame(1, substr_count($html, "<h1"));
        $this->assertSame(1, substr_count($html, "id=\"cta-title\""));
        // the hero quiz sends the package with the enquiry
        $id = \App\Models\Package::where("slug", $slug)->value("id");
        $this->assertStringContainsString('name="form_name" value="package_quote"', $html);
        $this->assertStringContainsString('name="package_id" value="'.$id.'"', $html);
    }

    public function test_quiz_has_heading_reassurances_and_tucks_optional_fields_away(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringNotContainsString('role="progressbar"', $html);          // no progress bar or text
        $this->assertStringContainsString('Your Britain Trip, In 30 Seconds', $html);
        $this->assertStringContainsString('Traveler Rating', $html);
        foreach (['Free. No Obligation', 'Your Data Stays Private', 'Support All the Way'] as $line) {
            $this->assertStringContainsString($line, $html);
        }
        $this->assertStringContainsString('Add more details', $html);                  // travel date, second quote and special request are optional
        $this->assertStringNotContainsString('value="both"', $html);                   // England / Wales only
        // The required parts stay in the form: contact fields, the exact consent text and the captcha.
        foreach (['name="first_name"', 'name="email"', 'name="phone"', 'name="consent"', 'captcha-slot'] as $needle) {
            $this->assertStringContainsString($needle, $html);
        }
    }
}
