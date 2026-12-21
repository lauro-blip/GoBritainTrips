<?php

namespace Database\Seeders;

use App\Models\HomeItem;
use Illuminate\Database\Seeder;

/** Home page blocks copied from the live site. Edit them in admin > Home blocks. */
class HomeItemsSeeder extends Seeder
{
    public function run(): void
    {
        if (HomeItem::exists()) {
            return; // never overwrite admin edits
        }

        $n = 0;
        $add = function (string $group, array $data) use (&$n) {
            HomeItem::create($data + ['group' => $group, 'sort_order' => $n++]);
        };

        // Featured places: [title, grid ref, image, map, meta]
        $places = [
            ['London', 'TQ 30 80', 'gbt-place-london', 'gbt-map-london', [['County', 'Greater London'], ['Best season', 'April – October'], ['Signature experience', 'Private Royal London & Thames Cruise'], ['Region', 'Southeast England']], 'St Paul\'s Cathedral beyond the Millennium Bridge at sunset'],
            ['Bath', 'ST 75 64', 'gbt-place-bath', 'gbt-map-bath', [['County', 'Somerset'], ['Best season', 'April – October'], ['Signature experience', 'Thermae Bath Spa Visit'], ['Region', 'Southeast England']], 'A couple walking in front of the Royal Crescent in Bath'],
            ['The Cotswolds', 'SP 12 34', 'gbt-place-cotswolds', 'gbt-map-cotswolds', [['County', 'Gloucestershire & Oxfordshire'], ['Best season', 'May – September'], ['Signature experience', 'Private Country Estate Visit'], ['Region', 'Southeast England']], 'A stone bridge and weeping willow in a Cotswold village'],
            ['The Lake District', 'NY 39 00', 'gbt-place-lakes', 'gbt-map-lakes', [['County', 'Cumbria'], ['Best season', 'May – September'], ['Signature experience', 'Private Windermere Cruise'], ['Region', 'Northwest England']], 'A steam launch on a misty Lake District lake'],
            ['Cornwall', 'SW 38 22', 'gbt-place-cornwall', 'gbt-map-cornwall', [['County', 'Cornwall'], ['Best season', 'May – September'], ['Signature experience', 'Private Coastal Excursion'], ['Region', 'Southwest England']], 'St Michael\'s Mount and its causeway at low tide'],
            ['York', 'SE 60 52', 'gbt-place-york', 'gbt-map-york', [], 'Medieval timber-framed street in York'],
        ];
        foreach ($places as [$title, $ref, $img, $map, $meta, $alt]) {
            $add('place', ['title' => $title, 'value' => $ref, 'image' => "img/{$img}.webp", 'image_alt' => $alt,
                'extra_image' => "img/{$map}.webp", 'meta' => array_map(fn ($r) => ['label' => $r[0], 'value' => $r[1]], $meta)]);
        }

        // Experiences: [title, description, journeys, season, image, alt]
        $exp = [
            ['Castles & History', 'Fortresses, abbeys and royal houses across the four nations.', '25', 'Year round', 'gbt-exp-castles', 'A castle on a beach at sunrise'],
            ['Countryside Walks', 'Rolling hills, quiet villages and coastal paths at your own pace.', '15', 'Apr-Oct', 'gbt-exp-walks', 'Two walkers on a misty hillside path'],
            ['Afternoon Tea', 'A beloved British tradition, served with elegance.', '12', 'Year round', 'gbt-exp-tea', 'Afternoon tea on a terrace overlooking a coastal village'],
            ['Literary Britain', 'Follow in the footsteps of Britain\'s greatest storytellers.', '18', 'Year round', 'gbt-exp-literary', 'A timber-framed historic house'],
            ['Whisky & Gin Trails', 'Taste Britain\'s finest spirits at the source.', '10', 'Year round', 'gbt-exp-whisky', 'A distillery in a mountain valley'],
            ['Film Locations', 'Step into the scenes from your favorite films and series.', '10', 'Year round', 'gbt-exp-film', 'A grand country house behind a cedar tree'],
        ];
        foreach ($exp as [$title, $desc, $j, $season, $img, $alt]) {
            $add('experience', ['title' => $title, 'subtitle' => $desc, 'image' => "img/{$img}.webp", 'image_alt' => $alt,
                'meta' => [['label' => 'Journey', 'value' => $j], ['label' => 'Season', 'value' => $season], ['label' => 'Reviews', 'value' => '5.0']]]);
        }

        // Gallery
        foreach ([
            ['Castles And Highlands', 'gbt-gal-castles', 'A castle on a tidal island among misty hills', 'castle, snowdon'],
            ['Charming Country Villages', 'gbt-gal-villages', 'Stone cottages along a village stream', 'cotswold, village, rye, hay-on-wye'],
            ['Royal Sights And City Life', 'gbt-gal-royal', 'Westminster Bridge and the Houses of Parliament', 'royal, london'],
            ['Lakes And Mountain Views', 'gbt-gal-lakes', 'A wooden jetty on a misty lake', 'lake, snowdonia, brecon'],
            ['Coastal Towns And Cliffs', 'gbt-gal-coast', 'A coastal village and cliffs at low tide', 'coast, cliffs, cornwall, st ives, tenby'],
            ['Medieval Streets And Heritage', 'gbt-gal-medieval', 'A cobbled medieval street with timber-framed houses', 'medieval, canterbury, york, chester, salisbury'],
        ] as [$title, $img, $alt, $kw]) {
            $add('gallery', ['title' => $title, 'value' => $kw, 'image' => "img/{$img}.webp", 'image_alt' => $alt]);
        }

        // Story stats (copied from the live site: verify before launch)
        foreach ([
            ['Travelers hosted', 'from 31 countries', '214+', 'users'],
            ['Places visited', 'villages, cities and coasts', '149', 'map'],
            ['Years of experience', 'since our first private tour', '12', 'calendar'],
            ['Hours of support', 'a real person, always', '24/7', 'headset'],
        ] as [$title, $sub, $value, $icon]) {
            $add('stat', ['title' => $title, 'subtitle' => $sub, 'value' => $value, 'icon' => $icon]);
        }

        // Partner brands (white logos)
        foreach ([
            ['Go Italia Trips', 'main-logo-transparent-white.png'], ['Go Asian Tours', 'Go-Asian-Tours.png'], ['Go Irish Tours', 'Go-Irish-Tours-Logo.png'],
            ['Go Scottish Tours', 'Go-Scotish-Tours-Logo.png'], ['Go Iceland Tours', 'Go-Iceland-Tours.png'], ['Go Euro Golf', 'Go-Euro-Golf.png'],
            ['Go Rail Travel', 'grt-transparent-logo-white-1.png'], ['Stagit.ie', 'Stagit-logo.png'],
        ] as [$title, $file]) {
            $add('partner', ['title' => $title, 'image' => "img/partners/{$file}", 'image_alt' => $title]);
        }
    }
}
