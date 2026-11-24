<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Repeating blocks on the home page. group: place | experience | gallery | stat | partner */
class HomeItem extends Model
{
    public const GROUPS = [
        'place' => 'Featured places',
        'experience' => 'Experiences',
        'gallery' => 'Gallery ("Beyond the postcard")',
        'stat' => 'Story stats',
        'partner' => 'Partner logos',
    ];

    protected $guarded = [];
    protected $casts = ['meta' => 'array', 'is_active' => 'boolean'];

    public static function forGroup(string $group)
    {
        return static::where('group', $group)->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
    }

    /** Value of a labelled meta pair, e.g. $item->meta('Season') */
    public function metaValue(string $label): ?string
    {
        foreach (($this->meta ?? []) as $pair) {
            if (strcasecmp($pair['label'] ?? '', $label) === 0) {
                return $pair['value'] ?? null;
            }
        }

        return null;
    }
}
