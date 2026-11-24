<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/** Server-side reCAPTCHA v2 verification. FAILS CLOSED: any error means "not verified". */
class RecaptchaVerifier
{
    public function verify(?string $token, ?string $ip = null): bool
    {
        $secret = recaptcha_secret_key();

        if (! $secret || ! $token) {
            return false;
        }

        try {
            $response = Http::asForm()->timeout(8)->post(config('gotour.recaptcha.verify_url'), [
                'secret' => $secret,
                'response' => $token,
                'remoteip' => $ip,
            ]);

            return $response->successful() && $response->json('success') === true;
        } catch (Throwable $e) {
            Log::warning('reCAPTCHA verification failed to run: '.$e->getMessage());

            return false;
        }
    }
}
