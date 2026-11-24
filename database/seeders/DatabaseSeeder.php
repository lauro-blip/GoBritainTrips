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
            QuizSeeder::class,
            PagesSeeder::class,        // pages, FAQs, testimonials, blog starter
            AdminSeeder::class,
        ]);
    }
}
