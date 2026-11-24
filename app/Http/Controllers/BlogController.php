<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Support\Seo;

class BlogController extends Controller
{
    public function index()
    {
        $posts = BlogPost::published()->paginate(9);

        return view('pages.blog-index', [
            'posts' => $posts,
            'seo' => Seo::make('Travel Guides & Tips | '.setting('brand_name'), 'Travel guides and planning tips for England and Wales.', [
                'canonical' => route('blog.index'),
                'noindex' => $posts->isEmpty(),
                'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => 'Blog', 'url' => route('blog.index')]],
            ]),
        ]);
    }

    public function show(string $slug)
    {
        $post = BlogPost::published()->where('slug', $slug)->firstOrFail();

        return view('pages.blog-show', [
            'post' => $post,
            'seo' => Seo::make($post->seo_title ?: $post->title.' | '.setting('brand_name'), $post->meta_description ?: (string) $post->excerpt, [
                'image' => $post->image, 'noindex' => $post->noindex, 'type' => 'article',
                'breadcrumbs' => [
                    ['name' => 'Home', 'url' => url('/')], ['name' => 'Blog', 'url' => route('blog.index')],
                    ['name' => $post->title, 'url' => route('blog.show', $post->slug)],
                ],
                'schemas' => [[
                    '@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $post->title,
                    'datePublished' => $post->published_at?->toIso8601String(), 'image' => asset_img($post->image),
                    'author' => ['@type' => 'Organization', 'name' => setting('brand_name')],
                ]],
            ]),
        ]);
    }
}
