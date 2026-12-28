<?php

namespace App\Http\Controllers;

use App\Models\ContentPage;
use App\Models\Page;
use App\Models\QuizStep;
use App\Models\Testimonial;
use App\Support\Seo;

/** Inner pages of the live site: country, city, signature-location, traveller and travel-style pages plus their hubs. */
class ContentPageController extends Controller
{
    private const PARENTS = [
        'city' => [['Destinations', 'destinations']],
        'location' => [['Vacations & Experiences', 'vacations-experiences']],
        'traveler' => [['Vacations & Experiences', 'vacations-experiences'], ['By Traveler', 'by-traveler']],
        'style' => [['Travel Styles', 'travel-styles']],
    ];

    public function show(string $section, ?string $slug = null)
    {
        $path = $slug ? $section.'/'.$slug : $section;
        $cp = ContentPage::active()->where('slug', $path)->firstOrFail();

        // Cities sit under their country page.
        $crumbs = [['name' => 'Home', 'url' => url('/')]];
        foreach (self::PARENTS[$cp->section] ?? [] as [$label, $to]) {
            $crumbs[] = ['name' => $label, 'url' => url('/'.$to)];
        }
        if ($cp->section === 'city') {
            $country = ucfirst(strtok($cp->slug, '/'));
            $crumbs[] = ['name' => $country, 'url' => url('/'.strtolower($country))];
        }
        $crumbs[] = ['name' => $cp->name, 'url' => $cp->url()];

        // City titles copied from the live site are just "London | Brand": say what the page is about.
        // A title an admin has written (anything other than that default) is left alone.
        $brand = setting('brand_name');
        $title = $cp->seo_title ?: $cp->name.' | '.$brand;
        if ($cp->section === 'city' && $title === $cp->name.' | '.$brand) {
            $title = $cp->name.' Tours & Itineraries | '.$brand;
        }

        $seo = Seo::make(
            $title,
            $cp->meta_description ?: \Illuminate\Support\Str::limit((string) $cp->text, 155),
            ['image' => $cp->hero_image, 'preload' => $cp->hero_image, 'noindex' => $cp->noindex, 'breadcrumbs' => $crumbs]
        );

        // Cards on hub pages link to child pages: load them once for image/text fallbacks.
        $children = collect();
        if ($cp->groups) {
            $hrefs = collect($cp->groups)->flatMap(fn ($g) => collect($g['cards'] ?? [])->pluck('href'))->filter()->unique();
            $children = ContentPage::active()->whereIn('slug', $hrefs)->get()->keyBy('slug');
        }

        return view('pages.content', [
            'cp' => $cp, 'seo' => $seo, 'children' => $children,
            'packages' => $cp->packages()->where('is_published', true)->with(['tourType', 'destination'])->get(),
            'page' => Page::byKey('home'),            // wording for the shared Why / How sections
            'testimonials' => Testimonial::active()->get(),
            'quizSteps' => QuizStep::forQuiz(),
        ]);
    }
}
