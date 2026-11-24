<?php

namespace App\Http\Controllers\Admin;

use App\Models\Destination;

class DestinationController extends CrudController
{
    protected function model(): string
    {
        return Destination::class;
    }

    protected function config(): array
    {
        return [
            'label' => 'Destination', 'plural' => 'Destinations', 'route' => 'admin.destinations', 'reorder' => true, 'slugFrom' => 'name',
            'columns' => ['name' => 'Name', 'slug' => 'URL', 'is_active' => 'Active'],
            'help' => 'Destinations appear in the menu and as filters on the Packages page. Each has a landing page at /destinations/your-slug.',
            'fields' => [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'rules' => ['required', 'max:100'], 'half' => true],
                ['name' => 'slug', 'label' => 'URL slug', 'type' => 'text', 'help' => 'Leave blank to create from the name.', 'half' => true],
                ['name' => 'tagline', 'label' => 'Tile tagline (e.g. Coast & Castles)', 'type' => 'text', 'rules' => ['nullable', 'max:80'], 'half' => true],
                ['name' => 'best_season', 'label' => 'Best season (e.g. Apr - Oct)', 'type' => 'text', 'rules' => ['nullable', 'max:60'], 'half' => true],
                ['name' => 'highlights_line', 'label' => 'Tile highlights (e.g. Conwy Castle • Pembrokeshire Coast)', 'type' => 'text', 'rules' => ['nullable', 'max:160']],
                ['name' => 'is_active', 'label' => 'Active (shown on the site)', 'type' => 'checkbox'],
                ['name' => 'short_description', 'label' => 'Short description', 'type' => 'textarea', 'rules' => ['nullable', 'max:500']],
                ['name' => 'description', 'label' => 'Full description (landing page)', 'type' => 'rich'],
                ['name' => 'image', 'label' => 'Image', 'type' => 'image', 'alt' => 'image_alt', 'ratio' => 3 / 2],
                ['name' => 'image_alt', 'label' => 'Image alt text (describe the picture)', 'type' => 'text', 'rules' => ['nullable', 'max:200']],
                ['name' => 'seo_title', 'label' => 'SEO title', 'type' => 'text', 'rules' => ['nullable', 'max:70']],
                ['name' => 'meta_description', 'label' => 'Meta description', 'type' => 'textarea', 'rules' => ['nullable', 'max:320'], 'rows' => 2],
            ],
        ];
    }
}
