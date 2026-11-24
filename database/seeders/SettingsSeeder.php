<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        // Only fills keys that do not exist yet, so re-seeding never overwrites admin edits.
        $defaults = [
            'brand_name' => 'Go Britain Trips',
            'company_name' => 'Go Britain Trips',     // legal name: used in consent text + legal pages [CONFIRM]
            'tagline' => 'Tailor-made trips through England and Wales',
            'email' => 'info@gobritaintrips.com',
            'phone' => '[CONFIRM: phone]',
            'phone_tel' => '',                        // digits only, e.g. +441234567890. Empty = no click-to-call link
            'address' => 'Mullingar, Co. Westmeath, N91 N6CW',   // [CONFIRM] copied from live site
            'opening_hours' => 'Mon–Fri, 9am–6pm UK',
            'notification_emails' => 'info@gobritaintrips.com',
            'social_facebook' => '',
            'social_instagram' => '',
            'social_youtube' => '',
            'gtm_id' => '',
            'recaptcha_site_key' => '',               // blank = use .env value
            'recaptcha_secret_key' => '',
            'footer_text' => 'Tailor-made journeys across Britain, shaped around your interests, pace, and the places you long to see.',
            'rating_score' => '4.9/5',
            'modal_heading' => 'Fill out this form and get your free quote',
            'default_meta_title' => 'Go Britain Trips | England & Wales Tours',
            'default_meta_description' => 'Self drive, chauffeur driven and coach tours of England and Wales, planned around you. Request your free quote today.',
            'logo' => '',
            'favicon' => 'img/favicon.webp',
            'default_og_image' => 'img/gbt-hero.webp',
        ];
        foreach ($defaults as $k => $v) {
            if (! Setting::whereKey($k)->exists()) {
                Setting::create(['key' => $k, 'value' => $v]);
            }
        }
        \Illuminate\Support\Facades\Cache::forget('site_settings');
    }
}
