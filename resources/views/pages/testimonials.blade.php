@extends('layouts.app')

@section('content')
<x-page-hero eyebrow="Testimonials" title="Moments Worth Remembering" text="Every journey leaves a story worth sharing. Read about the places, people, and experiences that made our travelers' time across Britain truly special." image="img/gbt-gal-villages.webp" />
<section class="section bg-surface"><div class="container-x">
    @include('partials.breadcrumbs', ['seo' => $seo])
    <x-section-heading eyebrow="Journey Highlights" title="What Our Travelers Say" class="mt-6" />
    <div class="grid gap-6 md:grid-cols-3">
        @foreach($testimonials as $t)
            <figure class="flex flex-col bg-white p-8 shadow-card">
                <span class="flex text-highlight" role="img" aria-label="5 stars">@for($i = 0; $i < 5; $i++)<x-icon name="star-fill" class="h-4 w-4" />@endfor</span>
                <blockquote class="mt-4 flex-1 font-serif text-2xl italic leading-snug text-brand">&ldquo;{{ $t->quote }}&rdquo;</blockquote>
                <figcaption class="mt-6 text-sm"><strong class="font-serif text-lg text-brand">{{ $t->name }}</strong>@if($t->location)<span class="block">{{ $t->location }}</span>@endif</figcaption>
            </figure>
        @endforeach
    </div>
</div></section>
@endsection
