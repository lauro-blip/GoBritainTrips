<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Faq;
use App\Models\HomeItem;
use App\Models\Package;
use App\Models\Page;
use App\Models\QuizStep;
use App\Models\Testimonial;
use App\Models\TourType;
use App\Support\Seo;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home(Request $request)
    {
        $packages = Package::published()->with(['tourType', 'destination'])->paginate(6)->withQueryString()->fragment('journeys');
        if ($request->ajax()) {   // pagination without a page reload (the plain links still work without JS)
            return response(view('partials.package-list', ['packages' => $packages])->render())
                ->header('Cache-Control', 'no-store')->header('Vary', 'X-Requested-With');
        }

        $page = Page::byKey('home');
        $faqs = Faq::active()->get();

        $seo = Seo::make(
            $page->seo_title ?: setting('default_meta_title'),
            $page->meta_description ?: setting('default_meta_description'),
            [
                'canonical' => url('/'),   // paginated package lists share the home canonical
                'image' => $page->og_image ?: null,
                'noindex' => (bool) $page->noindex,
                'preload' => 'img/gbt-hero.webp',
                'schemas' => array_filter([$this->faqSchema($faqs)]),
            ]
        );

        // "Beyond the postcard" hover lists: a tile's keywords (Value field, comma separated) pick the packages whose title/route/summary mention them
        $gallery = HomeItem::forGroup('gallery');
        $all = Package::published()->get(['id', 'title', 'slug', 'nights', 'days_override', 'price_from', 'currency', 'route', 'summary']);
        $galleryPackages = $gallery->mapWithKeys(function ($g) use ($all) {
            $words = collect(explode(',', (string) $g->value))->map(fn ($w) => mb_strtolower(trim($w)))->filter();

            $hits = fn ($p) => $words->filter(fn ($w) => str_contains(mb_strtolower($p->title.' '.$p->route.' '.$p->summary), $w))->count();

            return [$g->id => $all->filter(fn ($p) => $hits($p) > 0)->sortByDesc($hits)->values()];   // most keyword hits first
        });

        return view('pages.home', [
            'seo' => $seo, 'page' => $page, 'faqs' => $faqs,
            'tourTypes' => TourType::active()->get(),
            'destinations' => Destination::active()->withCount(['packages' => fn ($q) => $q->where('is_published', true)])->get(),
            'packages' => $packages,
            'places' => HomeItem::forGroup('place'),
            'experiences' => HomeItem::forGroup('experience'),
            'gallery' => $gallery,
            'galleryPackages' => $galleryPackages,
            'stats' => HomeItem::forGroup('stat'),
            'partners' => HomeItem::forGroup('partner'),
            'testimonials' => Testimonial::active()->get(),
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

    public function cookies()
    {
        return $this->simple('cookies', 'Cookie Policy', 'pages.legal');
    }

    public function privacy()
    {
        return $this->simple('privacy', 'Privacy Policy', 'pages.legal');
    }

    public function faqs()
    {
        $faqs = Faq::active()->get();

        return view('pages.faqs', [
            'faqs' => $faqs,
            'seo' => Seo::make('FAQs | '.setting('brand_name'), 'Answers to common questions about planning your Britain trip: tailor-made itineraries, travel styles, bookings and practical details.', [
                'schemas' => array_filter([$this->faqSchema($faqs)]),
                'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => 'FAQs', 'url' => route('faqs')]],
            ]),
        ]);
    }

    public function testimonials()
    {
        return view('pages.testimonials', [
            'testimonials' => Testimonial::active()->get(),
            'seo' => Seo::make('Traveller Testimonials | '.setting('brand_name'), 'Read about the places, people and experiences that made our travellers\' time across Britain special.', [
                'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => 'Testimonials', 'url' => route('testimonials')]],
            ]),
        ]);
    }

    public function destinations()
    {
        return view('pages.destinations', [
            'destinations' => Destination::active()->withCount(['packages' => fn ($q) => $q->where('is_published', true)])->get(),
            'cities' => \App\Models\ContentPage::section('city')->withCount('packages')->get()->sortBy(fn ($c) => (str_starts_with($c->slug, 'wales/') ? '2' : '1').mb_strtolower($c->name))->values(),   // England A-Z, then Wales A-Z (as on the live site)
            'page' => Page::byKey('home'),   // the shared home sections (places, story) read their text from it
            'places' => HomeItem::forGroup('place'),
            'stats' => HomeItem::forGroup('stat'),
            'quizSteps' => QuizStep::forQuiz(),
            'seo' => Seo::make('Destinations: England & Wales | '.setting('brand_name'), 'Explore our curated Britain destinations and bespoke tour routes across England and Wales: self drive, chauffeur driven and coach tours.', [
                'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => 'Destinations', 'url' => route('destinations.index')]],
            ]),
        ]);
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
        $faqs = $faqs->reject(fn ($f) => str_contains((string) $f->answer, '[CONFIRM'));
        if ($faqs->isEmpty()) {
            return [];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            // Unconfirmed placeholder answers must never reach Google.
            'mainEntity' => $faqs->map(fn ($f) => [
                '@type' => 'Question', 'name' => $f->question,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->answer],
            ])->values()->all(),
        ];
    }
}
