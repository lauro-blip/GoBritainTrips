<?php

namespace App\Support;

use App\Models\ContentPage;
use App\Models\Setting;
use Illuminate\Support\Str;

/**
 * Admin > Menus: the header menu (rename, reorder, hide, add links), the top bar button, the footer columns, the footer
 * bottom links and the copyright line. Saved as JSON in the settings "menu_header" and "menu_footer"; anything missing falls
 * back to the defaults below, so an empty setting shows the site exactly as it was. Built-in header items keep their mega menu
 * (their content comes from Admin > Inner pages); custom items are plain links. "{brand}" and "{year}" in texts are replaced when shown.
 */
class Menus
{
    public const HEADER_ITEMS = [
        'home' => 'Home', 'destinations' => 'Destinations', 'vacations' => 'Vacations & Experiences',
        'styles' => 'Travel Styles', 'about' => 'About Us', 'contact' => 'Contact Us',
    ];

    /** Built-in items that open a mega menu. */
    public const MEGA = ['destinations', 'vacations', 'styles', 'about'];

    public const FOOTER_COLUMNS = [
        'brand' => 'Logo and text', 'explore' => 'Explore (site links)', 'destinations' => 'Destinations and tour types', 'contact' => 'Get in touch',
    ];

    public static function defaultHeader(): array
    {
        return [
            'items' => collect(self::HEADER_ITEMS)->map(fn ($label, $key) => ['key' => $key, 'label' => $label, 'url' => '', 'hidden' => false])->values()->all(),
            'cta_label' => 'Start Your Adventure',
            'cta_url' => '',
        ];
    }

    public static function defaultFooter(): array
    {
        return [
            'columns' => [
                ['key' => 'brand', 'title' => '', 'hidden' => false, 'links' => []],
                ['key' => 'explore', 'title' => 'Explore', 'hidden' => false, 'links' => []],
                ['key' => 'destinations', 'title' => 'Destinations', 'hidden' => false, 'links' => []],
                ['key' => 'contact', 'title' => 'Get In Touch', 'hidden' => false, 'links' => []],
            ],
            'bottom_links' => [['label' => 'Terms & conditions', 'url' => '/terms-and-conditions'], ['label' => 'Privacy policy', 'url' => '/privacy-policy'], ['label' => 'Cookie policy', 'url' => '/cookie-policy']],
            'copyright' => '© {year} {brand}. All rights reserved',
        ];
    }

    public static function header(): array
    {
        return self::cleanHeader(self::read('menu_header') ?? []);
    }

    public static function footer(): array
    {
        return self::cleanFooter(self::read('menu_footer') ?? []);
    }

    private static function read(string $key): ?array
    {
        $v = Setting::get($key);
        $d = is_string($v) ? json_decode($v, true) : null;

        return is_array($d) ? $d : null;
    }

    private static function text(mixed $v, int $max = 120): string
    {
        return Str::limit(trim(strip_tags((string) $v)), $max, '');
    }

    /** Only site paths, #anchors, http(s), mailto and tel links survive. */
    public static function cleanLink(string $v): string
    {
        $v = trim($v);
        if ($v === '' || preg_match('#^(/(?!/)|\#|https?://|mailto:|tel:)#i', $v)) {
            return Str::limit($v, 300, '');
        }

        return '';
    }

