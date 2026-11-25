<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** An inner page copied from the live site (city, country, signature location, traveller type, travel style, or a hub). */
class ContentPage extends Model
{
    protected $guarded = [];
    protected $casts = ['split' => 'array', 'packages_block' => 'array', 'groups' => 'array', 'noindex' => 'boolean', 'is_active' => 'boolean'];

    public const SECTIONS = ['hub' => 'Hub page', 'city' => 'City', 'location' => 'Signature location', 'traveler' => 'Traveller type', 'style' => 'Travel style'];

    public function packages()
    {
        return $this->belongsToMany(Package::class, 'content_page_package')->withPivot('sort_order')->orderByPivot('sort_order');
    }

    /** Admin form helper: package slugs, one per line, in display order. */
    public function getPackageSlugsAttribute(): string
    {
        return $this->exists ? $this->packages()->pluck('slug')->implode("\n") : '';
    }

    public function scopeActive($q) { return $q->where('is_active', true); }

    public function scopeSection($q, string $section) { return $q->active()->where('section', $section)->orderBy('sort_order')->orderBy('name'); }

    public function url(): string { return url('/'.$this->slug); }

    /** Image shown on cards and in menus (falls back to the hero photo). */
    public function tile(): ?string { return $this->tile_image ?: $this->hero_image; }
}
