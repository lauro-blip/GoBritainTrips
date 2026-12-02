<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\ImageStore;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    private const TEXT = [
        'brand_name', 'company_name', 'tagline', 'address', 'opening_hours',
        'notification_emails', 'social_facebook', 'social_instagram', 'social_youtube',
        'footer_text', 'rating_score', 'modal_heading', 'default_meta_title', 'default_meta_description',
    ];
    private const IMAGES = ['logo', 'favicon', 'default_og_image'];

    public function edit()
    {
        return view('admin.settings', [
            'ghl' => filled(config('gotour.ghl.token')) && filled(config('gotour.ghl.location_id')),
            'envCaptcha' => filled(config('gotour.recaptcha.site_key')),
        ]);
    }

    public function update(Request $request, ImageStore $store)
    {
        $request->validate([
            'brand_name' => ['required', 'max:100'], 'company_name' => ['required', 'max:150'],
            'notification_emails' => ['nullable', 'max:500', function ($a, $v, $fail) {
                foreach (array_filter(array_map('trim', explode(',', (string) $v))) as $e) {
                    if (! filter_var($e, FILTER_VALIDATE_EMAIL)) {
                        $fail("\"{$e}\" is not a valid email address.");
                    }
                }
            }],
            'social_facebook' => ['nullable', 'url'], 'social_instagram' => ['nullable', 'url'], 'social_youtube' => ['nullable', 'url'],
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'favicon' => ['nullable', 'file', 'mimes:png,webp,jpg,jpeg', 'max:2048'],
            'default_og_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ], [
        ]);

        foreach (self::TEXT as $key) {
            Setting::put($key, strip_tags((string) $request->input($key)));
        }
        // Keys are kept if left blank (so the secret is never echoed back into the form).
        foreach (['recaptcha_site_key', 'recaptcha_secret_key'] as $key) {
            if ($request->filled($key)) {
                Setting::put($key, trim($request->input($key)));
            }
        }
        foreach (self::IMAGES as $key) {
            if ($request->hasFile($key)) {
                Setting::put($key, $store->save($request->file($key), null)['path']);
            }
        }

        return back()->with('status', 'Settings saved.');
    }
}
