<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    protected $guarded = [];
    protected $casts = ['is_published' => 'boolean', 'noindex' => 'boolean', 'published_at' => 'datetime'];

    public function scopePublished($q)
    {
        return $q->where('is_published', true)->where('published_at', '<=', now())->orderByDesc('published_at');
    }
}
