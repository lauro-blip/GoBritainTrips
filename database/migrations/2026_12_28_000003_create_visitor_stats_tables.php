<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // One row per visitor per day. `hash` is a one-way HMAC of IP + browser with a key that changes every month: no IP, no cookie.
        Schema::create('visitor_days', function (Blueprint $t) {
            $t->date('day');
            $t->char('hash', 32);
            $t->primary(['day', 'hash']);
            $t->index('hash');
        });

        Schema::create('page_views_daily', function (Blueprint $t) {
            $t->date('day');
            $t->string('path', 190);
            $t->unsignedInteger('views')->default(0);
            $t->primary(['day', 'path']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_views_daily');
        Schema::dropIfExists('visitor_days');
    }
};
