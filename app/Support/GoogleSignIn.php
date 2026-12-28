<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Crypt;
use Throwable;

/** Admin "Sign in with Google" settings (Admin > Security). Only existing admin users can sign in this way. */
class GoogleSignIn
{
    public static function clientId(): ?string
    {
        return Setting::get('google_client_id') ?: null;
    }

    public static function secret(): ?string
    {
        try {
            $v = Setting::get('google_client_secret');

            return $v ? Crypt::decryptString($v) : null;
        } catch (Throwable) {
            return null;
        }
    }

    public static function enabled(): bool
    {
        return filled(self::clientId()) && filled(self::secret());
    }
}
