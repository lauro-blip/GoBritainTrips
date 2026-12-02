<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Admin > Design: the public site's colours, fonts and button shape.
 * Saved as settings "design_*". The site's Tailwind utilities read the CSS variables defined in the `@theme` block of
 * resources/css/app.css, so css() returns a `:root { ... }` override for ONLY the values that differ from the brand
 * defaults: an untouched design adds nothing to the page. Fonts are limited to the self-hosted ones and system fonts
 * (no extra downloads, keeps Lighthouse scores). The admin screens never load these overrides.
 */
class Design
{
    public const DEFAULTS = [
        'brand' => '#1b2c44', 'brand_dark' => '#142338', 'brand_soft' => '#243251',
        'cta' => '#c8102e', 'highlight' => '#f19738', 'accent' => '#c9a75c', 'accent_ink' => '#7a6530', 'success' => '#215339',
        'ink' => '#3c4045', 'surface' => '#faf7f0', 'surface_alt' => '#f1eadd', 'cream' => '#f5f1e8',
        'font_heading' => 'playfair', 'font_body' => 'inter', 'buttons' => 'square',
    ];

    /** key => [label, help, css variable(s)] */
    public const COLORS = [
        'brand' => ['Primary (headings, footer)', 'Deep navy: headings, the footer and navy sections.', ['--color-brand']],
        'brand_dark' => ['Dark overlays and header', 'Photo overlays, the header and the top bar.', ['--color-brand-dark']],
        'brand_soft' => ['Navy cards', 'The "Why choose us" cards and similar.', ['--color-brand-soft']],
        'cta' => ['Buttons (call to action)', 'Quote buttons. Button text is white, so keep this dark enough.', ['--color-cta']],
        'highlight' => ['Hero accent', 'The italic phrase in the hero, stars and the quiz border.', ['--color-highlight']],
        'accent' => ['Gold details', 'Rules, numbers and dots on dark backgrounds.', ['--color-accent']],
        'accent_ink' => ['Gold for small text', 'A darker gold that stays readable on the light background.', ['--color-accent-ink']],
        'success' => ['Green (links, section labels)', '', ['--color-success']],
        'ink' => ['Body text', '', ['--color-ink']],
        'surface' => ['Page cream', 'Light section background.', ['--color-surface']],
        'surface_alt' => ['Sand (package cards)', '', ['--color-surface-alt']],
        'cream' => ['Soft cream bands', '', ['--color-cream']],
    ];

    public const FONTS_HEADING = [
        'playfair' => ['Playfair Display (brand)', "'Playfair Display Variable', Georgia, 'Times New Roman', serif"],
        'georgia' => ['Georgia (classic serif)', "Georgia, 'Times New Roman', serif"],
        'inter' => ['Inter (modern sans)', "'Inter Variable', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', sans-serif"],
    ];

    public const FONTS_BODY = [
        'inter' => ['Inter (brand)', "'Inter Variable', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', sans-serif"],
        'system' => ['System font (fastest)', "system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif"],
        'georgia' => ['Georgia (serif)', "Georgia, 'Times New Roman', serif"],
    ];

    public const BUTTONS = ['square' => 'Square (brand)', 'soft' => 'Softly rounded', 'pill' => 'Pill'];

    /** Ready-made palettes (each keeps readable contrast for text and buttons; checked by a test). */
    public const PRESETS = [
        'brand' => ['label' => 'Go Britain Trips brand', 'brand' => '#1b2c44', 'brand_dark' => '#142338', 'brand_soft' => '#243251', 'cta' => '#c8102e', 'highlight' => '#f19738', 'accent' => '#c9a75c', 'accent_ink' => '#7a6530', 'success' => '#215339', 'ink' => '#3c4045', 'surface' => '#faf7f0', 'surface_alt' => '#f1eadd', 'cream' => '#f5f1e8'],
        'highland' => ['label' => 'Highland green', 'brand' => '#1f3d33', 'brand_dark' => '#14281f', 'brand_soft' => '#2a4d40', 'cta' => '#b3261e', 'highlight' => '#e8a33d', 'accent' => '#c8a25a', 'accent_ink' => '#6e5219', 'success' => '#1f5c3a', 'ink' => '#2f2a24', 'surface' => '#f8f6f1', 'surface_alt' => '#ece8df', 'cream' => '#f1eee6'],
        'burgundy' => ['label' => 'Castle burgundy', 'brand' => '#5a1f2b', 'brand_dark' => '#3d141d', 'brand_soft' => '#6d2a38', 'cta' => '#a8202f', 'highlight' => '#e0a458', 'accent' => '#d4a548', 'accent_ink' => '#7a5512', 'success' => '#2d5a3d', 'ink' => '#33251f', 'surface' => '#faf7f3', 'surface_alt' => '#f0e8e1', 'cream' => '#f4eee8'],
        'coastal' => ['label' => 'Coastal blue', 'brand' => '#1d4e6e', 'brand_dark' => '#123349', 'brand_soft' => '#285e82', 'cta' => '#c2410c', 'highlight' => '#f2b84b', 'accent' => '#c9a75c', 'accent_ink' => '#7c5a0c', 'success' => '#1f6b4f', 'ink' => '#2b3138', 'surface' => '#f7f9fa', 'surface_alt' => '#e9eff2', 'cream' => '#eef3f5'],
        'midnight' => ['label' => 'Midnight & champagne', 'brand' => '#1b2235', 'brand_dark' => '#0f1422', 'brand_soft' => '#262f47', 'cta' => '#b3261e', 'highlight' => '#e3c07a', 'accent' => '#d8c08a', 'accent_ink' => '#6b5a2e', 'success' => '#2a5a45', 'ink' => '#2a2a30', 'surface' => '#faf9f6', 'surface_alt' => '#efede7', 'cream' => '#f4f2ec'],
    ];

