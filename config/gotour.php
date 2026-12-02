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
    'terms_version' => '2026-11-24.1',

    // Tracking params captured on first touch and kept for this many days.
    'tracking_days' => 30,
    'tracking_params' => [
        'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content',
        'gclid', 'gbraid', 'wbraid',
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

    // Country dial codes offered on forms: [code, label].
    'dial_codes' => [
        ['+1', 'US / Canada (+1)'], ['+44', 'United Kingdom (+44)'],
        ['+353', 'Ireland (+353)'], ['+61', 'Australia (+61)'], ['+64', 'New Zealand (+64)'],
        ['+27', 'South Africa (+27)'], ['+49', 'Germany (+49)'], ['+33', 'France (+33)'],
        ['+31', 'Netherlands (+31)'], ['+34', 'Spain (+34)'], ['+39', 'Italy (+39)'],
        ['+41', 'Switzerland (+41)'], ['+46', 'Sweden (+46)'], ['+45', 'Denmark (+45)'],
        ['+47', 'Norway (+47)'], ['+91', 'India (+91)'], ['+65', 'Singapore (+65)'],
        ['+852', 'Hong Kong (+852)'], ['+81', 'Japan (+81)'], ['+971', 'UAE (+971)'],
        ['+52', 'Mexico (+52)'], ['+55', 'Brazil (+55)'],
    ],

    'second_quote_options' => [
        'yes' => 'Yes, please send me a second quote from a partner',
        'no' => 'No, thank you',
    ],
];
