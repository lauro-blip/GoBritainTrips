<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;

/** Home / shared section copy now matches the live gobritaintrips.com wording. Only values still equal to the old seeded text are replaced (admin edits are kept). */
return new class extends Migration
{
    public function up(): void
    {
        $map = json_decode(<<<'JSON'
{
 "old": {
  "hero_subtitle": "From grand country estates and storied castles to coastal villages and the wild beauty of the Highlands, discover a Britain shaped by character, culture, and remarkable places.",
  "journeys_eyebrow": "Signature Journeys",
  "journeys_text": "From iconic landmarks and historic towns to breathtaking coastlines and countryside escapes, discover thoughtfully planned journeys that reveal the very best of Britain and beyond.",
  "dest_eyebrow": "The British Isles",
  "dest_title": "A Land Of Timeless Charm.",
  "dest_text": "Distinctive places, rich heritage, and unforgettable moments woven into every journey.",
  "places_eyebrow": "Featured Places",
  "places_text": "From storied streets and historic landmarks to peaceful villages and sweeping coastlines, discover the places that give Britain its distinctive character.",
  "places_list_label": "Six Places We Know Best",
  "exp_eyebrow": "Experiences",
  "exp_text": "Some travelers start with a place. Others start with a passion. Browse Britain by what you love to do, from castle walls to country lanes, and we’ll match it with the perfect destination.",
  "why_eyebrow": "Our Difference",
  "why_title": "Why Choose Britain Trips",
  "why_text": "Personalised journeys, thoughtful details, and genuine local insight make every trip across Britain feel uniquely yours.",
  "why_items": "Local UK expertise|Our planners know the back roads, the quiet hours and the right village for lunch.|users|4|Nations Covered\nTailor-made itineraries|Start from a Signature Journey or a blank page. Every route fits your pace and interests.|map|100+|Journeys\nHandpicked stays|Castles, country houses and boutique hotels, chosen for comfort, character and location.|diamond|4|Nations Covered\nA planner who replies fast|Tell us what you have in mind and a UK trip planner comes back with a tailored quote.|headset|24h|Quote Turnaround",
  "how_eyebrow": "How It Works",
  "how_text": "Personalised trips, thoughtfully planned around the places and experiences you love.",
  "how_items": "Choose Your Destinations|Select the cities, historic landmarks, and scenic regions you’d love to visit across Britain.\nShare Your Travel Plans|Tell us your travel dates, group size, interests, and preferred experiences.\nGet Your Personalised Quote|We’ll create a tailored itinerary that matches your preferences and send you a quote for your Britain trip.",
  "gallery_eyebrow": "A Visual Journey",
  "gallery_text": "A glimpse of Britain beyond the familiar, from quiet village lanes and historic architecture to wild coastlines and landscapes worth taking the longer way for."
 },
 "new": {
  "hero_subtitle": "From grand country estates and storied medieval castles to coastal villages and rugged mountain landscapes, discover bespoke Britain tours shaped by history, culture, and unforgettable places.",
  "journeys_eyebrow": "Curated British Tours",
  "journeys_text": "From iconic landmarks and historic towns to breathtaking coastlines and countryside escapes, discover seamlessly planned tours that reveal the very best of Britain.",
  "dest_eyebrow": "Across Britain",
  "dest_title": "Explore Iconic Britain Destinations",
  "dest_text": "From historic royal capitals to rugged coastal castles, discover distinctive regions and unforgettable moments woven into every tour.",
  "places_eyebrow": "Featured Destinations",
  "places_text": "From storied royal streets and ancient landmarks to peaceful villages and sweeping coastlines, explore the destinations that define our Britain tours.",
  "places_list_label": "Six places we know best",
  "exp_eyebrow": "Curated Experiences",
  "exp_text": "Some travelers start with a place; others start with a passion. Browse our Britain tours by what you love to do—from medieval castles to countryside walks—and find your ideal itinerary.",
  "why_eyebrow": "The Go Britain Trips Difference",
  "why_title": "Why Choose Go Britain Trips",
  "why_text": "Personalized itineraries, thoughtful local details, and seamless planning make every Britain tour feel effortlessly yours.",
  "why_items": "Local British Expertise|Our specialists know the scenic back roads, the quietest visiting hours, and the best village pubs for lunch.|users|14+|Curated Routes\nTailor-Made Itineraries|Start from a Signature Tour or a blank page. Every route is built around your pace, interests, and travel dates.|map|100+|Trips Planned\nHandpicked stays|Historic castles, country manors, and boutique hotels—personally vetted for comfort, character, and location.|diamond|★|Vetted Boutique Hotels\nDedicated Trip Support|From first inquiry to flight home, enjoy personal planning and on-trip support.|headset|24h|Quote turnaround",
  "how_eyebrow": "How It Works",
  "how_text": "Custom Britain tours, thoughtfully planned around the destinations, pace, and experiences you love.",
  "how_items": "Choose Your Destinations|Browse our curated Britain tours or pick the cities, historic landmarks, and scenic regions you want to explore.\nShare Your Travel Plans|Tell us your preferred dates, group size, pace, and must-see experiences—we handle all the logistics.\nGet Your Personalized Quote Within 24 Hours|Receive a free, no-obligation itinerary and transparent quote tailored specifically to your Britain trip.",
  "gallery_eyebrow": "Iconic Britain Destinations",
  "gallery_text": "A glimpse of Britain’s most unforgettable places—from royal capitals and medieval walled towns to quiet stone villages and dramatic coastal cliffs."
 }
}
JSON, true);
        $home = Page::where('key', 'home')->first();
        if (! $home) {
            return;
        }
        $c = $home->content ?? [];
        foreach ($map['new'] as $key => $value) {
            if (($c[$key] ?? null) === $map['old'][$key]) {
                $c[$key] = $value;
            }
        }
        $home->update(['content' => $c]);
    }

    public function down(): void
    {
    }
};
