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
            foreach ([
                ['[PLACEHOLDER] Traveller name', '[PLACEHOLDER] Location', '[PLACEHOLDER REVIEW] Replace with a real, permissioned customer review before this page goes live.'],
                ['[PLACEHOLDER] Traveller name', '[PLACEHOLDER] Location', '[PLACEHOLDER REVIEW] Replace with a real, permissioned customer review before this page goes live.'],
                ['[PLACEHOLDER] Traveller name', '[PLACEHOLDER] Location', '[PLACEHOLDER REVIEW] Replace with a real, permissioned customer review before this page goes live.'],
            ] as $i => [$n, $l, $q]) {
                Testimonial::create(['name' => $n, 'location' => $l, 'quote' => $q, 'is_placeholder' => true, 'sort_order' => $i]);
            }
        }
    }

    private function pages(): void
    {
        $home = [
            'hero_title' => 'Uncover the Timeless Spirit of Britain',
            'hero_subtitle' => 'Tailor-made self drive, chauffeur driven and coach tours of England and Wales, planned around you.',
            'badge_1' => 'Best Price Guarantee [CONFIRM]',
            'badge_2' => 'Local Experts',
            'badge_3' => '[CONFIRM: reviews badge]',
            'why_title' => 'Why travellers choose us',
            'why_items' => "Tailor-made, never off the shelf|Every trip is shaped around your dates, pace and interests.\nLocal knowledge|Routes, stays and tips from people who know England and Wales.\nOne point of contact|A travel specialist looks after you from first quote to return home.\nFree, no-obligation quotes [CONFIRM]|Tell us what you want and we come back with a clear plan.",
            'types_title' => 'Choose how you want to travel',
            'packages_title' => 'Featured trips',
            'how_title' => 'How it works',
            'how_items' => "Tell us your plans|Answer a few quick questions about when, where and how you want to travel.\nGet your tailored quote|A specialist builds a trip around you and sends a clear quote.\nTravel with confidence|Relax while we look after the details of your journey.",
            'testimonials_title' => 'What travellers say',
            'faq_title' => 'Frequently asked questions',
            'cta_title' => 'Ready to start planning your trip?',
            'cta_text' => 'It takes less than 30 seconds to tell us what you have in mind.',
        ];
        $this->page('home', 'Home', ['content' => $home,
            'seo_title' => 'England & Wales Tours: Self Drive, Chauffeur & Coach | Go Britain Trips',
            'meta_description' => 'Tailor-made England and Wales tours. Self drive, chauffeur driven or coach. Answer a few quick questions and get a free quote.']);

        $this->page('about', 'About Us', [
            'body' => '<p>[CONFIRM: write the Go Britain Trips story: who you are, how long you have operated, and what makes your trips different. Do not add statistics or awards until verified.]</p>',
            'seo_title' => 'About Go Britain Trips', 'meta_description' => 'About Go Britain Trips and how we plan tailor-made tours of England and Wales.']);

        $this->page('contact', 'Contact Us', [
            'body' => '<p>Tell us about the trip you have in mind and a travel specialist will get back to you.</p>',
            'seo_title' => 'Contact Go Britain Trips', 'meta_description' => 'Contact Go Britain Trips to plan your England and Wales tour and request a free quote.']);

        $notice = '<p><strong>STARTER TEMPLATE: not legal advice. Have a qualified professional review and adapt before launch.</strong> Replace every [CONFIRM] item.</p>';

        $this->page('terms', 'Terms and Conditions', ['seo_title' => 'Terms and Conditions | Go Britain Trips', 'meta_description' => 'Terms and conditions for using this website and booking with Go Britain Trips.',
            'body' => $notice.'<h2>1. About these terms</h2><p>These terms apply to your use of this website and to enquiries made to {company}. [CONFIRM: registered company details.]</p>
<h2>2. Enquiries and quotes</h2><p>Submitting an enquiry does not create a booking. Quotes are subject to availability and the terms stated in the quote. [CONFIRM: validity period.]</p>
<h2>3. Bookings, payments and cancellations</h2><p>[CONFIRM: deposit, balance, cancellation and amendment terms.]</p>
<h2>4. SMS and phone contact</h2><p>If you give us your phone number you consent to receive SMS messages from {company} about your enquiry, booking updates, itinerary updates, reminders and customer support. Message and data rates may apply. Reply STOP to unsubscribe or HELP for assistance. Consent is not a condition of purchase.</p>
<h2>5. Liability</h2><p>[CONFIRM: liability, travel insurance and force majeure wording.]</p>
<h2>6. Governing law</h2><p>[CONFIRM: governing law and jurisdiction.]</p>
<h2>7. Contact</h2><p>Questions about these terms: see the contact details in the footer of this website.</p>']);

        $this->page('privacy', 'Privacy Policy', ['seo_title' => 'Privacy Policy | Go Britain Trips', 'meta_description' => 'How Go Britain Trips collects, uses and protects your personal data.',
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
