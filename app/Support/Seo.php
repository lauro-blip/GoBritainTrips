<?php

namespace App\Support;

/** Per-page SEO data consumed by resources/views/partials/seo.blade.php. */
class Seo
{
    public function __construct(
        public string $title,
        public string $description = '',
        public ?string $canonical = null,
        public ?string $image = null,
        public bool $noindex = false,
        public string $type = 'website',
        public array $breadcrumbs = [],   // [['name' => 'Home', 'url' => '...'], ...]
        public array $schemas = [],       // extra JSON-LD arrays
        public ?string $preload = null,   // URL of the LCP image to preload
        public ?string $preloadSrcset = null,
    ) {
    }

    public static function make(string $title, string $description = '', array $extra = []): self
    {
        $seo = new self($title, $description);
        foreach ($extra as $k => $v) {
            $seo->{$k} = $v;
        }

        return $seo;
    }

    public function fullTitle(): string
    {
        return $this->title;
    }

    public function canonicalUrl(): string
    {
        return $this->canonical ?: url()->current();
    }

    public function imageUrl(): ?string
    {
        return asset_img($this->image ?: setting('default_og_image'));
    }
}
