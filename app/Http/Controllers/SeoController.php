<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Destination;
use App\Models\Package;
use App\Models\Page;
use App\Models\TourType;

class SeoController extends Controller
{
    public function sitemap()
    {
        $urls = [[url('/'), now()]];
        foreach (['packages.index', 'about', 'contact', 'terms', 'privacy', 'cookies'] as $name) {
            $key = $name === 'packages.index' ? null : $name;
            if ($key && Page::where('key', $key)->value('noindex')) {
                continue;
            }
            $urls[] = [route($name), null];
        }
        foreach (TourType::active()->get() as $t) {
            $urls[] = [route('tours.show', $t->slug), $t->updated_at];
        }
        foreach (\App\Models\ContentPage::active()->where('noindex', false)->get() as $c) {
            $urls[] = [$c->url(), $c->updated_at];
        }
        foreach (Package::published()->where('noindex', false)->get() as $p) {
            $urls[] = [route('packages.show', $p->slug), $p->updated_at];
        }
        $posts = BlogPost::published()->where('noindex', false)->get();
        if ($posts->isNotEmpty()) {
            $urls[] = [route('blog.index'), null];
        }
        foreach ($posts as $post) {
            $urls[] = [route('blog.show', $post->slug), $post->updated_at];
        }

        return response()->view('sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        $body = "User-agent: *\nDisallow: /admin\nDisallow: /thank-you\nDisallow: /enquiry\n\nSitemap: ".url('/sitemap.xml')."\n";

        return response($body)->header('Content-Type', 'text/plain');
    }
}
