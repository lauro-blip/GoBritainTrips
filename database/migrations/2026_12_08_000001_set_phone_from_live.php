<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

/** The phone shown on the live site, used only while the setting is still blank / a [CONFIRM] placeholder. Change it in admin > Trust & tracking. */
return new class extends Migration
{
    public function up(): void
    {
        $cur = (string) Setting::where('key', 'phone')->value('value');
        if ($cur === '' || str_contains($cur, '[CONFIRM')) {
            Setting::put('phone', '+1 839-244-2395');
            if (! Setting::where('key', 'phone_tel')->value('value')) {
                Setting::put('phone_tel', '+18392442395');
            }
        }
    }

    public function down(): void
    {
    }
};
