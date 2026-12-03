@extends('layouts.app')

@section('content')
{{-- Hero with the quiz (as on the other inner pages of the live site) --}}
<section class="relative isolate overflow-hidden bg-brand-dark text-white on-dark" aria-labelledby="page-title">
    <x-picture src="img/gbt-dest-england.webp" alt="" :eager="true" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover" />
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-brand-dark/90 via-brand-dark/65 to-brand-dark/30" aria-hidden="true"></div>
    <div class="container-x grid items-center gap-6 py-[45px] md:py-[90px] lg:grid-cols-2 lg:gap-10">
        <div class="hero-copy text-center lg:text-left">
            <p class="eyebrow !text-white">Destinations</p>
            <h1 id="page-title" class="!text-white">Find Your Next <span class="hero-em">Escape</span></h1>
            <p class="mx-auto mt-6 hidden max-w-xl text-lg lg:mx-0 leading-relaxed text-white/95 md:block">From grand estates and medieval towns to windswept shores and quiet country lanes, find a side of Britain that stays with you long after the journey ends.</p>
            <p class="mt-8 hidden items-center gap-3 text-sm md:inline-flex">
                <x-icon name="google" class="h-5 w-5" /><span class="h-5 w-px bg-white/30" aria-hidden="true"></span>
                <span class="flex text-highlight" role="img" aria-label="5 stars">@for($i = 0; $i < 5; $i++)<x-icon name="star-fill" class="h-4 w-4" />@endfor</span>
                <span><strong>{{ setting('rating_score', '4.9/5') }}</strong> Traveler Rating</span>
            </p>
        </div>
        <div><x-quiz-card :steps="$quizSteps" /></div>
    </div>
</section>

<section class="section bg-surface" aria-labelledby="countries-title"><div class="container-x">
    <x-section-heading id="countries-title" class="mt-8" eyebrow="The British Isles" title="Popular Countries" subtitle="Explore England and Wales, each offering its own landscapes, traditions, and character." />
    <div class="m-carousel grid gap-3 md:grid-cols-2">
        @foreach($destinations as $d)
            <a href="{{ url('/'.$d->slug) }}" class="group relative isolate flex min-h-[460px] flex-col justify-between overflow-hidden text-white on-dark">
                <x-picture :src="$d->image ?: 'img/gbt-hero.webp'" :alt="$d->image_alt ?: $d->name" sizes="(min-width:768px) 50vw, 100vw" class="absolute inset-0 -z-20 h-full w-full object-cover transition-transform duration-700 group-hover:scale-105" />
                <div class="absolute inset-0 -z-10 bg-gradient-to-b from-brand-dark/55 via-transparent to-brand-dark/90" aria-hidden="true"></div>
                <div class="px-6 pt-8 text-center"><h2 class="!text-5xl !font-normal uppercase tracking-wide !text-white">{{ $d->name }}</h2>
                    @if($d->tagline)<p class="mt-2 font-display text-xs font-semibold uppercase tracking-[0.25em]">{{ $d->tagline }}</p>@endif</div>
                <div class="px-6 pb-7 sm:px-10"><p class="border-t border-accent/70 pt-4 text-sm">{{ $d->packages_count }} {{ \Illuminate\Support\Str::plural('Journey', $d->packages_count) }}@if($d->best_season) &middot; Best {{ $d->best_season }}@endif</p>
                    @if($d->highlights_line)<p class="mt-2 font-serif text-2xl">{{ $d->highlights_line }}</p>@endif
                    <p class="mt-3 inline-flex items-center gap-2 font-display text-xs font-semibold uppercase tracking-wider">Explore {{ $d->name }} <x-icon name="arrow-right" class="h-4 w-4" /></p></div>
            </a>
        @endforeach
    </div>
</div></section>

<section class="section cv-auto" aria-labelledby="cities-title"><div class="container-x">
    <x-section-heading id="cities-title" eyebrow="Britain's Finest Cities" title="Cities Full Of Character" subtitle="Explore Britain's remarkable cities, where historic landmarks, vibrant culture, and local charm create memorable journeys." />
    <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($cities as $c)
            <li><a href="{{ $c->url() }}" class="group relative isolate flex min-h-[200px] items-end overflow-hidden p-5 text-white on-dark">
                <x-picture :src="$c->tile() ?: 'img/gbt-hero.webp'" alt="" sizes="(min-width:1024px) 25vw, (min-width:640px) 50vw, 100vw" class="absolute inset-0 -z-20 h-full w-full object-cover transition-transform duration-700 group-hover:scale-105" />
                <span class="absolute inset-0 -z-10 bg-gradient-to-t from-brand-dark/85 to-transparent" aria-hidden="true"></span>
                <h3 class="!text-2xl !text-white">{{ $c->name }}</h3></a></li>
        @endforeach
    </ul>
</div></section>
@endsection
