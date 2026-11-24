<?php

namespace App\Http\Controllers\Admin;

use App\Models\Testimonial;

class TestimonialController extends CrudController
{
    protected function model(): string
    {
        return Testimonial::class;
    }

    protected function config(): array
    {
        return [
            'label' => 'Testimonial', 'plural' => 'Testimonials', 'route' => 'admin.testimonials', 'reorder' => true,
            'columns' => ['name' => 'Name', 'is_placeholder' => 'Placeholder', 'is_active' => 'Active'],
            'help' => 'Only use real reviews you have permission to publish. Untick "Placeholder" once a review is real.',
            'fields' => [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'rules' => ['required', 'max:100'], 'half' => true],
                ['name' => 'location', 'label' => 'Location', 'type' => 'text', 'rules' => ['nullable', 'max:100'], 'half' => true],
                ['name' => 'quote', 'label' => 'Review', 'type' => 'textarea', 'rules' => ['required', 'max:1000'], 'rows' => 4],
                ['name' => 'is_placeholder', 'label' => 'Placeholder text (not a real review)', 'type' => 'checkbox', 'half' => true],
                ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'half' => true],
            ],
        ];
    }
}
