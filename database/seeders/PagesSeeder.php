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
                ['Patricia H.', '3 days ago', '“Wonderful time on our 9-day private driver tour through London, the Cotswolds, and North Wales! Tina Bennett set everything up smoothly—even with our last-minute changes—and Conwy Castle was unforgettable.”'],
                ['David G.', '5 days ago', '“We just got back from a 10-day self-driving trip across southern England! Jessica Murphy listened to everything we wanted, booked amazing country-house stays, and made every stop effortless.”'],
                ['Stephanie V.', '7 days ago', '“Wales exceeded every expectation! Daniel Mahon planned an 11-day route through Eryri (Snowdonia), Portmeirion, and the Lake District with charming local inns we never would have found on our own.”'],
                ['Karen W.', '1 week ago', '“Our first trip to England couldn’t have gone more smoothly! Mark Hyland organized an 8-day scenic rail journey connecting London, Bath, and York with boutique hotels right near every station.”'],
                ['Rachel K.', '2 weeks ago', '“As a solo traveler, I felt completely supported from start to finish. Sophie crafted a 9-day coastal itinerary through Cornwall and Pembrokeshire with welcoming B&Bs and breathtaking cliff walks.”'],
                ['Michael O.', '2 weeks ago', '“Ben Kilmurray planned a custom 8-day England and Wales itinerary for three generations of our family. From Stratford-upon-Avon to Cardiff Castle, everything ran like clockwork without any stress!”'],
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
            'hero_subtitle' => 'From grand country estates and storied medieval castles to coastal villages and rugged mountain landscapes, discover bespoke Britain tours shaped by history, culture, and unforgettable places.',
            'badge_1' => 'Free. No Obligation',
            'badge_2' => 'Your Data Stays Private',
            'badge_3' => 'Support All The Way',
            'hero_places' => "London\nThe Cotswolds\nLake District\nCornwall\nBath\nYork\nCardiff\nOxford\nSnowdonia\nCambridge\nStonehenge\nJurassic Coast",
            'journeys_eyebrow' => 'Curated British Tours',
            'journeys_title' => 'Journeys Worth The Crossing',
            'journeys_text' => 'From iconic landmarks and historic towns to breathtaking coastlines and countryside escapes, discover seamlessly planned tours that reveal the very best of Britain.',
            'dest_eyebrow' => 'Across Britain',
            'dest_title' => 'Explore Iconic Britain Destinations',
            'dest_text' => 'From historic royal capitals to rugged coastal castles, discover distinctive regions and unforgettable moments woven into every tour.',
            'types_eyebrow' => 'Tour Types',
            'types_title' => 'Choose How You Want To Travel',
            'types_text' => 'Self drive, chauffeur driven or coach: every style, planned around you.',
            'places_eyebrow' => 'Featured Destinations',
            'places_title' => 'A Closer Look At Britain',
            'places_text' => 'From storied royal streets and ancient landmarks to peaceful villages and sweeping coastlines, explore the destinations that define our Britain tours.',
            'places_list_label' => 'Six places we know best',
            'exp_eyebrow' => 'Curated Experiences',
            'exp_title' => 'Discover Britain Your Way',
            'exp_text' => 'Some travelers start with a place; others start with a passion. Browse our Britain tours by what you love to do—from medieval castles to countryside walks—and find your ideal itinerary.',
            'why_eyebrow' => 'The Go Britain Trips Difference',
            'why_title' => 'Why Choose Go Britain Trips',
            'why_text' => 'Personalized itineraries, thoughtful local details, and seamless planning make every Britain tour feel effortlessly yours.',
            'why_items' => "Local British Expertise|Our specialists know the scenic back roads, the quietest visiting hours, and the best village pubs for lunch.|users|14+|Curated Routes\nTailor-Made Itineraries|Start from a Signature Tour or a blank page. Every route is built around your pace, interests, and travel dates.|map|100+|Trips Planned\nHandpicked stays|Historic castles, country manors, and boutique hotels—personally vetted for comfort, character, and location.|diamond|★|Vetted Boutique Hotels\nDedicated Trip Support|From first inquiry to flight home, enjoy personal planning and on-trip support.|headset|24h|Quote turnaround",
            'how_eyebrow' => 'How It Works',
            'how_title' => 'Your Britain Journey Starts Here',
            'how_text' => 'Custom Britain tours, thoughtfully planned around the destinations, pace, and experiences you love.',
            'how_items' => "Choose Your Destinations|Browse our curated Britain tours or pick the cities, historic landmarks, and scenic regions you want to explore.\nShare Your Travel Plans|Tell us your preferred dates, group size, pace, and must-see experiences—we handle all the logistics.\nGet Your Personalized Quote Within 24 Hours|Receive a free, no-obligation itinerary and transparent quote tailored specifically to your Britain trip.",
            'gallery_eyebrow' => 'Iconic Britain Destinations',
            'gallery_title' => 'Beyond The Postcard',
            'gallery_text' => 'A glimpse of Britain’s most unforgettable places—from royal capitals and medieval walled towns to quiet stone villages and dramatic coastal cliffs.',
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
