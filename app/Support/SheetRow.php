<?php

namespace App\Support;

use App\Models\Enquiry;
use App\Services\Ghl\GhlFields;
use Illuminate\Support\Str;

/** Builds the Google Sheet tab name and the row (every stored field) for an enquiry. One tab per form. */
class SheetRow
{
    public const TABS = [
        'hero_quiz' => 'Hero Quiz',
        'header_modal' => 'Quote Popup',
        'package_quote' => 'Package Quote',
        'package_question' => 'Ask a Question',
        'contact_page' => 'Contact',
        'tour_type_quote' => 'Tour Type Quote',
        'cta_form' => 'Call to Action',
    ];

    public static function tab(Enquiry $e): string
    {
        return self::TABS[$e->form_name] ?? Str::title(str_replace('_', ' ', (string) $e->form_name));
    }

    /** @return array<string, string> column name => value, in sheet column order */
    public static function row(Enquiry $e): array
    {
        $row = [
            'Enquiry ID' => (string) $e->id,
            'Submitted At' => $e->created_at?->format('Y-m-d H:i:s'),
            'Form' => self::tab($e),
            'First Name' => $e->first_name,
            'Last Name' => $e->last_name,
            'Email' => $e->email,
            'Phone' => $e->phone_e164,
            GhlFields::PREFERRED_TRAVEL_DATE => $e->travel_date,
            GhlFields::SECOND_QUOTE => $e->second_quote,
            GhlFields::SPECIAL_REQUEST => $e->message,
            GhlFields::PACKAGE => $e->package_name,
            'Page URL' => $e->page_url,
        ];

        // Quiz answers are stored as {step: {value, label}}; the sheet gets the readable label, one column per step.
        foreach (($e->quiz_answers ?? []) as $key => $answer) {
            $row[GhlFields::quizStep((string) $key)] = is_array($answer) ? (string) ($answer['label'] ?? $answer['value'] ?? '') : (string) $answer;
        }

        $row += [
            GhlFields::CONSENT_GIVEN => $e->consent_given ? 'Yes' : 'No',
            GhlFields::CONSENT_TIMESTAMP => $e->consented_at?->format('Y-m-d H:i:s'),
            GhlFields::CONSENT_VERSION => $e->terms_version,
            'Consent Text' => $e->consent_text,
            'IP Address' => $e->ip_address,
            'User Agent' => $e->user_agent,
        ];

        $first = $e->tracking_first ?? [];
        $last = $e->tracking_last ?? $first;
        foreach (array_keys(GhlFields::TRACKING) as $key) {
            $row[GhlFields::tracking($key, 'First')] = $first[$key] ?? null;
            $row[GhlFields::tracking($key, 'Last')] = $last[$key] ?? null;
        }

        return array_map(fn ($v) => $v === null ? '' : (string) $v, $row);
    }
}
