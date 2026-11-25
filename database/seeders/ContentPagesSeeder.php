<?php

namespace Database\Seeders;

use App\Models\ContentPage;
use App\Models\Package;
use Illuminate\Database\Seeder;

/**
 * Inner pages copied from gobritaintrips.com (data/content_pages.json, built from a crawl of the live site).
 * Never overwrites a page that already exists, so admin edits survive re-seeding.
 */
class ContentPagesSeeder extends Seeder
{
    /** Mega-menu sub lines copied from the live header. */
    private const TAGLINES = [
        'signature-locations/london' => 'Landmarks & City Life',
        'signature-locations/the-cotswolds' => 'Country Lanes & Stone Cottages',
        'signature-locations/stonehenge' => 'Prehistoric Wonders on Salisbury Plain',
        'signature-locations/oxford' => 'University Heritage & Historic Streets',
        'signature-locations/eryri-snowdonia-national-park' => 'Mountain Peaks & Open Landscapes',
        'signature-locations/conwy-castle' => 'Medieval Fortress & Coastal Town',
        'signature-locations/pembrokeshire-coast' => 'Cliffs, Coves & Harbour Towns',
        'signature-locations/cardiff' => 'Modern Bay & Historic Castle',
        'by-traveler/first-time-traveler' => 'Iconic sights and historic cities.',
        'by-traveler/couples' => 'Romantic escapes and charming stays.',
        'by-traveler/families' => 'Fun adventures for all ages.',
        'by-traveler/honeymooners' => 'Romantic stays and intimate escapes.',
        'travel-styles/couples' => 'Romantic escapes, charming stays, and unforgettable moments together.',
        'travel-styles/first-time-visitors' => 'Iconic landmarks, historic cities, and classic Britain highlights.',
        'travel-styles/history-buffs' => 'Ancient castles, medieval streets, and fascinating heritage.',
        'travel-styles/nature-countryside-lovers' => 'Scenic trails, rolling hills, and peaceful countryside.',
        'travel-styles/luxury-seekers' => 'Elegant stays, exclusive experiences, and refined comfort.',
        'travel-styles/solo-travelers' => 'Independent adventures, cultural gems, and journeys at your own pace.',
    ];

    public function run(): void
    {
        $pages = json_decode(file_get_contents(__DIR__.'/data/content_pages.json'), true);
        $bySlug = collect($pages)->keyBy('slug');

        // Card data (image, blurb, order) lives on the hub pages: look child pages up there.
        $cards = [];
        foreach ($pages as $p) {
            foreach ($p['groups'] ?? [] as $g) {
                foreach ($g['cards'] as $i => $c) {
                    if (! empty($c['href']) && ! isset($cards[$c['href']])) {
                        $cards[$c['href']] = $c + ['order' => $i];
                    }
                }
            }
        }
        $packageIds = Package::pluck('id', 'slug');

        foreach ($pages as $p) {
            if (ContentPage::where('slug', $p['slug'])->exists()) {
                continue;
            }
            $card = $cards[$p['slug']] ?? null;
            $section = $p['section'] === 'city' || $p['section'] === 'location' || $p['section'] === 'traveler' || $p['section'] === 'style' ? $p['section'] : 'hub';

            $page = ContentPage::create([
                'slug' => $p['slug'],
                'section' => $section,
                'name' => $this->name($p),
                'nav_tagline' => self::TAGLINES[$p['slug']] ?? null,
                'eyebrow' => $p['eyebrow'] ?? null,
                'title' => $p['title'],
                'text' => $p['text'] ?? null,
                'hero_image' => $p['hero_image'] ?? null,
                'hero_alt' => $p['title'],
                'tile_image' => $card['image'] ?? null,
                'tile_text' => $card['blurb'] ?? null,
                'split' => $p['split'] ?? null,
                'packages_block' => isset($p['packages']) ? collect($p['packages'])->only(['eyebrow', 'heading', 'text'])->all() : null,
                'groups' => $p['groups'] ?? null,
                'seo_title' => $p['seo_title'].' | Go Britain Trips',
                'sort_order' => $card['order'] ?? 0,
            ]);

            $sync = [];
            foreach (($p['packages']['slugs'] ?? []) as $i => $slug) {
                if (isset($packageIds[$slug])) {
                    $sync[$packageIds[$slug]] = ['sort_order' => $i];
                }
            }
            $page->packages()->sync($sync);
        }

        // Meet Our Team: the live page is placeholder text, so ours asks for the real people.
        $team = ContentPage::where('slug', 'meet-our-team')->first();
        if ($team && ! $team->split) {
            $team->update(['split' => [
                'eyebrow' => 'Our people',
                'heading' => 'The people behind your trip',
                'text' => '[CONFIRM: team members, roles, photos and short bios. The live page still shows placeholder text.]',
                'bullets' => [],
                'image' => null,
            ]]);
        }
    }

    private function name(array $p): string
    {
        // The live <title> holds the real name (the H1 on hub pages is a tagline).
        return match ($p['slug']) {
            'signature-locations/eryri-snowdonia-national-park' => 'Eryri',
            'by-traveler/first-time-traveler' => 'First-Time Visitors',
            default => trim($p['seo_title']),
        };
    }
}
