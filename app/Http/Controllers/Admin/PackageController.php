<?php

namespace App\Http\Controllers\Admin;

use App\Models\Destination;
use App\Models\Package;
use App\Models\TourType;
use Illuminate\Database\Eloquent\Model;

class PackageController extends CrudController
{
    protected function model(): string
    {
        return Package::class;
    }

    protected function query()
    {
        return Package::query()->with(['tourType', 'destination']);
    }

    protected function config(): array
    {
        return [
            'label' => 'Package', 'plural' => 'Packages', 'route' => 'admin.packages', 'reorder' => true, 'duplicate' => true,
            'columns' => ['title' => 'Title', 'tourType.name' => 'Tour type', 'destination.name' => 'Destination', 'nights' => 'Nights', 'is_published' => 'Published', 'is_featured' => 'Featured'],
            'help' => 'Packages marked [SAMPLE] are placeholders. Edit them or replace them with real trips, then untick "Sample".',
            'fields' => [
                ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => ['required', 'max:200']],
                ['name' => 'slug', 'label' => 'URL slug', 'type' => 'text', 'help' => 'Leave blank to create from the title.', 'half' => true],
                ['name' => 'nights', 'label' => 'Nights', 'type' => 'number', 'rules' => ['required', 'integer', 'min:1', 'max:60'], 'half' => true],
                ['name' => 'tour_type_id', 'label' => 'Tour type', 'type' => 'select', 'options' => TourType::orderBy('sort_order')->pluck('name', 'id')->all(), 'blank' => true, 'rules' => ['nullable', 'exists:tour_types,id'], 'half' => true],
                ['name' => 'destination_id', 'label' => 'Destination', 'type' => 'select', 'options' => Destination::orderBy('sort_order')->pluck('name', 'id')->all(), 'blank' => true, 'rules' => ['nullable', 'exists:destinations,id'], 'half' => true],
                ['name' => 'price_from', 'label' => 'Price (leave empty to show "Request a quote")', 'type' => 'number', 'rules' => ['nullable', 'numeric', 'min:0'], 'half' => true],
                ['name' => 'price_was', 'label' => 'Struck-through "FROM" price (optional, higher than the price)', 'type' => 'number', 'rules' => ['nullable', 'numeric', 'min:0'], 'half' => true],
                ['name' => 'currency', 'label' => 'Currency', 'type' => 'select', 'options' => ['USD' => 'USD ($)', 'GBP' => 'GBP (£)', 'EUR' => 'EUR (€)'], 'rules' => ['required', 'in:USD,GBP,EUR'], 'half' => true],
                ['name' => 'people_going', 'label' => '"People going" number (optional social proof: only use a true figure)', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0'], 'half' => true],
                ['name' => 'summary', 'label' => 'Short summary (shown on the package card)', 'type' => 'textarea', 'rows' => 4],
                ['name' => 'route', 'label' => 'Route line (e.g. London > Stonehenge > Bath)', 'type' => 'text', 'rules' => ['nullable', 'max:500']],
                ['name' => 'description', 'label' => 'Full description', 'type' => 'rich'],
                ['name' => 'highlights', 'label' => 'Highlights (one per line)', 'type' => 'lines'],
                ['name' => 'itinerary', 'label' => 'Day-by-day itinerary (one day per line: Title | Description)', 'type' => 'lines', 'pairs' => ['title', 'body'], 'rows' => 8],
                ['name' => 'tour_highlights', 'label' => 'Tour highlights tab (one day per line: Day title | points separated by •)', 'type' => 'lines', 'pairs' => ['title', 'body'], 'rows' => 8],
                ['name' => 'overnights', 'label' => 'Overnights tab', 'type' => 'rich'],
                ['name' => 'includes_html', 'label' => 'Package includes tab (replaces the two lists below on the page)', 'type' => 'rich'],
                ['name' => 'map_image', 'label' => 'Map tab image', 'type' => 'image'],
                ['name' => 'inclusions', 'label' => 'What is included (one per line)', 'type' => 'lines', 'half' => true],
                ['name' => 'exclusions', 'label' => 'What is not included (one per line)', 'type' => 'lines', 'half' => true],
                ['name' => 'faqs', 'label' => 'Package FAQs (one per line: Question | Answer)', 'type' => 'lines', 'pairs' => ['question', 'answer'], 'rows' => 5],
                ['name' => 'featured_image', 'label' => 'Main image', 'type' => 'image', 'alt' => 'featured_image_alt', 'ratio' => 3 / 2],
                ['name' => 'featured_image_alt', 'label' => 'Main image alt text (required)', 'type' => 'text', 'rules' => ['nullable', 'max:200']],
                ['name' => 'seo_title', 'label' => 'SEO title', 'type' => 'text', 'rules' => ['nullable', 'max:70']],
                ['name' => 'meta_description', 'label' => 'Meta description', 'type' => 'textarea', 'rules' => ['nullable', 'max:320'], 'rows' => 2],
                ['name' => 'og_image', 'label' => 'Social sharing image (optional)', 'type' => 'image', 'ratio' => 1200 / 630],
                ['name' => 'noindex', 'label' => 'Hide from search engines (noindex)', 'type' => 'checkbox', 'half' => true],
                ['name' => 'is_published', 'label' => 'Published', 'type' => 'checkbox', 'half' => true],
                ['name' => 'is_featured', 'label' => 'Featured on home page', 'type' => 'checkbox', 'half' => true],
                ['name' => 'is_sample', 'label' => 'Sample data (placeholder)', 'type' => 'checkbox', 'half' => true],
            ],
        ];
    }

    protected function formData(?Model $item): array
    {
        return ['gallery' => $item?->exists ? $item->images : collect()];
    }

    protected function afterDuplicate(Model $original, Model $copy): void
    {
        // Gallery images are shared files: copies point at the same paths, so deleting one must not delete files.
        foreach ($original->images as $img) {
            $copy->images()->create(['path' => $img->path, 'alt' => $img->alt, 'sort_order' => $img->sort_order]);
        }
    }
}
