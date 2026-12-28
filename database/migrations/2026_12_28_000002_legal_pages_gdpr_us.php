<?php

use App\Models\Page;
use App\Support\LegalPages;
use Illuminate\Database\Migrations\Migration;

/**
 * Upgrades the original placeholder Terms and Privacy text (still carrying the old "STARTER TEMPLATE" notice) to the
 * GDPR / US-state / SMS starter text, and adds the Cookie Policy page. Pages an admin has edited are left alone.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['terms' => 'terms', 'privacy' => 'privacy'] as $key => $method) {
            $page = Page::where('key', $key)->first();
            if ($page && str_contains((string) $page->body, 'STARTER TEMPLATE')) {
                $page->update(['body' => LegalPages::$method()]);
            }
        }

        if (! Page::where('key', 'cookies')->exists()) {
            Page::create([
                'key' => 'cookies', 'title' => 'Cookie Policy',
                'content' => ['hero_title' => 'Your Cookie Choices', 'hero_text' => 'See which cookies Go Britain Trips uses, why, and how to change your choice at any time.'],
                'seo_title' => 'Cookie Policy | Go Britain Trips',
                'meta_description' => 'The cookies Go Britain Trips uses, why we use them and how to change your cookie choices.',
                'body' => LegalPages::cookies(),
            ]);
        }
    }

    public function down(): void
    {
    }
};
