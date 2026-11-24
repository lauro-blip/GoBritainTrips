<?php

namespace App\Http\Controllers\Admin;

use App\Models\BlogPost;
use Illuminate\Database\Eloquent\Model;

class BlogPostController extends CrudController
{
    protected function model(): string
    {
        return BlogPost::class;
    }

    protected function config(): array
    {
        return [
            'label' => 'Blog post', 'plural' => 'Blog posts', 'route' => 'admin.blog', 'duplicate' => true,
            'columns' => ['title' => 'Title', 'is_published' => 'Published', 'published_at' => 'Publish date'],
            'help' => 'Travel guides for SEO. Posts appear at /blog once published.',
            'fields' => [
                ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => ['required', 'max:200']],
                ['name' => 'slug', 'label' => 'URL slug', 'type' => 'text', 'help' => 'Leave blank to create from the title.'],
                ['name' => 'excerpt', 'label' => 'Excerpt', 'type' => 'textarea', 'rows' => 3, 'rules' => ['nullable', 'max:500']],
                ['name' => 'body', 'label' => 'Article', 'type' => 'rich'],
                ['name' => 'image', 'label' => 'Image', 'type' => 'image', 'alt' => 'image_alt', 'ratio' => 3 / 2],
                ['name' => 'image_alt', 'label' => 'Image alt text (required)', 'type' => 'text', 'rules' => ['nullable', 'max:200']],
                ['name' => 'seo_title', 'label' => 'SEO title', 'type' => 'text', 'rules' => ['nullable', 'max:70']],
                ['name' => 'meta_description', 'label' => 'Meta description', 'type' => 'textarea', 'rows' => 2, 'rules' => ['nullable', 'max:320']],
                ['name' => 'published_at', 'label' => 'Publish date', 'type' => 'datetime', 'rules' => ['nullable', 'date'], 'half' => true],
                ['name' => 'is_published', 'label' => 'Published', 'type' => 'checkbox', 'half' => true],
                ['name' => 'noindex', 'label' => 'Hide from search engines (noindex)', 'type' => 'checkbox', 'half' => true],
            ],
        ];
    }

    protected function afterSave(Model $item): void
    {
        if ($item->is_published && ! $item->published_at) {
            $item->update(['published_at' => now()]);
        }
    }
}
