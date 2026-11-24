<?php

namespace App\Services\Ghl;

use App\Models\Enquiry;

/** Turns an Enquiry into GHL contact data. Pure (no network) so it can be unit tested. */
class GhlPayloadBuilder
{
    /**
     * Custom field values by field NAME. First-touch fields are skipped for any name in $existingFirstTouch
     * (names the contact already has a value for), so a returning contact keeps its original first touch.
     *
     * @param  array<string,string>  $existing  existing custom field values on the GHL contact, by field name
     * @return array<string,string>
     */
    public function fieldValues(Enquiry $e, array $existing = []): array
    {
        $values = [
            GhlFields::PREFERRED_TRAVEL_DATE => $e->travel_date,
            GhlFields::SECOND_QUOTE => $e->second_quote,
            GhlFields::SPECIAL_REQUEST => $e->message,
            GhlFields::PACKAGE => $e->package_name,
            GhlFields::FORM_NAME => $e->form_name,
            GhlFields::CONSENT_GIVEN => 'Yes',
            GhlFields::CONSENT_TIMESTAMP => $e->consented_at?->toIso8601String(),
            GhlFields::CONSENT_VERSION => $e->terms_version,
        ];

        $quiz = $e->quiz_answers ?? [];
        $lines = [];
        foreach ($quiz as $key => $answer) {
            $values[GhlFields::quizStep($key)] = $answer['label'];
            $lines[] = "{$key}: {$answer['label']}";
        }
        $values[GhlFields::QUIZ_ALL] = $lines ? implode("\n", $lines) : null;

        foreach (['First' => $e->tracking_first, 'Last' => $e->tracking_last] as $touch => $data) {
            foreach (array_keys(GhlFields::TRACKING) as $param) {
                $name = GhlFields::tracking($param, $touch);
                if ($touch === 'First' && ! empty($existing[$name])) {
                    continue; // never overwrite an established first touch
                }
                $values[$name] = $data[$param] ?? null;
            }
        }

        return array_filter($values, fn ($v) => $v !== null && $v !== '');
    }

    public function tags(Enquiry $e): array
    {
        $tags = [setting('brand_name', config('app.name')), 'website enquiry', $e->form_name];
        if ($e->package_name) {
            $tags[] = $e->package_name;
        }
        if (! empty($e->tracking_last['utm_source'])) {
            $tags[] = 'source: '.$e->tracking_last['utm_source'];
        }

        return array_values(array_unique($tags));
    }

    public function contact(Enquiry $e): array
    {
        return [
            'firstName' => $e->first_name,
            'lastName' => $e->last_name,
            'email' => $e->email,
            'phone' => $e->phone_e164,
            'source' => setting('brand_name', config('app.name')).' website',
        ];
    }
}
