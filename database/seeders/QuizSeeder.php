<?php

namespace Database\Seeders;

use App\Models\QuizStep;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        if (QuizStep::exists()) {
            return; // never overwrite quiz edits made in admin
        }

        $groups = collect(range(1, 12))->map(fn ($n) => [$n === 1 ? '1 person' : "{$n} people", (string) $n, null])->all();
        $groups[] = ['13 or more people', '13+', null];
        $nights = collect(range(3, 21))->map(fn ($n) => ["{$n} nights", (string) $n, null])->all();

        $steps = [
            ['destination', 'Would you like to visit England or Wales?', 'tiles', [
                ['England', 'england', 'england'], ['Wales', 'wales', 'wales'], ['Both', 'both', 'both'],
            ]],
            ['time_of_year', 'What time of year do you want to travel?', 'tiles', [
                ['Spring', 'spring', 'spring'], ['Summer', 'summer', 'summer'],
                ['Autumn', 'autumn', 'autumn'], ['Winter', 'winter', 'winter'],
            ]],
            ['travel_style', 'What is your favourite way to see a new country?', 'tiles', [
                ['By coach with other travellers', 'coach', 'coach'], ['Driving yourself', 'self_drive', 'car'],
                ['With a tour guide driving', 'chauffeur', 'chauffeur'], ["Don't know", 'unsure', 'help'],
            ]],
            ['group_size', 'How many people are in your group?', 'select', $groups],
            ['nights', 'How many nights?', 'select', $nights],
            ['flights_booked', 'Have you booked flights?', 'tiles', [
                ['Yes', 'yes', 'check'], ['No', 'no', 'cross'],
            ]],
            ['budget', 'Have you a budget in mind for your trip?', 'tiles', [
                ['$1K per person', '1000', 'wallet'], ['$2K per person', '2000', 'wallet'],
                ['$3K per person', '3000', 'wallet'], ['$4K+ per person', '4000+', 'wallet'],
            ]],
            ['likelihood', 'How likely are you to come?', 'tiles', [
                ["I'm 100% sure I'm going", '100', 'check'], ["I'm 80% sure", '80', 'check'],
                ['50/50', '50', 'help'], ['Unsure, just researching', 'researching', 'search'],
            ]],
        ];

        foreach ($steps as $i => [$key, $q, $type, $opts]) {
            $step = QuizStep::create(['key' => $key, 'question' => $q, 'type' => $type, 'sort_order' => $i]);
            foreach ($opts as $j => [$label, $value, $icon]) {
                $step->options()->create(['label' => $label, 'value' => $value, 'icon' => $icon, 'sort_order' => $j]);
            }
        }
    }
}
