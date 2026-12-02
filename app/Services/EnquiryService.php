<?php

namespace App\Services;

use App\Jobs\SyncEnquiryToGhl;
use App\Jobs\SyncEnquiryToSheet;
use App\Mail\NewEnquiryNotification;
use App\Models\Enquiry;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/** The single place enquiries are created, whichever form they came from. */
class EnquiryService
{
    public function create(Request $request, array $data): Enquiry
    {
        $package = ! empty($data['package_id']) ? Package::find($data['package_id']) : null;
        $quiz = $this->quizAnswers($data);

        $enquiry = Enquiry::create([
            'form_name' => $data['form_name'],
            'package_id' => $package?->id,
            'package_name' => $package?->title,
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => strtolower($data['email']),
            'phone_country_code' => $data['country_code'],
            'phone_national' => $data['phone'],
            'phone_e164' => self::e164($data['country_code'], $data['phone']),
            'travel_date' => $data['travel_date'] ?? null,
            'second_quote' => $data['second_quote'] ?? null,
            'message' => $data['message'] ?? null,
            'time_of_year' => $data['time_of_year'] ?? ($quiz['time_of_year']['value'] ?? null),
            'group_size' => $data['group_size'] ?? ($quiz['group_size']['value'] ?? null),
            'nights' => $data['nights'] ?? ($quiz['nights']['value'] ?? null),
            'quiz_answers' => $quiz ?: null,

            // chargeback / compliance evidence
            'consent_given' => true,
            'consent_text' => consent_text(false),   // exact wording shown, company name filled in
            'terms_version' => config('gotour.terms_version'),
            'consented_at' => now(),
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 1000),
            'page_url' => mb_substr((string) ($request->headers->get('referer') ?: $request->fullUrl()), 0, 1000),

            'tracking_first' => $this->cookieJson($request, 'gt_first'),
            'tracking_last' => $this->cookieJson($request, 'gt_last') ?: $this->cookieJson($request, 'gt_first'),

            'status' => 'new',
            'ghl_status' => SyncEnquiryToGhl::isEnabled() ? 'pending' : 'disabled',
            'sheet_status' => SyncEnquiryToSheet::enabled() ? 'pending' : 'disabled',
        ]);

        $this->notifyStaff($enquiry);

        if (SyncEnquiryToGhl::isEnabled()) {
            SyncEnquiryToGhl::dispatch($enquiry->id)->afterResponse();
        }
        if (SyncEnquiryToSheet::enabled()) {
            SyncEnquiryToSheet::dispatch($enquiry->id)->afterResponse();
        }

        return $enquiry;
    }

    /** E.164: country code + national digits, with the trunk "0" dropped. */
    public static function e164(string $countryCode, string $phone): string
    {
        $digits = preg_replace('/\D/', '', $phone);
        $digits = ltrim($digits, '0');

        return '+'.preg_replace('/\D/', '', $countryCode).$digits;
    }

    /** Quiz answers as [stepKey => ['value' => ..., 'label' => ...]] */
    private function quizAnswers(array $data): array
    {
        $out = [];
        foreach (($data['quiz'] ?? []) as $key => $value) {
            if ($value === null || $value === '') {
                continue;
            }
            $out[$key] = ['value' => $value, 'label' => $data['quiz_labels'][$key] ?? $value];
        }

        return $out;
    }

    private function cookieJson(Request $request, string $name): ?array
    {
        $raw = $request->cookie($name);
        $decoded = is_string($raw) ? json_decode($raw, true) : null;

        return is_array($decoded) ? $decoded : null;
    }

    /** Email staff. Queued; a mail failure never loses or blocks the enquiry. */
    private function notifyStaff(Enquiry $enquiry): void
    {
        $to = array_filter(array_map('trim', explode(',', (string) setting('notification_emails', ''))));
        if (! $to) {
            return;
        }
        try {
            Mail::to($to)->queue(new NewEnquiryNotification($enquiry));
        } catch (Throwable $e) {
            Log::error('Enquiry notification failed: '.$e->getMessage(), ['enquiry' => $enquiry->id]);
        }
    }
}
