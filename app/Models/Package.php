<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $guarded = [];

    protected $casts = [
        'highlights' => 'array', 'itinerary' => 'array', 'inclusions' => 'array',
        'exclusions' => 'array', 'faqs' => 'array',
        'tour_highlights' => 'array', 'day_images' => 'array',
        'is_published' => 'boolean', 'is_featured' => 'boolean', 'is_sample' => 'boolean', 'noindex' => 'boolean',
    ];

    public function tourType() { return $this->belongsTo(TourType::class); }
    public function destination() { return $this->belongsTo(Destination::class); }
    public function images() { return $this->hasMany(PackageImage::class)->orderBy('sort_order'); }

    public function scopePublished($q) { return $q->where('is_published', true)->orderBy('sort_order'); }

    public function days(): int { return $this->days_override ?: $this->nights + 1; }

    public static function money(float|int|string|null $amount, string $currency = 'USD'): ?string
    {
        if (! $amount) {
            return null;
        }
        $symbol = ['USD' => '$', 'GBP' => '£', 'EUR' => '€'][$currency] ?? ($currency.' ');

        return $symbol.number_format((float) $amount);
    }

    public function priceLabel(): ?string
    {
        return self::money($this->price_from, $this->currency);
    }

    /** The struck-through "FROM" price (shown only when higher than the current price). */
    public function priceWasLabel(): ?string
    {
        return ($this->price_was && $this->price_was > $this->price_from) ? number_format((float) $this->price_was) : null;
    }
}
