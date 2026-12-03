<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Package;
use App\Models\Page;
use App\Models\QuizStep;
use App\Models\Testimonial;
use App\Models\TourType;
use App\Support\Seo;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $query = Package::published()->with(['tourType', 'destination']);

        $type = TourType::active()->where('slug', $request->query('type'))->first();
        $destination = Destination::active()->where('slug', $request->query('destination'))->first();
        $type && $query->where('tour_type_id', $type->id);
        $destination && $query->where('destination_id', $destination->id);

        $packages = $query->paginate(12)->withQueryString();
        if ($request->ajax()) {   // "load more" without a page reload (progressive: plain links still work)
            return response(view('partials.package-list', ['packages' => $packages, 'showCount' => true])->render())
                ->header('Cache-Control', 'no-store')->header('Vary', 'X-Requested-With');
        }

        return view('pages.packages-index', [
            'packages' => $packages,
            'tourTypes' => TourType::active()->get(),
            'destinations' => Destination::active()->get(),
            'activeType' => $type, 'activeDestination' => $destination,
            'seo' => Seo::make(
                'England & Wales Tour Packages | '.setting('brand_name'),
                'Browse self drive, chauffeur driven and coach tour packages for England and Wales, then request a free quote.',
                [
                    'canonical' => route('packages.index'),   // filtered views canonicalise to the main list
                    'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => 'Packages', 'url' => route('packages.index')]],
                ]
            ),
        ]);
    }

    public function show(string $slug)
    {
        $package = Package::published()->where('slug', $slug)->with(['tourType', 'destination', 'images'])->firstOrFail();

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'TouristTrip',
            'name' => $package->title,
            'description' => $package->summary,
            'url' => route('packages.show', $package->slug),
            'image' => asset_img($package->featured_image),
            'touristType' => $package->tourType?->name,
            'provider' => ['@type' => 'TravelAgency', 'name' => setting('brand_name')],
        ];
        if ($package->price_from) {
            $schema['offers'] = [
                '@type' => 'Offer', 'price' => (string) $package->price_from,
                'priceCurrency' => $package->currency, 'availability' => 'https://schema.org/InStock',
            ];
        }

        return view('pages.package-show', [
            'package' => $package,
            'quizSteps' => QuizStep::forQuiz(),
            'testimonials' => Testimonial::active()->get(),
            'page' => Page::byKey('home'),   // wording for the shared How It Works section
            'related' => Package::published()->where('id', '!=', $package->id)->where('tour_type_id', $package->tour_type_id)->take(3)->get(),
            'seo' => Seo::make($package->seo_title ?: $package->title.' | '.setting('brand_name'), $package->meta_description ?: (string) $package->summary, [
                'image' => $package->og_image ?: $package->featured_image,
                'noindex' => $package->noindex,
                'breadcrumbs' => [
                    ['name' => 'Home', 'url' => url('/')],
                    ['name' => 'Packages', 'url' => route('packages.index')],
                    ['name' => $package->title, 'url' => route('packages.show', $package->slug)],
                ],
                'schemas' => [array_filter($schema)],
                'preload' => $package->featured_image,
            ]),
        ]);
    }
}
