<?php

/*
|--------------------------------------------------------------------------
| GoTour brand-site configuration
|--------------------------------------------------------------------------
| Business rules that must not drift. See CLAUDE.md before changing.
*/

return [
    /*
     * Consent text shown on EVERY enquiry form. [Company Name] is replaced by the
     * legal company name from site settings. Do not reword: it is stored verbatim
     * with each enquiry as chargeback / compliance evidence.
     * The two {terms} / {privacy} markers become links in the browser; the stored
     * text uses the plain words "Terms and Conditions" and "Privacy Policy".
     */
    'consent_text' => 'I agree to the {terms} and {privacy} provided by [Company Name]. By providing my phone number, I consent to receive SMS messages from [Company Name] regarding my enquiry, booking updates, itinerary updates, reminders, and customer support. Message and data rates may apply. Reply STOP to unsubscribe or HELP for assistance. Consent is not a condition of purchase.',

    // Bump when the consent wording or legal pages change materially.
    'terms_version' => '2026-12-29.1',

    // Tracking params captured on first touch and kept for this many days.
    // Tracking tags (GTM, Ads, Pixel, Clarity) are emitted only when APP_ENV is in this list (comma separated in .env).
    'tracking_envs' => array_filter(array_map('trim', explode(',', (string) env('TRACKING_ENVS', 'production')))),
    // Fallback Tag Manager ID when none is saved in Admin > Trust & tracking.
    'gtm_id' => env('GTM_ID'),
    'tracking_days' => 90,
    'tracking_params' => [
        'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content',
        'gclid', 'gbraid', 'wbraid', 'msclkid', 'fbclid',
    ],

    // Enquiries per IP per minute.
    'rate_limit_per_minute' => 5,

    'recaptcha' => [
        'site_key' => env('RECAPTCHA_SITE_KEY'),
        'secret_key' => env('RECAPTCHA_SECRET_KEY'),
        'verify_url' => 'https://www.google.com/recaptcha/api/siteverify',
    ],

    // Google Sheet log (Apps Script web app). Admin > Google Sheet values override these.
    'sheets' => [
        'url' => env('GOOGLE_SHEET_WEBHOOK_URL'),
        'secret' => env('GOOGLE_SHEET_SECRET'),
    ],

    'ghl' => [
        'token' => env('GHL_API_TOKEN'),
        'location_id' => env('GHL_LOCATION_ID'),
        'base_url' => 'https://services.leadconnectorhq.com',
        'api_version' => '2021-07-28',
    ],

    // Countries offered on the phone field: [ISO code, label, dial code, optional text put in the number field (default = dial code)]. The first-listed US is the default.
    // Number rules per country live in App\Support\PhoneNumber (add rules there before adding a country here).
    'dial_codes' => [
        ['AU', 'Australia (+61)', '+61'],
        ['CA', 'Canada (+1)', '+1'],
        ['VI', 'US Virgin Islands (+1-340)', '+1', '+1 340'],
        ['US', 'United States (+1)', '+1'],
    ],
    'default_country' => 'US',

    // Dropdown choices for the optional "group size" and "nights" fields (value = label shown and sent on).
    'group_size_options' => ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11-15', '16-25', '26+'],
    'nights_options' => ['3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15-21', '22+'],

    'second_quote_options' => [
        'yes' => 'Yes, please send me a second quote from a partner',
        'no' => 'No, thank you',
    ],
];
