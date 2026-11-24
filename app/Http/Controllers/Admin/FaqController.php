<?php

namespace App\Http\Controllers\Admin;

use App\Models\Faq;

class FaqController extends CrudController
{
    protected function model(): string
    {
        return Faq::class;
    }

    protected function config(): array
    {
        return [
            'label' => 'FAQ', 'plural' => 'FAQs', 'route' => 'admin.faqs', 'reorder' => true,
            'columns' => ['question' => 'Question', 'is_active' => 'Active'],
            'help' => 'FAQs show on the home page and landing pages, and are published as FAQ structured data for Google.',
            'fields' => [
                ['name' => 'question', 'label' => 'Question', 'type' => 'text', 'rules' => ['required', 'max:255']],
                ['name' => 'answer', 'label' => 'Answer', 'type' => 'textarea', 'rules' => ['required', 'max:2000'], 'rows' => 5],
                ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox'],
            ],
        ];
    }
}
