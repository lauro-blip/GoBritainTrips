<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SettingsSeeder::class,
            CatalogSeeder::class,      // tour types, destinations, sample packages
            HomeItemsSeeder::class,
            ContentPagesSeeder::class, // inner pages copied from the live site (needs packages)
            QuizSeeder::class,
            PagesSeeder::class,        // pages, FAQs, testimonials, blog starter
            AdminSeeder::class,
        ]);

        \App\Support\PackageDetails::fill(); // package page tabs and day photos
    }
}
