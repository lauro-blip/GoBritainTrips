<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $guarded = [];

    protected $casts = [
        'highlights' => 'array', 'itinerary' => 'array', 'inclusions' => 'array',
        'exclusions' => 'array', 'faqs' => 'array',
        'is_published' => 'boolean', 'is_featured' => 'boolean', 'is_sample' => 'boolean', 'noindex' => 'boolean',
    ];

    public function tourType() { return $this->belongsTo(TourType::class); }
    public function destination() { return $this->belongsTo(Destination::class); }
    public function images() { return $this->hasMany(PackageImage::class)->orderBy('sort_order'); }

    public function scopePublished($q) { return $q->where('is_published', true)->orderBy('sort_order'); }

    public function days(): int { return $this->nights + 1; }

    public function priceLabel(): ?string
    {
        if (! $this->price_from) {
            return null;
        }
        $symbol = ['USD' => '$', 'GBP' => '£', 'EUR' => '€'][$this->currency] ?? ($this->currency.' ');

        return $symbol.number_format((float) $this->price_from);
    }
}
