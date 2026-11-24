<?php

namespace App\Support;

/** Small HTML helpers for admin-entered rich text. */
class Html
{
    private const ALLOWED = '<p><br><strong><em><b><i><u><s><ul><ol><li><a><h2><h3><h4><blockquote><div><span><figure><figcaption>';

    /** Trusted-admin rich text, still stripped of scripts, event handlers and javascript: URLs. */
    public static function clean(?string $html): ?string
    {
        if ($html === null || $html === '') {
            return $html;
        }
        $html = strip_tags($html, self::ALLOWED);
        $html = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
        $html = preg_replace('/(href|src)\s*=\s*("|\')\s*javascript:[^"\']*\2/i', '$1="#"', $html);
        // Trix emits <h1>: treat as <h2> so the page keeps one H1.
        $html = preg_replace('/<(\/?)h1\b/i', '<$1h2', $html);

        return $html;
    }
}
