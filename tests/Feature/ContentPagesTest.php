<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\ContentPage;
use App\Models\Package;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The inner pages copied from the live site (countries, cities, signature locations, travellers, styles, hubs). */
class ContentPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_every_seeded_page_renders_with_one_h1_and_the_quiz(): void
    {
        $this->assertGreaterThan(60, ContentPage::count());
        foreach (ContentPage::all() as $p) {
            $res = $this->get('/'.$p->slug)->assertOk();
            $this->assertSame(1, substr_count($res->getContent(), '<h1'), "H1 count on /{$p->slug}");
            $res->assertSee($p->title);
        }
    }

    public function test_city_page_lists_its_packages_and_empty_city_shows_a_quote_prompt(): void
    {
        $this->get('/england/london')->assertOk()->assertSee('London Uncovered')->assertSee('Showing 1');
        $this->get('/england/bradford')->assertOk()->assertSee('journeys are being added');
    }

    public function test_hub_pages_link_to_their_children(): void
    {
        $this->get('/england')->assertOk()->assertSee('/england/london', false)->assertSee('/england/york', false);
        $this->get('/vacations-experiences')->assertOk()->assertSee('/signature-locations/london', false)->assertSee('/by-traveler/couples', false);
        $this->get('/travel-styles')->assertOk()->assertSee('/travel-styles/history-buffs', false);
    }

    public function test_mega_menu_is_in_the_header_everywhere(): void
    {
        $this->get('/about')->assertOk()->assertSee('Explore By Country')->assertSee('Popular Destinations')->assertSee('See Britain Differently')->assertSee('Plan With Peace Of Mind');
    }

    public function test_old_wordpress_urls_redirect_and_unknown_pages_404(): void
    {
        $this->get('/package/from-stonehenge-to-st-ives-a-7-day-chauffeur-journey')->assertRedirect('/packages/from-stonehenge-to-st-ives-a-7-day-chauffeur-journey')->assertStatus(301);
        $this->get('/about-us')->assertRedirect('/about');
        $this->get('/destinations/england')->assertRedirect('/england');
        $this->get('/england/atlantis')->assertNotFound();
        $this->get('/signature-locations')->assertOk();
    }

    public function test_inactive_page_is_hidden_and_noindex_page_leaves_the_sitemap(): void
    {
        ContentPage::where('slug', 'england/york')->update(['is_active' => false]);
        ContentPage::where('slug', 'england/lincoln')->update(['noindex' => true]);
        $this->get('/england/york')->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee('/england/lincoln', false)->assertDontSee('/england/york', false)->assertSee('/england/london', false);
    }

    public function test_admin_can_edit_a_page_and_its_packages(): void
    {
        $this->actingAs(AdminUser::firstOrFail(), 'admin');
        $page = ContentPage::where('slug', 'england/bradford')->firstOrFail();
        $slug = Package::firstOrFail()->slug;

        $this->put('/admin/content-pages/'.$page->id, [
            'slug' => 'england/bradford', 'section' => 'city', 'name' => 'Bradford', 'title' => 'Bradford Edited', 'is_active' => 1,
            'packages_block' => json_encode(['eyebrow' => 'X', 'heading' => 'Edited heading', 'text' => '']),
            'package_slugs' => $slug,
        ])->assertRedirect();

        $this->get('/england/bradford')->assertOk()->assertSee('Bradford')->assertSee('Edited')->assertSee('Edited heading');
        $this->assertSame([$slug], $page->fresh()->packages->pluck('slug')->all());

        $this->put('/admin/content-pages/'.$page->id, ['slug' => 'england/london', 'section' => 'city', 'name' => 'B', 'title' => 'B'])->assertSessionHasErrors('slug');   // duplicate address
        $this->put('/admin/content-pages/'.$page->id, ['slug' => 'england/bradford', 'section' => 'city', 'name' => 'B', 'title' => 'B', 'split' => '{not json'])->assertSessionHasErrors('split');
    }
}
