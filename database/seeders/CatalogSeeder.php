<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\Package;
use App\Models\TourType;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['Self Drive', 'self-drive', 'car', 'Drive at your own pace with a planned route, booked stays and local tips.', 'img/self-drive.webp', 'A car on a quiet country road'],
            ['Chauffeur Driven', 'chauffeur-driven', 'chauffeur', 'Sit back while a local driver-guide takes care of the roads and the stories.', 'img/chauffeur.webp', 'A scenic road through rolling hills'],
            ['Coach Tours', 'coach-tours', 'coach', 'Travel with a small group on a guided coach itinerary with the logistics handled.', 'img/coach.webp', 'A historic town street'],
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
            ['England', 'england', 'Castles, cathedrals, villages and coastline from London to Cornwall.', 'img/england.webp', 'A stone village in the English countryside'],
            ['Wales', 'wales', 'Mountains, coastline and some of the finest castles in Europe.', 'img/wales.webp', 'A rugged Welsh coastline'],
        ];
        foreach ($dests as $i => [$name, $slug, $short, $img, $alt]) {
            Destination::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'short_description' => $short, 'image' => $img, 'image_alt' => $alt,
                'description' => "<p>[CONFIRM: write destination copy for {$name}.]</p>",
                'seo_title' => "{$name} Tours | Go Britain Trips",
                'meta_description' => "Tailor-made {$name} tours: self drive, chauffeur driven and coach. Request a free quote.",
                'sort_order' => $i, 'is_active' => true,
            ]);
        }

        // SAMPLE packages. No prices are invented: price_from stays null until real data is entered.
        $t = TourType::pluck('id', 'slug');
        $d = Destination::pluck('id', 'slug');
        $samples = [
            ['Classic England Self Drive', 'england', 'self-drive', 7, 'img/england.webp'],
            ['Wales Castles & Coast Self Drive', 'wales', 'self-drive', 7, 'img/wales.webp'],
            ['England Chauffeur Journey', 'england', 'chauffeur-driven', 7, 'img/chauffeur.webp'],
            ['Wales Chauffeur Adventure', 'wales', 'chauffeur-driven', 8, 'img/wales.webp'],
            ['England Highlights by Coach', 'england', 'coach-tours', 6, 'img/coach.webp'],
            ['England & Wales Grand Coach Tour', 'wales', 'coach-tours', 9, 'img/england.webp'],
        ];
        foreach ($samples as $i => [$title, $dest, $type, $nights, $img]) {
            $full = "[SAMPLE] {$title}";
            Package::updateOrCreate(['slug' => \Illuminate\Support\Str::slug($title)], [
                'title' => $full,
                'tour_type_id' => $t[$type], 'destination_id' => $d[$dest],
                'nights' => $nights, 'price_from' => null, 'currency' => 'USD',
                'summary' => '[SAMPLE] Placeholder summary. Replace with the real package description.',
                'description' => '<p>[SAMPLE] Placeholder description. Replace this in the admin under Packages.</p>',
                'highlights' => ['[SAMPLE] Highlight one', '[SAMPLE] Highlight two', '[SAMPLE] Highlight three'],
                'itinerary' => [
                    ['title' => 'Day 1', 'body' => '[SAMPLE] Arrival and first night.'],
                    ['title' => 'Day 2', 'body' => '[SAMPLE] Placeholder itinerary day.'],
                ],
                'inclusions' => ['[SAMPLE] Accommodation', '[SAMPLE] Local support'],
                'exclusions' => ['[SAMPLE] International flights'],
                'faqs' => [['question' => '[SAMPLE] Can this trip be changed?', 'answer' => '[SAMPLE] Placeholder answer.']],
                'featured_image' => $img, 'featured_image_alt' => "Sample photo for {$title}",
                'seo_title' => "{$title} | Go Britain Trips",
                'meta_description' => "{$title}: a ".($nights + 1)."-day trip. Request a free quote.",
                'is_published' => true, 'is_featured' => true, 'is_sample' => true, 'sort_order' => $i,
            ]);
        }
    }
}