    /** The saved design (defaults for anything not saved). An admin's unsaved preview wins when present. */
    public static function current(): array
    {
        if (auth('admin')->check() && is_array($p = session('design_preview'))) {
            return self::clean($p);
        }
        $saved = [];
        foreach (array_keys(self::DEFAULTS) as $k) {
            $v = Setting::get('design_'.$k);
            if ($v !== null && $v !== '') {
                $saved[$k] = $v;
            }
        }

        return self::clean($saved);
    }

    public static function isPreview(): bool
    {
        return auth('admin')->check() && is_array(session('design_preview'));
    }

    /** Only valid values survive; anything else falls back to the default. */
    public static function clean(array $in): array
    {
        $out = self::DEFAULTS;
        foreach (array_keys(self::COLORS) as $k) {
            $v = strtolower(trim((string) ($in[$k] ?? '')));
            if (preg_match('/^#[0-9a-f]{6}$/', $v)) {
                $out[$k] = $v;
            }
        }
        foreach (['font_heading' => self::FONTS_HEADING, 'font_body' => self::FONTS_BODY, 'buttons' => self::BUTTONS] as $k => $opts) {
            if (isset($in[$k]) && array_key_exists((string) $in[$k], $opts)) {
                $out[$k] = (string) $in[$k];
            }
        }

        return $out;
    }

    public static function isDefault(array $d): bool
    {
        return $d === self::DEFAULTS;
    }

    /** CSS overriding the theme variables and the button radius. Empty when the design is the brand default. */
    public static function css(?array $d = null): string
    {
        $d ??= self::current();
        $def = self::DEFAULTS;
        $vars = [];
        foreach (self::COLORS as $k => [, , $names]) {
            if ($d[$k] !== $def[$k]) {
                foreach ($names as $n) {
                    $vars[] = "{$n}: {$d[$k]}";
                }
                if ($k === 'cta') {
                    $vars[] = '--color-cta-dark: color-mix(in srgb, '.$d['cta'].' 82%, black)';
                }
            }
        }
        if ($d['font_heading'] !== $def['font_heading']) {
            $vars[] = '--font-serif: '.self::FONTS_HEADING[$d['font_heading']][1];
        }
        if ($d['font_body'] !== $def['font_body']) {
            $body = self::FONTS_BODY[$d['font_body']][1];
            $vars[] = '--font-sans: '.$body;
            $vars[] = '--font-display: '.$body;
        }
        $css = $vars ? ':root { '.implode('; ', $vars).'; }' : '';
        if ($d['buttons'] !== 'square') {
            $css .= ' .btn { border-radius: '.($d['buttons'] === 'pill' ? '999px' : '6px').'; }';
        }

        return trim($css);
    }

    /** WCAG contrast ratio of two #rrggbb colours. */
    public static function contrast(string $a, string $b): float
    {
        $lum = function (string $hex) {
            $c = array_map(fn ($x) => hexdec($x) / 255, str_split(ltrim($hex, '#'), 2));
            $c = array_map(fn ($v) => $v <= 0.03928 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4, $c);

            return 0.2126 * $c[0] + 0.7152 * $c[1] + 0.0722 * $c[2];
        };
        [$l1, $l2] = [$lum($a), $lum($b)];

        return round((max($l1, $l2) + 0.05) / (min($l1, $l2) + 0.05), 2);
    }
}
