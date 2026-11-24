<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Faq;
use App\Models\Package;
use App\Models\QuizStep;
use App\Models\TourType;
use App\Support\Seo;

/** Tour type and destination landing pages (message-match targets for Google Ads). */
class CatalogController extends Controller
{
    public function tourType(string $slug)
    {
        $type = TourType::active()->where('slug', $slug)->firstOrFail();

        return view('pages.landing', [
            'entity' => $type, 'kind' => 'tour',
            'packages' => Package::published()->where('tour_type_id', $type->id)->with(['tourType', 'destination'])->get(),
            'faqs' => Faq::active()->take(4)->get(),
            'quizSteps' => QuizStep::forQuiz(),
            'seo' => $this->seo($type, route('tours.show', $type->slug), 'Tour Types'),
        ]);
    }

    public function destination(string $slug)
    {
        $destination = Destination::active()->where('slug', $slug)->firstOrFail();

        return view('pages.landing', [
            'entity' => $destination, 'kind' => 'destination',
            'packages' => Package::published()->where('destination_id', $destination->id)->with(['tourType', 'destination'])->get(),
            'faqs' => Faq::active()->take(4)->get(),
            'quizSteps' => QuizStep::forQuiz(),
            'seo' => $this->seo($destination, route('destinations.show', $destination->slug), 'Destinations'),
        ]);
    }

    private function seo($entity, string $url, string $section): Seo
    {
        return Seo::make(
            $entity->seo_title ?: $entity->name.' | '.setting('brand_name'),
            $entity->meta_description ?: (string) $entity->short_description,
            [
                'image' => $entity->image, 'preload' => $entity->image,
                'breadcrumbs' => [['name' => 'Home', 'url' => url('/')], ['name' => $entity->name, 'url' => $url]],
            ]
        );
    }
}
