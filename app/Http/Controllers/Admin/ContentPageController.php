<?php

namespace App\Http\Controllers\Admin;

use App\Models\ContentPage;
use App\Models\Package;
use Illuminate\Database\Eloquent\Model;

/** Inner pages: countries, cities, signature locations, traveller types, travel styles and their hub pages. */
class ContentPageController extends CrudController
{
    protected function model(): string
    {
        return ContentPage::class;
    }

    protected function query()
    {
        return ContentPage::query()->orderBy('section')->orderBy('sort_order')->orderBy('name');
    }

    protected function config(): array
    {
        return [
            'label' => 'Inner page', 'plural' => 'Inner pages', 'route' => 'admin.content-pages',
            'columns' => ['section' => 'Type', 'slug' => 'Address', 'name' => 'Name', 'is_active' => 'Active'],
            'help' => 'The city, country, signature location, traveller and travel-style pages (and their hub pages) copied from the live site. Each has a hero, an optional photo + text block, a list of packages and, on hub pages, groups of cards. "Address" is the web address after the domain (england/london). Packages: one package slug per line (see the Packages list); leave empty to show "new journeys are being added".',
            'fields' => [
                ['name' => 'slug', 'label' => 'Address (e.g. england/london)', 'type' => 'text', 'rules' => ['required', 'max:150', 'regex:/^[a-z0-9\-]+(\/[a-z0-9\-]+)?$/'], 'unique' => true, 'half' => true],
                ['name' => 'section', 'label' => 'Type', 'type' => 'select', 'options' => ContentPage::SECTIONS, 'rules' => ['required', 'in:'.implode(',', array_keys(ContentPage::SECTIONS))], 'half' => true],
                ['name' => 'name', 'label' => 'Name (menus and cards)', 'type' => 'text', 'rules' => ['required', 'max:120'], 'half' => true],
                ['name' => 'nav_tagline', 'label' => 'Menu sub line', 'type' => 'text', 'rules' => ['nullable', 'max:160'], 'half' => true],
                ['name' => 'eyebrow', 'label' => 'Small label above the heading', 'type' => 'text', 'rules' => ['nullable', 'max:100'], 'half' => true],
                ['name' => 'title', 'label' => 'Page heading (H1)', 'type' => 'text', 'rules' => ['required', 'max:160'], 'half' => true],
                ['name' => 'text', 'label' => 'Intro text', 'type' => 'textarea', 'rows' => 3, 'rules' => ['nullable', 'max:600']],
                ['name' => 'hero_image', 'label' => 'Hero photo', 'type' => 'image', 'alt' => 'hero_alt'],
                ['name' => 'hero_alt', 'label' => 'Hero photo alt text (required when there is a photo)', 'type' => 'text', 'rules' => ['nullable', 'max:200']],
                ['name' => 'tile_image', 'label' => 'Card / menu thumbnail (optional, defaults to the hero)', 'type' => 'image'],
                ['name' => 'tile_text', 'label' => 'Card blurb', 'type' => 'textarea', 'rows' => 2, 'rules' => ['nullable', 'max:300']],
                ['name' => 'packages_block', 'label' => 'Packages heading block (JSON: eyebrow, heading, text; empty = no packages section)', 'type' => 'json', 'rows' => 6],
                ['name' => 'package_slugs', 'label' => 'Packages shown (one package slug per line)', 'type' => 'lines', 'rows' => 8, 'virtual' => true],
                ['name' => 'split', 'label' => 'Photo + text block (JSON: eyebrow, heading, text, bullets[], image)', 'type' => 'json', 'rows' => 12],
                ['name' => 'groups', 'label' => 'Hub card groups (JSON, advanced)', 'type' => 'json', 'rows' => 14],
                ['name' => 'seo_title', 'label' => 'SEO title', 'type' => 'text', 'rules' => ['nullable', 'max:70'], 'half' => true],
                ['name' => 'sort_order', 'label' => 'Order', 'type' => 'number', 'default' => 0, 'rules' => ['nullable', 'integer'], 'half' => true],
                ['name' => 'meta_description', 'label' => 'SEO meta description', 'type' => 'textarea', 'rows' => 2, 'rules' => ['nullable', 'max:200']],
                ['name' => 'is_active', 'label' => 'Active (shown on the site)', 'type' => 'checkbox', 'half' => true],
                ['name' => 'noindex', 'label' => 'noindex (hide from Google)', 'type' => 'checkbox', 'half' => true],
            ],
        ];
    }

    /** The address keeps its slash, so the generic slugifier must not touch it. */
    protected function slugField(): ?string
    {
        return null;
    }

    protected function afterSave(Model $item): void
    {
        $slugs = collect(preg_split('/\R/', (string) request()->input('package_slugs')))->map(fn ($s) => trim($s))->filter()->unique()->values();
        $ids = Package::whereIn('slug', $slugs)->pluck('id', 'slug');
        $sync = [];
        foreach ($slugs as $i => $slug) {
            if (isset($ids[$slug])) {
                $sync[$ids[$slug]] = ['sort_order' => $i];
            }
        }
        $item->packages()->sync($sync);
    }
}
