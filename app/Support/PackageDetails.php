<?php

namespace App\Support;

use App\Models\Package;

/**
 * Tab content for the package page (day photos, tour highlights, overnights, package includes, map), copied from the
 * live site into database/seeders/data/package_details.json. Only fills columns that are still empty (never overwrites admin edits).
 */
class PackageDetails
{
    public static function fill(): void
    {
        $file = database_path('seeders/data/package_details.json');
        if (! is_file($file)) {
            return;
        }
        foreach (json_decode(file_get_contents($file), true) ?: [] as $slug => $details) {
            $package = Package::where('slug', $slug)->first();
            if (! $package) {
                continue;
            }
            foreach (['tour_highlights', 'overnights', 'includes_html', 'map_image', 'day_images'] as $column) {
                if (blank($package->{$column}) && filled($details[$column] ?? null)) {
                    $package->{$column} = $details[$column];
                }
            }
            $package->save();
        }
    }
}