    /** Header: every built-in item exactly once (missing ones added, hidden), custom links kept, at most 12 items. */
    public static function cleanHeader(array $in): array
    {
        $def = self::defaultHeader();
        $items = [];
        $seen = [];
        foreach (array_slice((array) ($in['items'] ?? $def['items']), 0, 12) as $it) {
            $key = (string) ($it['key'] ?? '');
            if (isset(self::HEADER_ITEMS[$key])) {
                if (isset($seen[$key])) {
                    continue;
                }
                $seen[$key] = true;
                $items[] = ['key' => $key, 'label' => self::text($it['label'] ?? '', 40) ?: self::HEADER_ITEMS[$key], 'url' => '', 'hidden' => (bool) ($it['hidden'] ?? false)];
            } elseif ($key === 'link') {
                $url = self::cleanLink((string) ($it['url'] ?? ''));
                $label = self::text($it['label'] ?? '', 40);
                if ($url !== '' && $label !== '') {
                    $items[] = ['key' => 'link', 'label' => $label, 'url' => $url, 'hidden' => (bool) ($it['hidden'] ?? false)];
                }
            }
        }
        foreach (self::HEADER_ITEMS as $key => $label) {
            if (! isset($seen[$key])) {
                $items[] = ['key' => $key, 'label' => $label, 'url' => '', 'hidden' => true];
            }
        }

        return [
            'items' => $items,
            'cta_label' => self::text($in['cta_label'] ?? $def['cta_label'], 40) ?: $def['cta_label'],
            'cta_url' => self::cleanLink((string) ($in['cta_url'] ?? '')),
        ];
    }

    public static function cleanFooter(array $in): array
    {
        $def = self::defaultFooter();
        $links = fn ($list, $max) => collect(array_slice((array) $list, 0, $max))
            ->map(fn ($l) => ['label' => self::text($l['label'] ?? '', 60), 'url' => self::cleanLink((string) ($l['url'] ?? ''))])
            ->filter(fn ($l) => $l['label'] !== '' && $l['url'] !== '')->values()->all();

        $cols = [];
        $seen = [];
        foreach (array_slice((array) ($in['columns'] ?? $def['columns']), 0, 8) as $c) {
            $key = (string) ($c['key'] ?? '');
            if (isset(self::FOOTER_COLUMNS[$key])) {
                if (isset($seen[$key])) {
                    continue;
                }
                $seen[$key] = true;
                $cols[] = ['key' => $key, 'title' => self::text($c['title'] ?? '', 40), 'hidden' => (bool) ($c['hidden'] ?? false), 'links' => []];
            } elseif ($key === 'links') {
                $cols[] = ['key' => 'links', 'title' => self::text($c['title'] ?? '', 40), 'hidden' => (bool) ($c['hidden'] ?? false), 'links' => $links($c['links'] ?? [], 10)];
            }
        }
        foreach (self::FOOTER_COLUMNS as $key => $label) {
            if (! isset($seen[$key])) {
                $cols[] = ['key' => $key, 'title' => collect($def['columns'])->firstWhere('key', $key)['title'], 'hidden' => true, 'links' => []];
            }
        }

        return [
            'columns' => $cols,
            'bottom_links' => $links($in['bottom_links'] ?? $def['bottom_links'], 12),
            'copyright' => self::text(array_key_exists('copyright', $in) ? $in['copyright'] : $def['copyright'], 160),
        ];
    }

    /** "{brand}" / "{year}" placeholders. */
    public static function fill(string $text, string $brand): string
    {
        return strtr($text, ['{brand}' => $brand, '{year}' => date('Y')]);
    }

    /** Full URL for a saved link (site paths become absolute, like route() output). */
    public static function href(string $url): string
    {
        return str_starts_with($url, '/') ? url($url) : $url;
    }

    /**
     * Links the admin can pick from (site pages + inner pages).
     *
     * @return array<int, array{label:string, url:string}>
     */
    public static function linkChoices(): array
    {
        $fixed = [
            ['Home', '/'], ['Destinations', '/destinations'], ['All packages', '/packages'], ['Travel guides', '/blog'], ['Testimonials', '/testimonials'],
            ['FAQs', '/faqs'], ['About us', '/about'], ['Contact us', '/contact'], ['Terms & Conditions', '/terms-and-conditions'], ['Privacy Policy', '/privacy-policy'], ['Cookie Policy', '/cookie-policy'],
        ];
        $pages = ContentPage::active()->orderBy('section')->orderBy('name')->get(['name', 'slug'])->map(fn ($p) => [$p->name, '/'.$p->slug])->all();

        return array_map(fn ($l) => ['label' => $l[0], 'url' => $l[1]], array_merge($fixed, $pages));
    }
}
