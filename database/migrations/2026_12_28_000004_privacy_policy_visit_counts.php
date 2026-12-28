<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;

/** Adds the anonymous visit-count wording to a Privacy Policy that already has the GDPR starter text (edited pages without the anchors are left alone). */
return new class extends Migration
{
    public function up(): void
    {
        $page = Page::where('key', 'privacy')->first();
        $body = (string) $page?->body;
        if (! $page || str_contains($body, 'Anonymous visit counts')) {
            return;
        }

        $a1 = "(see our <a href=\"/cookie-policy\">Cookie Policy</a>).</li>\n</ul>";
        $a2 = '<li><strong>Analytics and advertising measurement:</strong>';
        if (! str_contains($body, $a1) || ! str_contains($body, $a2)) {
            return;
        }

        $body = str_replace($a1, "(see our <a href=\"/cookie-policy\">Cookie Policy</a>).</li>\n<li><strong>Anonymous visit counts:</strong> page views and unique visitors, counted without cookies. We keep only a one-way hash of your IP address and browser that changes every month, never the IP address itself.</li>\n</ul>", $body);
        $body = str_replace($a2, "<li><strong>Count visits to this website (page views and unique visitors):</strong> our legitimate interests in knowing how the site is used. No cookie is used, and the monthly hash is deleted after 25 months. We do not count visitors who send a Do Not Track or Global Privacy Control signal.</li>\n".$a2, $body);
        $page->update(['body' => $body]);
    }

    public function down(): void
    {
    }
};
