<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Package;
use App\Models\Page;
use App\Models\QuizStep;
use App\Models\Testimonial;
use App\Models\TourType;
use App\Support\Seo;

class SiteController extends Controller
{
    public function home()
    {
        $page = Page::byKey('home');
        $faqs = Faq::active()->get();

        $seo = Seo::make(
            $page->seo_title ?: setting('default_meta_title'),
            $page->meta_description ?: setting('default_meta_description'),
            [
                'canonical' => url('/'),
                'image' => $page->og_image ?: null,
                'noindex' => (bool) $page->noindex,
                'preload' => 'img/hero.webp',
                'schemas' => [$this->faqSchema($faqs)],
            ]
        );

        return view('pages.home', [
            'seo' => $seo, 'page' => $page, 'faqs' => $faqs,
            'tourTypes' => TourType::active()->get(),
            'packages' => Package::published()->where('is_featured', true)->with(['tourType', 'destination'])->take(6)->get(),
            'testimonials' => Testimonial::active()->take(3)->get(),
            'quizSteps' => QuizStep::forQuiz(),
        ]);
    }

    public function about()
    {
        return $this->simple('about', 'About Us');
    }

    public function contact()
    {
        return $this->simple('contact', 'Contact Us', 'pages.contact');
    }

    public function terms()
    {
        return $this->simple('terms', 'Terms and Conditions', 'pages.legal');
    }

    public function privacy()
    {
        return $this->simple('privacy', 'Privacy Policy', 'pages.legal');
    }

    public function thankYou()
    {
        return view('pages.thank-you', [
            'seo' => Seo::make('Thank you | '.setting('brand_name'), 'Thanks for your enquiry.', ['noindex' => true]),
            'event' => session('lead_event'),
        ]);
    }

    private function simple(string $key, string $heading, string $view = 'pages.simple')
    {
        $page = Page::byKey($key);

        return view($view, [
            'page' => $page, 'heading' => $heading,
            'seo' => Seo::make($page->seo_title ?: $heading.' | '.setting('brand_name'), $page->meta_description ?: '', [
                'noindex' => (bool) $page->noindex,
                'image' => $page->og_image ?: null,
                'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => $heading, 'url' => url()->current()]],
            ]),
        ]);
    }

    private function faqSchema($faqs): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqs->map(fn ($f) => [
                '@type' => 'Question', 'name' => $f->question,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->answer],
            ])->values()->all(),
        ];
    }
}
