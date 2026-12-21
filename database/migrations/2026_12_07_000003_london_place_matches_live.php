<?php

use App\Models\HomeItem;
use Illuminate\Database\Migrations\Migration;

/** The London featured place now shows the live site's season and signature experience (only if still the seeded text). */
return new class extends Migration
{
    public function up(): void
    {
        $p = HomeItem::where('group', 'place')->where('title', 'London')->first();
        if (! $p || ! is_array($p->meta)) {
            return;
        }
        $meta = collect($p->meta)->map(function ($r) {
            if (($r['label'] ?? '') === 'Best season' && $r['value'] === 'May – September') {
                $r['value'] = 'April – October';
            }
            if (($r['label'] ?? '') === 'Signature experience' && $r['value'] === 'Windermere Private Cruise') {
                $r['value'] = 'Private Royal London & Thames Cruise';
            }
            return $r;
        })->all();
        $p->update(['meta' => $meta]);
    }

    public function down(): void
    {
    }
};
