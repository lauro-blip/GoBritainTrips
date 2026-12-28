<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    /** Read a site setting (admin > Site settings). */
    function setting(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('company_name')) {
    /** Legal company name used in the consent text and legal pages. */
    function company_name(): string
    {
        return (string) setting('company_name', config('app.name'));
    }
}

if (! function_exists('consent_text')) {
    /**
     * The exact consent wording, with the legal company name inserted.
     * $html = true renders the Terms/Privacy links (new tab); false gives the plain text stored as evidence.
     */
    function consent_text(bool $html = true): string
    {
        $text = str_replace('[Company Name]', $html ? e(company_name()) : company_name(), config('gotour.consent_text'));

        if (! $html) {
            return str_replace(['{terms}', '{privacy}'], ['Terms and Conditions', 'Privacy Policy'], $text);
        }

        return str_replace(
            ['{terms}', '{privacy}'],
            [
                '<a href="'.e(route('terms')).'" target="_blank" rel="noopener" class="link">Terms &amp; Conditions</a>',
                '<a href="'.e(route('privacy')).'" target="_blank" rel="noopener" class="link">Privacy Policy</a>',
            ],
            $text
        );
    }
}

if (! function_exists('recaptcha_site_key')) {
    function recaptcha_site_key(): ?string
    {
        return setting('recaptcha_site_key') ?: config('gotour.recaptcha.site_key');
    }
}

if (! function_exists('recaptcha_secret_key')) {
    function recaptcha_secret_key(): ?string
    {
        return setting('recaptcha_secret_key') ?: config('gotour.recaptcha.secret_key');
    }
}

if (! function_exists('asset_img')) {
    /** URL for an image path stored in the DB: "img/x.webp" (public/) or "uploads/x.webp" (storage disk). */
    function asset_img(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        if (str_starts_with($path, 'http')) {
            return $path;
        }

        return str_starts_with($path, 'uploads/') ? asset('storage/'.$path) : asset($path);
    }
}

if (! function_exists('picture_info')) {
    /**
     * Responsive WebP info for an image path, by naming convention: name.webp (largest) + name-{400,600,800,1000}.webp.
     * Returns ['w','h','srcset'] or null when the file is missing.
     * Only RELATIVE paths and sizes are cached (until the file changes); URLs are built per request so a host or
     * scheme change can never leave stale absolute URLs in the cache.
     */
    function picture_info(string $src): ?array
    {
        $raw = \Illuminate\Support\Facades\Cache::rememberForever('picture.v2.'.md5($src).filemtime_safe($src), function () use ($src) {
            $isUpload = str_starts_with($src, 'uploads/');
            $abs = $isUpload ? storage_path('app/public/'.$src) : public_path($src);
            if (! is_file($abs)) {
                return null;
            }
            [$w, $h] = getimagesize($abs);
            $base = preg_replace('/\.webp$/', '', $src);
            $set = [];
            foreach (\App\Services\ImageProcessor::VARIANTS as $width) {
                $f = $isUpload ? storage_path('app/public/'.$base.'-'.$width.'.webp') : public_path($base.'-'.$width.'.webp');
                if (is_file($f)) {
                    $set[] = [$base.'-'.$width.'.webp', $width];
                }
            }
            $set[] = [$src, $w];

            return ['w' => $w, 'h' => $h, 'set' => $set];
        });

        if (! $raw) {
            return null;
        }

        return [
            'w' => $raw['w'], 'h' => $raw['h'],
            'srcset' => implode(', ', array_map(fn ($v) => asset_img($v[0]).' '.$v[1].'w', $raw['set'])),
        ];
    }
}

if (! function_exists('filemtime_safe')) {
    /** mtime of an image path (cache-busting key for <x-picture>), 0 if missing. */
    function filemtime_safe(string $path): int
    {
        $abs = str_starts_with($path, 'uploads/') ? storage_path('app/public/'.$path) : public_path($path);

        return is_file($abs) ? (int) filemtime($abs) : 0;
    }
}

if (! function_exists('fill_company')) {
    /** Replace the {company}, {email} and {address} tokens in editable legal text. */
    function fill_company(?string $html): string
    {
        return str_replace(['{company}', '{email}', '{address}'], [e(company_name()), e((string) setting('email')), e((string) setting('address'))], (string) $html);
    }
}
