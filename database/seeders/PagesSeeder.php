<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Page;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class PagesSeeder extends Seeder
{
    public function run(): void
    {
        $this->pages();

        if (! Faq::exists()) {
            // The live site's FAQ page is Lorem ipsum, so these are real starter answers to confirm.
            $faqs = [
                ['Which kinds of trip can I choose?', 'We plan self drive, chauffeur driven and coach tours of England and Wales. Tell us which style appeals and we will shape a quote around it.'],
                ['How do I get a quote?', 'Answer the short questions at the top of the page or use any "Get a Quote" button. A travel specialist will contact you with a tailored quote.'],
                ['Can I change the itinerary?', '[CONFIRM: how customisable are trips and what does it cost?]'],
                ['When should I book?', '[CONFIRM: recommended booking window and deposit terms.]'],
                ['What is included in the price?', '[CONFIRM: standard inclusions and exclusions.]'],
                ['Do you offer help with flights?', '[CONFIRM: whether flights are bookable through you.]'],
            ];
            foreach ($faqs as $i => [$q, $a]) {
                Faq::create(['question' => $q, 'answer' => $a, 'sort_order' => $i]);
            }
        }

        if (! Testimonial::exists()) {
            // Copied from the live site (home slider + testimonials page). Verify they are real and permissioned.
            foreach ([
                ['Hannah & Tom', 'June 2026', 'They Knew Which Pub Had The Fire Lit And Which Footpath Would Be Quiet. It Felt Like Travelling With Old Friends Who Live There.'],
                ['Emily R.', '3 days ago', 'Every detail was thoughtfully arranged, making it easy to enjoy Edinburgh’s historic streets and the stunning Highland scenery. It was a trip we’ll always remember.'],
                ['James and Olivia M.', '5 days ago', 'We loved the charming villages, beautiful countryside, and relaxed pace. The itinerary gave us time to enjoy each place without feeling rushed.'],
                ['Michael D.', '7 days ago', 'Wales exceeded our expectations. The castles, mountain views, and welcoming little towns made every stop feel special. We would happily return.'],
            ] as $i => [$n, $l, $q]) {
                Testimonial::create(['name' => $n, 'location' => $l, 'quote' => $q, 'is_placeholder' => false, 'sort_order' => $i]);
            }
        }
    }

    private function pages(): void
    {
        $home = [
            'hero_title' => 'Uncover The Timeless',
            'hero_title_em' => 'Spirit Of Britain',
            'hero_subtitle' => 'From grand country estates and storied castles to coastal villages and the wild beauty of the Highlands, discover a Britain shaped by character, culture, and remarkable places.',
            'badge_1' => 'Free. No Obligation',
            'badge_2' => 'Your Data Stays Private',
            'badge_3' => 'Support All The Way',
            'hero_places' => "London\nThe Cotswolds\nLake District\nCornwall\nBath\nYork\nCardiff\nOxford\nSnowdonia\nCambridge\nStonehenge\nJurassic Coast",
            'journeys_eyebrow' => 'Signature Journeys',
            'journeys_title' => 'Journeys Worth The Crossing',
            'journeys_text' => 'From iconic landmarks and historic towns to breathtaking coastlines and countryside escapes, discover thoughtfully planned journeys that reveal the very best of Britain and beyond.',
            'dest_eyebrow' => 'The British Isles',
            'dest_title' => 'A Land Of Timeless Charm.',
            'dest_text' => 'Distinctive places, rich heritage, and unforgettable moments woven into every journey.',
            'types_eyebrow' => 'Tour Types',
            'types_title' => 'Choose How You Want To Travel',
            'types_text' => 'Self drive, chauffeur driven or coach: every style, planned around you.',
            'places_eyebrow' => 'Featured Places',
            'places_title' => 'A Closer Look At Britain',
            'places_text' => 'From storied streets and historic landmarks to peaceful villages and sweeping coastlines, discover the places that give Britain its distinctive character.',
            'places_list_label' => 'Six Places We Know Best',
            'exp_eyebrow' => 'Experiences',
            'exp_title' => 'Discover Britain Your Way',
            'exp_text' => 'Some travelers start with a place. Others start with a passion. Browse Britain by what you love to do, from castle walls to country lanes, and we’ll match it with the perfect destination.',
            'why_eyebrow' => 'Our Difference',
            'why_title' => 'Why Choose Britain Trips',
            'why_text' => 'Personalised journeys, thoughtful details, and genuine local insight make every trip across Britain feel uniquely yours.',
            'why_items' => "Local UK expertise|Our planners know the back roads, the quiet hours and the right village for lunch.|users|4|Nations Covered\nTailor-made itineraries|Start from a Signature Journey or a blank page. Every route fits your pace and interests.|map|100+|Journeys\nHandpicked stays|Castles, country houses and boutique hotels, chosen for comfort, character and location.|diamond|4|Nations Covered\nA planner who replies fast|Tell us what you have in mind and a UK trip planner comes back with a tailored quote.|headset|24h|Quote Turnaround",
            'how_eyebrow' => 'How It Works',
            'how_title' => 'Your Britain Journey Starts Here',
            'how_text' => 'Personalised trips, thoughtfully planned around the places and experiences you love.',
            'how_items' => "Choose Your Destinations|Select the cities, historic landmarks, and scenic regions you’d love to visit across Britain.\nShare Your Travel Plans|Tell us your travel dates, group size, interests, and preferred experiences.\nGet Your Personalised Quote|We’ll create a tailored itinerary that matches your preferences and send you a quote for your Britain trip.",
            'gallery_eyebrow' => 'A Visual Journey',
            'gallery_title' => 'Beyond The Postcard',
            'gallery_text' => 'A glimpse of Britain beyond the familiar, from quiet village lanes and historic architecture to wild coastlines and landscapes worth taking the longer way for.',
            'story_eyebrow' => 'Our Story',
            'story_title' => 'A Legacy Of British Journeys',
            'story_text' => 'From our early beginnings to the journeys we create today, every milestone reflects our commitment to thoughtful planning, personal service, and meaningful travel across Britain.',
            'partners_eyebrow' => 'Our Trusted Global Travel Partners',
            'partners_title' => 'Our Partners',
            'partners_text' => 'Specialist travel brands, each an expert in its own region, working together to craft journeys worth remembering.',
            'faq_eyebrow' => 'FAQ',
            'faq_title' => 'Frequently Asked Questions',
            'cta_title' => 'Ready For Your Own British Adventure?',
            'cta_text' => 'Let\'s make it remarkable.',
        ];
        $this->page('home', 'Home', ['content' => $home,
            'seo_title' => 'England & Wales Tours: Self Drive, Chauffeur & Coach | Go Britain Trips',
            'meta_description' => 'Tailor-made England and Wales tours. Self drive, chauffeur driven or coach. Answer a few quick questions and get a free quote.']);

        $this->page('about', 'About Us', [
            'content' => ['hero_title' => 'Go Britain Trips', 'hero_text' => 'We create personalised journeys through Britain’s historic cities, charming villages, and remarkable landscapes, shaped around your travel style.'],
            'body' => '<p>[CONFIRM: write the Go Britain Trips story: who you are, how long you have operated, and what makes your trips different. Do not add statistics or awards until verified.]</p>',
            'seo_title' => 'About Go Britain Trips', 'meta_description' => 'About Go Britain Trips and how we plan tailor-made tours of England and Wales.']);

        $this->page('contact', 'Contact Us', [
            'content' => ['hero_title' => 'Your Britain Journey Starts Here', 'hero_text' => 'Tell us what you have in mind, and we’ll help shape a Britain trip around your interests, pace, and travel style.'],
            'body' => '<p>Tell us about the trip you have in mind and a travel specialist will get back to you.</p>',
            'seo_title' => 'Contact Go Britain Trips', 'meta_description' => 'Contact Go Britain Trips to plan your England and Wales tour and request a free quote.']);

        $notice = '<p><strong>STARTER TEMPLATE: not legal advice. Have a qualified professional review and adapt before launch.</strong> Replace every [CONFIRM] item. (The live site\'s Terms page is placeholder Lorem ipsum, so this is new starter text.)</p>';

        $this->page('terms', 'Terms and Conditions', [
            'content' => ['hero_title' => 'Clear Details, Confident Travel', 'hero_text' => 'Find the essential terms and conditions for booking with Go Britain Trips, including the details that help you plan your journey with clarity and confidence.'],
            'seo_title' => 'Terms and Conditions | Go Britain Trips', 'meta_description' => 'Terms and conditions for using this website and booking with Go Britain Trips.',
            'body' => $notice.'<h2>1. About these terms</h2><p>These terms apply to your use of this website and to enquiries made to {company}. [CONFIRM: registered company details.]</p>
<h2>2. Enquiries and quotes</h2><p>Submitting an enquiry does not create a booking. Quotes are subject to availability and the terms stated in the quote. [CONFIRM: validity period.]</p>
<h2>3. Bookings, payments and cancellations</h2><p>[CONFIRM: deposit, balance, cancellation and amendment terms.]</p>
<h2>4. SMS and phone contact</h2><p>If you give us your phone number you consent to receive SMS messages from {company} about your enquiry, booking updates, itinerary updates, reminders and customer support. Message and data rates may apply. Reply STOP to unsubscribe or HELP for assistance. Consent is not a condition of purchase.</p>
<h2>5. Liability</h2><p>[CONFIRM: liability, travel insurance and force majeure wording.]</p>
<h2>6. Governing law</h2><p>[CONFIRM: governing law and jurisdiction.]</p>
<h2>7. Contact</h2><p>Questions about these terms: see the contact details in the footer of this website.</p>']);

        $this->page('privacy', 'Privacy Policy', [
            'content' => ['hero_title' => 'Your Information, Protected', 'hero_text' => 'Learn how Go Britain Trips collects, uses, and protects your personal information when you plan your journey with us.'],
            'seo_title' => 'Privacy Policy | Go Britain Trips', 'meta_description' => 'How Go Britain Trips collects, uses and protects your personal data.',
            'body' => $notice.'<h2>1. Who we are</h2><p>{company} is responsible for your personal data. [CONFIRM: registered address and data protection contact.]</p>
<h2>2. What we collect</h2><p>Name, email, phone number, travel preferences, and your enquiry answers; technical data such as IP address, browser and the page you submitted from; and marketing source data (UTM parameters and ad click IDs).</p>
<h2>3. Why we use it</h2><p>To respond to your enquiry, prepare quotes, contact you about your trip (including by SMS where you consented), keep records of your consent, and measure our advertising.</p>
<h2>4. Sharing</h2><p>We use service providers such as email, customer relationship management, analytics and advertising platforms. [CONFIRM: full processor list and any international transfers.]</p>
<h2>5. Retention</h2><p>[CONFIRM: retention periods.]</p>
<h2>6. Your rights</h2><p>[CONFIRM: access, correction, deletion and objection rights and how to exercise them.]</p>
<h2>7. Cookies</h2><p>We use cookies to remember your first visit source and, where enabled, for analytics. [CONFIRM: cookie list and consent approach.]</p>']);
    }

    private function page(string $key, string $title, array $data): void
    {
        if (! Page::where('key', $key)->exists()) {
            Page::create(['key' => $key, 'title' => $title] + $data);
        }
    }
}
