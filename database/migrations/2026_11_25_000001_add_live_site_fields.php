<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $t) {
            $t->decimal('price_was', 10, 2)->nullable()->after('price_from');   // struck-through "FROM" price
            $t->unsignedInteger('people_going')->nullable()->after('currency');
            $t->string('route', 500)->nullable()->after('summary');             // "London > Stonehenge > ..."
            $t->unsignedSmallInteger('days_override')->nullable()->after('nights');
        });

        Schema::table('destinations', function (Blueprint $t) {
            $t->string('tagline', 80)->nullable()->after('name');               // "Coast & Castles"
            $t->string('best_season', 60)->nullable()->after('tagline');
            $t->string('highlights_line', 160)->nullable()->after('best_season'); // "Conwy Castle • Pembrokeshire Coast"
        });

        // Repeating blocks on the home page, grouped: place, experience, gallery, stat, partner
        Schema::create('home_items', function (Blueprint $t) {
            $t->id();
            $t->string('group', 30)->index();
            $t->string('title');
            $t->string('subtitle', 500)->nullable();
            $t->string('value', 60)->nullable();       // stat number, grid reference...
            $t->string('icon', 40)->nullable();
            $t->json('meta')->nullable();               // [{label, value}] pairs
            $t->string('image')->nullable();
            $t->string('image_alt')->nullable();
            $t->string('extra_image')->nullable();      // places: the highlighted map picture
            $t->string('url')->nullable();
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_items');
        Schema::table('destinations', fn (Blueprint $t) => $t->dropColumn(['tagline', 'best_season', 'highlights_line']));
        Schema::table('packages', fn (Blueprint $t) => $t->dropColumn(['price_was', 'people_going', 'route', 'days_override']));
    }
};
