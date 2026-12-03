<?php

use App\Support\PackageDetails;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $t) {
            $t->json('tour_highlights')->nullable();
            $t->longText('overnights')->nullable();
            $t->longText('includes_html')->nullable();
            $t->string('map_image')->nullable();
            $t->json('day_images')->nullable();
        });
        PackageDetails::fill(); // existing databases: fill the new tabs for the seeded packages
    }

    public function down(): void
    {
        Schema::table('packages', fn (Blueprint $t) => $t->dropColumn(['tour_highlights', 'overnights', 'includes_html', 'map_image', 'day_images']));
    }
};
