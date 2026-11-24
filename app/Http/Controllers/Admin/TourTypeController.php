<?php

namespace App\Http\Controllers\Admin;

use App\Models\TourType;

class TourTypeController extends CrudController
{
    protected function model(): string
    {
        return TourType::class;
    }

    protected function config(): array
    {
        return [
            'label' => 'Tour type', 'plural' => 'Tour types', 'route' => 'admin.tour-types', 'reorder' => true, 'slugFrom' => 'name',
            'columns' => ['name' => 'Name', 'slug' => 'URL', 'is_active' => 'Active'],
            'help' => 'Tour types appear in the menu, the home page cards and as filters on the Packages page. Each has its own landing page at /tours/your-slug.',
            'fields' => [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'rules' => ['required', 'max:100'], 'half' => true],
                ['name' => 'slug', 'label' => 'URL slug', 'type' => 'text', 'help' => 'Leave blank to create from the name.', 'half' => true],
                ['name' => 'icon', 'label' => 'Icon', 'type' => 'select', 'options' => ['car' => 'Car (self drive)', 'chauffeur' => 'Steering wheel (chauffeur)', 'coach' => 'Coach', 'map' => 'Map pin'], 'half' => true],
                ['name' => 'is_active', 'label' => 'Active (shown on the site)', 'type' => 'checkbox', 'half' => true],
                ['name' => 'short_description', 'label' => 'Short description', 'type' => 'textarea', 'rules' => ['nullable', 'max:500']],
                ['name' => 'description', 'label' => 'Full description (landing page)', 'type' => 'rich'],
                ['name' => 'image', 'label' => 'Image', 'type' => 'image', 'alt' => 'image_alt', 'ratio' => 3 / 2, 'help' => 'JPG, PNG or WebP up to 8MB. Converted to WebP automatically.'],
                ['name' => 'image_alt', 'label' => 'Image alt text (describe the picture)', 'type' => 'text', 'rules' => ['nullable', 'max:200']],
                ['name' => 'seo_title', 'label' => 'SEO title', 'type' => 'text', 'rules' => ['nullable', 'max:70'], 'help' => 'About 50 to 60 characters.'],
                ['name' => 'meta_description', 'label' => 'Meta description', 'type' => 'textarea', 'rules' => ['nullable', 'max:320'], 'rows' => 2, 'help' => 'About 150 to 160 characters.'],
            ],
        ];
    }
}
