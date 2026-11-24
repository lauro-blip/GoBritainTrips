<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizStep extends Model
{
    protected $guarded = [];
    protected $casts = ['is_active' => 'boolean'];

    public function options() { return $this->hasMany(QuizOption::class)->orderBy('sort_order'); }

    public function activeOptions() { return $this->options()->where('is_active', true); }

    /** Active steps with their active options, in order. */
    public static function forQuiz()
    {
        return static::where('is_active', true)->orderBy('sort_order')->with('activeOptions')->get();
    }
}
