@extends('layouts.app')

@section('content')
{{-- Hero with the quiz (as on the other inner pages of the live site) --}}
<section class="relative isolate overflow-hidden bg-brand-dark text-white on-dark" aria-labelledby="page-title">
    <x-picture src="img/gbt-dest-england.webp" alt="" :eager="true" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover" />
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-brand-dark/90 via-brand-dark/65 to-brand-dark/30" aria-hidden="true"></div>
    <div class="container-x grid items-center gap-6 py-[45px] md:py-[90px] lg:grid-cols-2 lg:gap-10">
        <div class="hero-copy text-center lg:text-left">
            <p class="eyebrow !text-white">Britain Destinations</p>
            <h1 id="page-title" class="!text-white">Find Your Next <span class="hero-em">Britain Escape</span></h1>
            <p class="mx-auto mt-6 hidden max-w-xl text-lg lg:mx-0 leading-relaxed text-white/95 md:block">From grand estates and medieval towns to windswept shores and quiet country lanes, explore our curated Britain destinations and bespoke tour routes built to stay with you long after the journey ends.</p>
            <p class="mt-8 hidden items-center gap-3 text-sm md:inline-flex">
                <x-icon name="google" class="h-5 w-5" /><span class="h-5 w-px bg-white/30" aria-hidden="true"></span>
                <span class="flex text-highlight" role="img" aria-label="5 stars">@for($i = 0; $i < 5; $i++)<x-icon name="star-fill" class="h-4 w-4" />@endfor</span>
                <span><strong>{{ setting('rating_score', '4.9/5') }}</strong> Traveler Rating</span>
            </p>
        </div>
        <div><x-quiz-card :steps="$quizSteps" /></div>
    </div>
</section>

<section class="section bg-surface cv-auto" aria-labelledby="countries-title"><div class="container-x">
    <x-section-heading id="countries-title" class="!mb-6" eyebrow="Across Britain" title="Explore Britain by Country" subtitle="Discover England and Wales, each offering its own iconic landmarks, rich heritage, and unforgettable landscapes." />
    <p class="mb-10 text-center"><button type="button" class="btn btn-primary" data-enquiry>Request a Free Quote</button></p>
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

<section class="section cv-auto" aria-labelledby="cities-title" x-data="{ country: 'all' }"><div class="container-x">
    <x-section-heading id="cities-title" class="!mb-6" eyebrow="Featured City Destinations" title="Iconic Cities of Britain" subtitle="From royal capitals to Roman walled towns, discover Britain's most storied cities through curated itineraries and expert local guides." />
    @php
        $nEng = $cities->filter(fn ($c) => str_starts_with($c->slug, 'england/'))->count();
        $nWal = $cities->count() - $nEng;
    @endphp
    {{-- country filter (needs JS; without it every city simply shows) --}}
    <div x-cloak class="mb-8 flex flex-wrap justify-center gap-2" role="group" aria-label="Filter cities by country">
        @foreach(['all' => ['All cities', $cities->count()], 'england' => ['England', $nEng], 'wales' => ['Wales', $nWal]] as $key => [$label, $n])
            <button type="button" @click="country = '{{ $key }}'" :aria-pressed="(country === '{{ $key }}').toString()"
                    class="inline-flex min-h-11 items-center gap-1.5 border px-3 font-display sm:gap-2 sm:px-5 text-xs font-semibold uppercase tracking-wider transition"
                    :class="country === '{{ $key }}' ? 'border-brand bg-brand text-white' : 'border-brand-soft/30 bg-white text-brand hover:border-brand'">
                {{ $label }} <span class="text-[11px] opacity-70">{{ $n }}</span>
            </button>
        @endforeach
    </div>
    <ul class="grid grid-cols-2 gap-x-3 gap-y-8 sm:gap-x-5 lg:grid-cols-4">
        @foreach($cities as $c)
            @php $cc = str_starts_with($c->slug, 'wales/') ? 'wales' : 'england'; @endphp
            <li x-show="country === 'all' || country === '{{ $cc }}'" x-transition.opacity.duration.200ms>
                <a href="{{ $c->url() }}" class="group block">
                    <span class="relative block aspect-[4/3] overflow-hidden bg-surface-alt shadow-card">
                        <x-picture :src="$c->tile() ?: 'img/gbt-hero.webp'" alt="" sizes="(min-width:1024px) 25vw, 50vw" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105" />
                        <span class="absolute inset-0 bg-gradient-to-t from-brand-dark/70 via-transparent to-transparent opacity-70 transition-opacity duration-300 group-hover:opacity-100" aria-hidden="true"></span>
                        <span class="absolute left-3 top-3 bg-brand-dark/75 px-2.5 py-1 font-display text-[10px] font-semibold uppercase tracking-[0.15em] text-white">{{ $cc === 'wales' ? 'Wales' : 'England' }}</span>
                        <span class="absolute inset-3 border border-accent/0 transition-colors duration-300 group-hover:border-accent/80" aria-hidden="true"></span>
                        @if($c->packages_count > 0)
                            <span class="absolute bottom-3 left-3 bg-accent px-2.5 py-1 font-display text-[10px] font-semibold uppercase tracking-wider text-brand-dark">{{ $c->packages_count }} {{ \Illuminate\Support\Str::plural('journey', $c->packages_count) }}</span>
                        @endif
                    </span>
                    <span class="mt-3 flex items-center justify-between gap-2">
                        <h3 class="font-serif !text-xl text-brand transition-colors group-hover:text-cta">{{ $c->name }}</h3>
                        <x-icon name="arrow-right" class="h-4 w-4 shrink-0 text-accent-ink transition-transform group-hover:translate-x-1" />
                    </span>
                </a>
            </li>
        @endforeach
    </ul>
    <p class="mt-12 text-center text-brand">Can't see your city? <button type="button" class="btn-link" data-enquiry data-topic="I would like help planning a trip to: ">Tell us where you'd like to go <x-icon name="arrow-right" class="h-3.5 w-3.5" /></button></p>
</div></section>

@include('partials.home-places')

@include('partials.home-story')
@endsection
