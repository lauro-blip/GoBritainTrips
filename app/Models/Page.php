<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $guarded = [];
    protected $casts = ['content' => 'array', 'noindex' => 'boolean'];

    public static function byKey(string $key): self
    {
        return static::firstOrNew(['key' => $key], ['title' => ucfirst($key)]);
    }

    /** Fetch a named piece of editable text, with a default. */
    public function text(string $name, string $default = ''): string
    {
        return (string) (($this->content[$name] ?? null) ?: $default);
    }
}
