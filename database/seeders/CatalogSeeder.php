<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\Package;
use App\Models\TourType;
use Illuminate\Database\Seeder;

/**
 * Tour types, destinations and the packages copied from the live site (gobritaintrips.com):
 * titles, days/nights, prices, summaries, routes and day-by-day itineraries are in data/packages.json.
 */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['Self Drive', 'self-drive', 'car', 'Drive at your own pace with a planned route, booked stays and local tips.', 'img/self-drive.webp', 'A quiet road winding through hills'],
            ['Chauffeur Driven', 'chauffeur-driven', 'chauffeur', 'Relax as your private chauffeur handles all the driving while you explore.', 'img/chauffeur.webp', 'A winding road between stone walls in the British hills'],
            ['Coach Tours', 'coach-tours', 'coach', 'Travel with a small group on a guided coach itinerary with the logistics handled.', 'img/coach.webp', 'Honey-coloured stone houses in a Cotswold village'],
        ];
        foreach ($types as $i => [$name, $slug, $icon, $short, $img, $alt]) {
            TourType::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'icon' => $icon, 'short_description' => $short, 'image' => $img, 'image_alt' => $alt,
                'description' => "<p>[CONFIRM: describe how {$name} trips work with Go Britain Trips.]</p>",
                'seo_title' => "{$name} Tours of England & Wales | Go Britain Trips",
                'meta_description' => "{$name} holidays in England and Wales, planned around you. Request a free quote.",
                'sort_order' => $i, 'is_active' => true,
            ]);
        }

        $dests = [
            ['England', 'england', 'Royal Heritage', 'Apr - Oct', 'London • The Cotswolds • Stonehenge • Oxford', 'Castles, cathedrals, villages and coastline from London to Cornwall.', 'img/gbt-dest-england.webp', 'Big Ben and the Houses of Parliament at sunrise'],
            ['Wales', 'wales', 'Coast & Castles', 'Apr - Oct', 'Eryri • Conwy Castle • Pembrokeshire Coast • Cardiff', 'Mountains, coastline and some of the finest castles in Europe.', 'img/gbt-dest-wales.webp', 'Conwy Castle above the harbour at sunrise'],
        ];
        foreach ($dests as $i => [$name, $slug, $tag, $season, $line, $short, $img, $alt]) {
            Destination::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'tagline' => $tag, 'best_season' => $season, 'highlights_line' => $line,
                'short_description' => $short, 'image' => $img, 'image_alt' => $alt,
                'description' => "<p>[CONFIRM: write destination copy for {$name}.]</p>",
                'seo_title' => "{$name} Tours | Go Britain Trips",
                'meta_description' => "Tailor-made {$name} tours: self drive, chauffeur driven and coach. Request a free quote.",
                'sort_order' => $i, 'is_active' => true,
            ]);
        }

        $t = TourType::pluck('id', 'slug');
        $d = Destination::pluck('id', 'slug');
        $packages = json_decode(file_get_contents(__DIR__.'/data/packages.json'), true);

        foreach ($packages as $p) {
            $summary = $p['summary'] ?: null;
            Package::updateOrCreate(['slug' => $p['slug']], [
                'title' => $p['title'],
                'tour_type_id' => $t[$p['tour_type']], 'destination_id' => $d[$p['destination']],
                'nights' => $p['nights'], 'days_override' => null,
                'price_from' => $p['price'], 'price_was' => $p['price_was'], 'currency' => 'USD', 'people_going' => $p['people_going'],
                'summary' => $summary, 'route' => $p['route'],
                'description' => $p['intro'] ? '<p>'.e($p['intro']).'</p>' : null,
                'highlights' => null,
                'itinerary' => $p['itinerary'] ?: null,
                'featured_image' => $p['image'], 'featured_image_alt' => $p['title'],
                'seo_title' => $p['title'].' | Go Britain Trips',
                'meta_description' => \Illuminate\Support\Str::limit(strip_tags((string) $summary), 155),
                'is_published' => true, 'is_featured' => true, 'is_sample' => false, 'sort_order' => $p['sort_order'],
            ]);
        }
    }
}
