<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** The quiz no longer offers "Both" for England/Wales (seeders never overwrite admin edits, so existing databases need this). */
return new class extends Migration
{
    public function up(): void
    {
        $step = DB::table('quiz_steps')->where('key', 'destination')->value('id');
        if ($step) {
            DB::table('quiz_options')->where('quiz_step_id', $step)->where('value', 'both')->delete();
        }
    }

    public function down(): void
    {
        // intentionally empty: re-add the option in admin > Quiz if it is ever wanted again
    }
};
