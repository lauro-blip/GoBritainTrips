<?php

namespace App\Http\Requests;

use App\Services\RecaptchaVerifier;
use App\Support\PhoneNumber;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Validation for EVERY enquiry form (hero quiz, modal, package quote/question, contact). */
class EnquiryRequest extends FormRequest
{
    public const FORMS = ['hero_quiz', 'header_modal', 'package_quote', 'package_question', 'contact_page', 'tour_type_quote', 'cta_form'];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $clean = fn ($v) => is_string($v) ? trim(strip_tags($v)) : $v;
        $input = collect($this->all())->map(fn ($v) => is_array($v) ? array_map($clean, $v) : $clean($v))->all();
        $this->replace($input);
    }

    public function rules(): array
    {
        $codes = collect(config('gotour.dial_codes'))->pluck(0)->all();

        return [
            'form_name' => ['required', Rule::in(self::FORMS)],
            'package_id' => ['nullable', 'integer', 'exists:packages,id'],
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'country_code' => ['required', Rule::in($codes)],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9 ()\-.]+$/', function ($attr, $value, $fail) {
                $result = PhoneNumber::parse((string) $this->input('country_code'), $value);
                if (! $result['ok']) {
                    $fail($result['error']);
                }
            }],
            'travel_date' => ['nullable', 'string', 'max:60'],
            'second_quote' => ['nullable', Rule::in(array_keys(config('gotour.second_quote_options')))],
            'message' => ['nullable', 'string', 'max:3000'],
            'time_of_year' => ['nullable', 'string', 'max:40'],
            'group_size' => ['nullable', 'string', 'max:40'],
            'nights' => ['nullable', 'string', 'max:40'],
            'quiz' => ['nullable', 'array', 'max:30'],
            'quiz.*' => ['nullable', 'string', 'max:150'],
            'quiz_labels' => ['nullable', 'array', 'max:30'],
            'quiz_labels.*' => ['nullable', 'string', 'max:200'],
            'consent' => ['accepted'],
            'g-recaptcha-response' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => 'Please enter your first name.',
            'last_name.required' => 'Please enter your last name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'phone.required' => 'Please enter your phone number.',
            'phone.regex' => 'Please enter a valid phone number (digits only).',
            'country_code.in' => 'Please choose a country for your phone number.',
            'consent.accepted' => 'You must tick the consent box to send your enquiry.',
            'g-recaptcha-response.required' => 'Please tick "I\'m not a robot".',
        ];
    }

    /** Verify reCAPTCHA only once everything else passed (so a good token is not wasted). */
    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }
            if (! app(RecaptchaVerifier::class)->verify($this->input('g-recaptcha-response'), $this->ip())) {
                $validator->errors()->add('g-recaptcha-response', 'We could not verify you are human. Please tick the box and try again.');
            }
        }];
    }
}
