<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Inner pages of the live site: cities, countries, signature locations, travellers, travel styles and their hubs. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_pages', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();            // e.g. england/london
            $t->string('section', 20)->index();      // hub | city | location | traveler | style
            $t->string('name');                      // menu / card label
            $t->string('nav_tagline')->nullable();   // mega-menu sub line
            $t->string('eyebrow')->nullable();
            $t->string('title');                     // H1
            $t->text('text')->nullable();            // hero intro
            $t->string('hero_image')->nullable();
            $t->string('hero_alt')->nullable();
            $t->string('tile_image')->nullable();    // card / menu thumbnail
            $t->text('tile_text')->nullable();       // card blurb on hub pages
            $t->json('split')->nullable();           // {eyebrow, heading, text, bullets[], image}
            $t->json('packages_block')->nullable();  // {eyebrow, heading, text}
            $t->json('groups')->nullable();          // hub card groups
            $t->string('seo_title')->nullable();
            $t->text('meta_description')->nullable();
            $t->boolean('noindex')->default(false);
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('content_page_package', function (Blueprint $t) {
            $t->foreignId('content_page_id')->constrained()->cascadeOnDelete();
            $t->foreignId('package_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('sort_order')->default(0);
            $t->primary(['content_page_id', 'package_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_page_package');
        Schema::dropIfExists('content_pages');
    }
};
