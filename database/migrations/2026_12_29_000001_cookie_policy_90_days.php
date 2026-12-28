<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;

/** The attribution cookies (gt_first, gt_last) now last 90 days, so the cookie policy must say so. */
return new class extends Migration
{
    public function up(): void
    {
        $page = Page::where('key', 'cookies')->first();
        if (! $page || ! is_string($page->body)) {
            return;
        }
        $new = str_replace('attach it to your enquiry</td><td>30 days</td>', 'attach it to your enquiry</td><td>90 days</td>', $page->body);
        if ($new !== $page->body) {
            $page->update(['body' => $new]);
        }
    }

    public function down(): void
    {
    }
};
