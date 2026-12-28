<?php

namespace App\Services\Ghl;

use App\Models\QuizStep;
use Illuminate\Support\Str;
use Throwable;

/**
 * THE one place GHL custom-field names are defined. Fields are matched in GHL by EXACT NAME,
 * so renaming means changing the name in GHL and here together. Staff may move fields into
 * folders in GHL (the API cannot create folders) but must never rename them.
 */
class GhlFields
{
    public const TEXT = 'TEXT';
    public const LARGE = 'LARGE_TEXT';

    public const TRACKING = [
        'utm_source' => 'UTM Source',
        'utm_medium' => 'UTM Medium',
        'utm_campaign' => 'UTM Campaign',
        'utm_term' => 'UTM Term',
        'utm_content' => 'UTM Content',
        'gclid' => 'GCLID',
        'gbraid' => 'GBRAID',
        'wbraid' => 'WBRAID',
        'msclkid' => 'MSCLKID',
        'fbclid' => 'FBCLID',
        'referrer' => 'Referrer',
        'landing_page' => 'Landing Page URL',
    ];

    public const PREFERRED_TRAVEL_DATE = 'Preferred Travel Date';
    public const SECOND_QUOTE = 'Second Quote Preference';
    public const SPECIAL_REQUEST = 'Special request';
    public const PACKAGE = 'Package';
    public const FORM_NAME = 'Form Name';
    public const QUIZ_ALL = 'Quiz - All Answers';
    public const CONSENT_GIVEN = 'Consent Given';
    public const CONSENT_TIMESTAMP = 'Consent Timestamp';
    public const CONSENT_VERSION = 'Consent Text Version';

    /** Name for a tracking field. $touch is 'First' or 'Last'. */
    public static function tracking(string $param, string $touch): string
    {
        return self::TRACKING[$param].' '.$touch;
    }

    public static function quizStep(string $stepKey): string
    {
        return 'Quiz - '.Str::headline($stepKey);
    }

    /** @return array<string,string> name => GHL dataType, for every field this integration writes */
    public static function all(): array
    {
        $fields = [
            self::PREFERRED_TRAVEL_DATE => self::TEXT,
            self::SECOND_QUOTE => self::TEXT,
            self::SPECIAL_REQUEST => self::LARGE,
            self::PACKAGE => self::TEXT,
            self::FORM_NAME => self::TEXT,
            self::QUIZ_ALL => self::LARGE,
            self::CONSENT_GIVEN => self::TEXT,
            self::CONSENT_TIMESTAMP => self::TEXT,
            self::CONSENT_VERSION => self::TEXT,
        ];

        foreach (array_keys(self::TRACKING) as $param) {
            foreach (['First', 'Last'] as $touch) {
                $fields[self::tracking($param, $touch)] = in_array($param, ['referrer', 'landing_page']) ? self::LARGE : self::TEXT;
            }
        }

        // One field per quiz step (the quiz is editable in admin; re-run ghl:setup after adding steps).
        try {
            foreach (QuizStep::orderBy('sort_order')->pluck('key') as $key) {
                $fields[self::quizStep($key)] = self::TEXT;
            }
        } catch (Throwable) {
            // database not available (e.g. during early setup)
        }

        return $fields;
    }
}
