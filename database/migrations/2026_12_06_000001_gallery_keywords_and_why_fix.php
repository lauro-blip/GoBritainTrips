<?php

use App\Models\HomeItem;
use App\Models\Page;
use Illuminate\Database\Migrations\Migration;

/** Gallery tiles get keywords (they pick the packages shown on hover); the duplicated 4th "Why choose us" card gets its own title. */
return new class extends Migration
{
    public function up(): void
    {
        $kw = [
            'Castles And Highlands' => 'castle, snowdon',
            'Charming Country Villages' => 'cotswold, village, rye, hay-on-wye',
            'Royal Sights And City Life' => 'royal, london',
            'Lakes And Mountain Views' => 'lake, snowdonia, brecon',
            'Coastal Towns And Cliffs' => 'coast, cliffs, cornwall, st ives, tenby',
            'Medieval Streets And Heritage' => 'medieval, canterbury, york, chester, salisbury',
        ];
        foreach ($kw as $title => $words) {
            HomeItem::where('group', 'gallery')->where('title', $title)->whereNull('value')->update(['value' => $words]);
        }

        if ($home = Page::where('key', 'home')->first()) {
            $c = $home->content ?? [];
            $old = "headset|24h|Quote Turnaround";
            if (isset($c['why_items']) && substr_count($c['why_items'], 'Local UK expertise') === 2 && str_contains($c['why_items'], $old)) {
                $lines = explode("\n", $c['why_items']);
                $last = count($lines) - 1;
                if (str_ends_with($lines[$last], $old)) {
                    $lines[$last] = 'A planner who replies fast|Tell us what you have in mind and a UK trip planner comes back with a tailored quote.|'.$old;
                    $c['why_items'] = implode("\n", $lines);
                    $home->update(['content' => $c]);
                }
            }
        }
    }

    public function down(): void
    {
    }
};
