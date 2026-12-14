@extends('layouts.app')

@php
    // "Title | text | icon | value | label" style lines from the admin (Pages > Home)
    $lines = fn ($key, $n = 2) => collect(explode("\n", $page->text($key)))->map(fn ($l) => trim($l))->filter()->map(fn ($l) => array_pad(array_map('trim', explode('|', $l, $n)), $n, ''))->all();
    $strip = collect(explode("\n", $page->text('hero_places')))->map(fn ($l) => trim($l))->filter()->values();
@endphp

@section('no_header', '1')

@section('content')
{{-- ============ HERO (header overlays the photo, as on the live site) ============ --}}
{{-- z-30 (not just `isolate`): the header lives in here, so this context must outrank every later section, or the scrolled (fixed) header and mega menus slide underneath them. Scale: content 0-10 < header 30/40 < modal 50 < skip link 100. --}}
{{-- Full-screen: fills the viewport below the top bar (2.75rem on md+), content centred, rating strip pinned to the fold. svh = no jump when mobile browser bars hide. --}}
<section class="relative z-30 flex flex-col overflow-hidden bg-brand-dark text-white on-dark md:min-h-[calc(100svh-2.75rem)]" aria-labelledby="hero-title">
    <x-picture src="img/gbt-hero.webp" alt="Stonehenge at sunrise across open English grassland" :eager="true" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover" />
    {{-- Lighter photo: a light overall wash, plus darker shading only where the text sits (top on mobile, left column on desktop) --}}
    <div class="absolute inset-0 -z-10 bg-gradient-to-b from-brand-dark/55 via-brand-dark/15 to-brand-dark/35 lg:bg-gradient-to-r lg:from-brand-dark/60 lg:via-brand-dark/20 lg:to-transparent" aria-hidden="true"></div>
    @include('partials.header', ['overlay' => true])

    <div class="container-x grid w-full flex-1 content-center items-center gap-10 pb-[45px] pt-32 lg:grid-cols-[1.05fr_0.95fr] lg:gap-14 md:pb-[90px] lg:pt-28 max-md:gap-0 max-md:pt-20">
        <div class="hero-copy max-md:mb-5 text-center lg:text-left">
            <p class="eyebrow hidden !text-white md:inline-flex">{{ $page->text('hero_eyebrow', 'Your Britain Journey') }}</p>
            <h1 id="hero-title" class="!text-white max-sm:!text-[1.85rem]">{{ $page->text('hero_title', 'Uncover The Timeless') }} <span class="hero-em">{{ $page->text('hero_title_em', 'Spirit Of Britain') }}</span></h1>
            <p class="mx-auto mt-8 hidden max-w-xl text-lg md:block leading-relaxed text-white/95 lg:mx-0 lg:text-xl">{{ $page->text('hero_subtitle') }}</p>
        </div>
        <div><x-quiz-card :steps="$quizSteps" /></div>
    </div>

    {{-- Google rating + scrolling place names --}}
    <div class="border-y border-accent/40 bg-brand-dark/85">
        <div class="container-x flex flex-col items-center gap-3 py-3 md:flex-row md:gap-8 md:py-4">
            <p class="flex shrink-0 items-center gap-3 text-sm">
                <x-icon name="google" class="h-5 w-5" /><span class="font-semibold">Google</span>
                <span class="h-5 w-px bg-white/30" aria-hidden="true"></span>
                <span class="flex text-highlight" role="img" aria-label="5 stars">@for($i = 0; $i < 5; $i++)<x-icon name="star-fill" class="h-4 w-4" />@endfor</span>
                <span><strong>{{ setting('rating_score', '4.9/5') }}</strong> <span class="text-white/85">Traveler Rating</span></span>
            </p>
            <div class="marquee hidden min-w-0 flex-1 md:block overflow-hidden border-white/20 md:border-l md:pl-8" aria-label="Places we cover">
                <div class="marquee-track font-serif text-xl italic text-white/90">
                    @foreach([1, 2] as $copy)
                        <ul class="flex shrink-0 items-center" @if($copy === 2) aria-hidden="true" @endif>
                            @foreach($strip as $place)<li class="flex items-center">{{ $place }}<span class="mx-6 h-1.5 w-1.5 rounded-full bg-highlight" aria-hidden="true"></span></li>@endforeach
                        </ul>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- trust strip: memberships, review proof, established line (Admin > Trust & tracking; hidden when empty) --}}
@include('partials.trust-strip')

{{-- ============ SIGNATURE JOURNEYS (package cards, paginated) ============ --}}
<section id="journeys" class="section" aria-labelledby="journeys-title">
    <div class="container-x">
        <x-section-heading id="journeys-title" :eyebrow="$page->text('journeys_eyebrow', 'Signature Journeys')" :title="$page->text('journeys_title', 'Journeys Worth The Crossing')" :subtitle="$page->text('journeys_text')" />
        <div data-ajax-list>@include('partials.package-list')</div>
    </div>
</section>

{{-- ============ DESTINATIONS ============ --}}
<section class="section bg-surface cv-auto" aria-labelledby="dest-title">
    <div class="container-x">
        <div class="mb-10 flex flex-wrap items-end justify-center gap-6 text-center md:justify-between md:text-left">
            <div class="max-w-2xl">
                <p class="eyebrow">{{ $page->text('dest_eyebrow', 'The British Isles') }}</p>
                <h2 id="dest-title">{{ $page->text('dest_title', 'A Land Of Timeless Charm.') }}</h2>
                <p class="mt-4 text-lg text-brand">{{ $page->text('dest_text') }}</p>
            </div>
            <x-button :href="route('destinations.index')" size="lg">View All Destinations</x-button>
        </div>
        <div class="m-carousel grid gap-3 md:grid-cols-2">
            @foreach($destinations as $d)
                <a href="{{ url('/'.$d->slug) }}" class="group relative isolate flex min-h-[460px] flex-col justify-between overflow-hidden text-white on-dark md:min-h-[560px]">
                    <x-picture :src="$d->image ?: 'img/gbt-hero.webp'" :alt="$d->image_alt ?: $d->name" sizes="(min-width:768px) 50vw, 100vw" class="absolute inset-0 -z-20 h-full w-full object-cover transition-transform duration-700 group-hover:scale-105" />
                    <div class="absolute inset-0 -z-10 bg-gradient-to-b from-brand-dark/55 via-transparent to-brand-dark/90" aria-hidden="true"></div>
                    <div class="px-6 pt-8 text-center">
                        <h3 class="!text-5xl !font-normal uppercase tracking-wide !text-white sm:!text-6xl">{{ $d->name }}</h3>
                        @if($d->tagline)<p class="mt-2 flex items-center justify-center gap-4 font-display text-xs font-semibold uppercase tracking-[0.25em]"><span class="h-px w-10 bg-white/70"></span>{{ $d->tagline }}<span class="h-px w-10 bg-white/70"></span></p>@endif
                    </div>
                    <div class="px-6 pb-7 sm:px-10">
                        <p class="flex gap-8 border-t border-accent/70 pt-4 text-sm"><span>{{ $d->packages_count }} {{ \Illuminate\Support\Str::plural('Journey', $d->packages_count) }}</span>@if($d->best_season)<span>Best {{ $d->best_season }}</span>@endif</p>
                        @if($d->highlights_line)<p class="mt-2 font-serif text-2xl">{{ $d->highlights_line }}</p>@endif
                        <p class="mt-3 inline-flex items-center gap-2 font-display text-xs font-semibold uppercase tracking-wider">Explore {{ $d->name }} <x-icon name="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-1" /></p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ TOUR TYPES (Get a Quote / Ask Us a Question) ============ --}}
<section class="section cv-auto" aria-labelledby="types-title">
    <div class="container-x">
        <x-section-heading id="types-title" :eyebrow="$page->text('types_eyebrow', 'Tour Types')" :title="$page->text('types_title', 'Choose How You Want To Travel')" :subtitle="$page->text('types_text')" />
        <div class="m-carousel grid gap-3 md:grid-cols-3">
            @foreach($tourTypes as $t)
                <article class="group relative isolate flex min-h-[460px] flex-col justify-end overflow-hidden text-white on-dark">
                    <x-picture :src="$t->image ?: 'img/gbt-hero.webp'" :alt="$t->image_alt ?: $t->name" sizes="(min-width:768px) 33vw, 100vw" class="absolute inset-0 -z-20 h-full w-full object-cover transition-transform duration-700 group-hover:scale-105" />
                    <div class="absolute inset-0 -z-10 bg-gradient-to-t from-brand-dark/95 via-brand-dark/50 to-transparent" aria-hidden="true"></div>
                    <div class="p-6 pt-24">
                        <h3 class="!text-4xl !text-white"><a href="{{ route('tours.show', $t->slug) }}" class="hover:text-highlight">{{ $t->name }}</a></h3>
                        <p class="mt-2 text-sm">{{ $t->short_description }}</p>
                        <div class="mt-5 grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:gap-3">
                            <button type="button" class="btn btn-primary !px-2 !py-2.5 !text-[11px] max-sm:leading-tight sm:!px-4 sm:!text-[12px]" data-enquiry data-topic="I am interested in a {{ $t->name }} tour.">Get a Quote</button>
                            <button type="button" class="btn btn-outline-light !px-2 !py-2.5 !text-[11px] max-sm:leading-tight sm:!px-4 sm:!text-[12px]" data-enquiry data-topic="I have a question about {{ $t->name }} tours: ">Ask Us a Question</button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ FEATURED PLACES (navy) ============ --}}
@if($places->isNotEmpty())
<section class="section bg-brand text-white on-dark cv-auto" aria-labelledby="places-title" x-data="{ cur: 0 }">
    <div class="container-x">
        <x-section-heading id="places-title" :dark="true" :eyebrow="$page->text('places_eyebrow', 'Featured Places')" :title="$page->text('places_title', 'A Closer Look At Britain')" :subtitle="$page->text('places_text')" />
        <div class="grid gap-8 lg:grid-cols-[1fr_1.15fr_1.1fr] lg:items-start">
            {{-- map with the selected place highlighted --}}
            <div class="relative hidden aspect-[4/5] overflow-hidden bg-brand-dark lg:block">
                @foreach($places as $i => $pl)
                    @if($pl->extra_image)
                        <div x-show="cur === {{ $i }}" @if($i) x-cloak @endif class="fade-up absolute inset-0"><x-picture :src="$pl->extra_image" :alt="'Map of England highlighting '.$pl->title" sizes="360px" class="h-full w-full object-cover" /></div>
                    @endif
                @endforeach
            </div>
            {{-- list --}}
            <div class="max-md:hidden">
                <p class="mb-3 font-display text-xs font-semibold uppercase tracking-[0.2em] text-accent">{{ $page->text('places_list_label', 'Six Places We Know Best') }}</p>
                <ul class="border-t border-accent/50">
                    @foreach($places as $i => $pl)
                        <li class="border-b border-accent/50">
                            <button type="button" class="flex w-full items-center justify-between gap-4 px-2 py-5 text-left transition hover:bg-white/5 sm:px-6" :class="cur === {{ $i }} ? 'bg-white/5' : ''"
                                    @click="cur = {{ $i }}" @mouseenter="cur = {{ $i }}" @focus="cur = {{ $i }}" :aria-pressed="cur === {{ $i }} ? 'true' : 'false'">
                                <span class="font-serif text-3xl">{{ $pl->title }}</span>
                                <span class="font-display text-[11px] font-semibold uppercase tracking-[0.2em] text-white/70">{{ $pl->value }}</span>
                            </button>
                        </li>
                    @endforeach
                </ul>
            </div>
            {{-- detail card (a swipe carousel on phones) --}}
            <div class="m-carousel">
                @foreach($places as $i => $pl)
                    <article x-show="cur === {{ $i }}" @if($i) x-cloak @endif class="fade-up bg-brand-dark">
                        <div class="relative">
                            <x-picture :src="$pl->image" :alt="$pl->image_alt ?: $pl->title" sizes="(min-width:1024px) 30vw, 100vw" class="aspect-[16/10] w-full object-cover" />
                            <p class="absolute bottom-3 left-3 bg-brand-dark/80 px-2.5 py-1 font-serif text-sm">{{ $pl->value }}@if($pl->metaValue('County')) &middot; {{ $pl->metaValue('County') }}@endif</p>
                        </div>
                        <div class="p-6">
                            <p class="font-display text-[11px] font-semibold uppercase tracking-[0.2em] text-accent">Featured place</p>
                            <h3 class="mt-3 !text-4xl !text-white">{{ $pl->title }}</h3>
                            @if($pl->meta)
                                <dl class="mt-4">
                                    @foreach($pl->meta as $row)
                                        <div class="flex items-baseline justify-between gap-4 border-b border-accent/40 py-2.5">
                                            <dt class="font-display text-[11px] font-semibold uppercase tracking-[0.15em] text-accent">{{ $row['label'] }}</dt>
                                            <dd class="text-right font-display text-[11px] font-bold uppercase tracking-wider">{{ $row['value'] }}</dd>
                                        </div>
                                    @endforeach
                                </dl>
                            @endif
                            <button type="button" class="mt-5 inline-flex items-center gap-2 font-display text-xs font-bold uppercase tracking-wider hover:text-highlight" data-enquiry data-topic="I would like to visit {{ ($pl->title) }}.">Discover this place <x-icon name="arrow-right" class="h-4 w-4" /></button>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

{{-- ============ EXPERIENCES ============ --}}
@if($experiences->isNotEmpty())
<section class="section cv-auto" aria-labelledby="exp-title">
    <div class="container-x">
        <x-section-heading id="exp-title" :eyebrow="$page->text('exp_eyebrow', 'Experiences')" :title="$page->text('exp_title', 'Discover Britain Your Way')" :subtitle="$page->text('exp_text')" />
        <div class="m-carousel grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($experiences as $e)
                <article class="group relative isolate flex min-h-[420px] flex-col justify-end overflow-hidden text-white on-dark">
                    <x-picture :src="$e->image" :alt="$e->image_alt ?: $e->title" sizes="(min-width:1024px) 33vw, (min-width:640px) 50vw, 100vw" class="absolute inset-0 -z-20 h-full w-full object-cover transition-transform duration-700 group-hover:scale-105" />
                    <div class="absolute inset-0 -z-10 bg-gradient-to-t from-brand-dark/95 via-brand-dark/45 to-transparent" aria-hidden="true"></div>
                    <div class="p-6 pt-24">
                        <h3 class="!text-3xl !text-white">{{ $e->title }}</h3>
                        <p class="mt-2 text-sm">{{ $e->subtitle }}</p>
                        <dl class="mt-4 grid grid-cols-3 gap-3 border-t border-white/30 pt-3 text-xs">
                            @foreach($e->meta ?? [] as $row)
                                <div><dt class="font-display text-[10px] font-semibold uppercase tracking-[0.2em] text-white/70">{{ $row['label'] }}</dt>
                                    <dd class="mt-1 font-display font-bold uppercase tracking-wide">@if(strcasecmp($row['label'], 'Reviews') === 0)<span class="inline-flex items-center gap-1"><x-icon name="star-fill" class="h-3.5 w-3.5 text-highlight" />{{ $row['value'] }}</span>@else{{ $row['value'] }}@endif</dd></div>
                            @endforeach
                        </dl>
                        <button type="button" class="mt-4 inline-flex items-center gap-2 border-b border-highlight pb-0.5 font-display text-xs font-bold uppercase tracking-wider hover:text-highlight" data-enquiry data-topic="I am interested in: {{ ($e->title) }}.">Get quote <x-icon name="arrow-right" class="h-3.5 w-3.5" /></button>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@include('partials.home-why')

@include('partials.home-how')

@include('partials.home-planner')

@include('partials.home-testimonials')

{{-- ============ GALLERY ("Beyond the postcard") ============ --}}
@if($gallery->isNotEmpty())
<section class="section cv-auto" aria-labelledby="gallery-title">
    <div class="container-x">
        <div class="mb-10 grid items-end gap-6 md:grid-cols-2">
            <div><p class="eyebrow">{{ $page->text('gallery_eyebrow', 'A Visual Journey') }}</p><h2 id="gallery-title">{{ $page->text('gallery_title', 'Beyond The Postcard') }}</h2></div>
            <div>
                <p class="text-lg text-brand">{{ $page->text('gallery_text') }}</p>
                <a href="{{ route('packages.index') }}" class="btn-link mt-4">Browse all journeys <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a>
            </div>
        </div>
        <ul class="m-carousel grid grid-cols-2 gap-3 md:grid-cols-12">
            @foreach($gallery as $k => $g)
                @php($span = [0 => 'md:col-span-3', 1 => 'md:col-span-3', 2 => 'md:col-span-6', 3 => 'md:col-span-6', 4 => 'md:col-span-3', 5 => 'md:col-span-3'][$k % 6])
                @php($pk = $galleryPackages[$g->id] ?? collect())
                <li class="group relative isolate h-56 overflow-hidden text-white on-dark outline-offset-[-3px] sm:h-72 md:h-96 {{ $span }} {{ in_array($k % 6, [2, 3]) ? 'col-span-2' : '' }}" @if($pk->isNotEmpty()) tabindex="0" @endif>
                    <x-picture :src="$g->image" :alt="$g->image_alt ?: $g->title" sizes="(min-width:768px) 40vw, 50vw" class="absolute inset-0 -z-20 h-full w-full object-cover transition-transform duration-700 group-hover:scale-105 group-focus-within:scale-105" />
                    <div class="absolute inset-0 -z-10 bg-gradient-to-t from-brand-dark/90 via-brand-dark/10 to-brand-dark/25 transition-colors duration-300 {{ $pk->isNotEmpty() ? 'group-hover:bg-brand-dark/90 group-focus-within:bg-brand-dark/90' : '' }}" aria-hidden="true"></div>
                    <span class="pointer-events-none absolute inset-3 border border-accent/0 transition-colors duration-300 group-hover:border-accent/70 group-focus-within:border-accent/70" aria-hidden="true"></span>
                    <span class="absolute left-5 top-5 font-serif text-lg text-white/80 sm:left-6 sm:top-6" aria-hidden="true">{{ sprintf('%02d', $k + 1) }}</span>
                    @if($pk->isNotEmpty())
                        <span class="absolute right-4 top-4 inline-flex items-center gap-2 bg-accent px-3 py-1.5 font-display text-[11px] font-semibold uppercase tracking-wider text-brand-dark transition-opacity group-hover:opacity-0 group-focus-within:opacity-0 sm:right-5 sm:top-5">{{ $pk->count() }} {{ \Illuminate\Support\Str::plural('journey', $pk->count()) }} <x-icon name="arrow-right" class="h-3 w-3" /></span>
                    @endif
                    <div class="absolute inset-x-0 bottom-0 p-5 sm:p-6">
                        <p class="font-serif text-xl font-semibold sm:text-2xl">{{ $g->title }}</p>
                        <span class="mt-2 block h-0.5 w-10 bg-accent transition-all duration-500 group-hover:w-24 group-focus-within:w-24" aria-hidden="true"></span>
                        @if($pk->isNotEmpty())
                            {{-- hover / keyboard focus / tap: the packages that match this tile (first 4; the badge shows the real total) --}}
                            <div class="invisible max-h-0 overflow-hidden opacity-0 transition-all duration-300 group-hover:visible group-hover:mt-3 group-hover:max-h-64 group-hover:opacity-100 group-focus-within:visible group-focus-within:mt-3 group-focus-within:max-h-64 group-focus-within:opacity-100">
                                <ul class="divide-y divide-white/15 text-sm">
                                    @foreach($pk->take(4) as $p)
                                        <li><a href="{{ route('packages.show', $p->slug) }}" class="flex items-start justify-between gap-3 py-1.5 leading-snug hover:text-accent"><span class="line-clamp-2">{{ $p->title }}</span><span class="shrink-0 text-right text-xs text-white/75">{{ $p->days() }} days @if($p->priceLabel())<span class="block font-semibold text-accent">{{ $p->priceLabel() }}</span>@endif</span></a></li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('packages.index') }}" class="btn-link mt-2 !text-white">All {{ $pk->count() }} {{ \Illuminate\Support\Str::plural('journey', $pk->count()) }} <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a>
                            </div>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif

{{-- ============ OUR STORY (stats) ============ --}}
@if($stats->isNotEmpty())
<section class="section relative isolate overflow-hidden bg-slate text-white on-dark cv-auto" aria-labelledby="story-title">
    {{-- decorative photo under a navy wash --}}
    <x-picture src="img/gbt-gal-medieval.webp" alt="" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover opacity-60" />
    <div class="absolute inset-0 -z-10 bg-gradient-to-b from-brand-dark/65 via-slate/55 to-brand-dark/75" aria-hidden="true"></div>
    <div class="container-x">
        <div class="mx-auto max-w-3xl text-center">
            <p class="eyebrow justify-center">{{ $page->text('story_eyebrow', 'Our Story') }}</p>
            <h2 id="story-title" class="!text-white">{{ $page->text('story_title', 'A Legacy Of British Journeys') }}</h2>
            <p class="mt-5 text-lg leading-relaxed">{{ $page->text('story_text') }}</p>
        </div>
        <ul class="mx-auto mt-10 grid max-w-5xl grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
            @foreach($stats as $s)
                <li class="group flex flex-col items-center border border-white/20 bg-brand-dark/55 px-3 py-7 text-center shadow-card backdrop-blur-sm transition duration-300 hover:-translate-y-1 hover:border-accent/70 hover:bg-brand-dark/70 sm:px-5 sm:py-9">
                    <p class="font-serif text-5xl leading-none text-white sm:text-6xl" @if(preg_match('/^\d+\+?$/', trim($s->value))) data-count="{{ (int) $s->value }}" data-suffix="{{ str_ends_with(trim($s->value), '+') ? '+' : '' }}" @endif>{{ $s->value }}</p>
                    <span class="mt-4 block h-px w-10 bg-accent transition-all duration-500 group-hover:w-20" aria-hidden="true"></span>
                    <p class="mt-4 font-display text-xs font-semibold uppercase tracking-[0.14em] sm:text-[13px]">{{ $s->title }}</p>
                    <p class="mt-1 text-sm text-white/75">{{ $s->subtitle }}</p>
                </li>
            @endforeach
        </ul>
        <div class="mx-auto mt-10 max-w-5xl border-t border-white/25 pt-10 text-center">
            <button type="button" class="btn btn-primary btn-lg" data-enquiry>Request My Free Quote <x-icon name="arrow-right" class="h-4 w-4" /></button>
        </div>
    </div>
</section>
@endif

{{-- ============ PARTNERS ============ --}}
@if($partners->isNotEmpty())
<section class="section bg-brand text-white on-dark cv-auto" aria-labelledby="partners-title">
    <div class="container-x grid items-center gap-10 lg:grid-cols-[1fr_1.6fr]">
        <div class="lg:border-r lg:border-white/15 lg:pr-10">
            <p class="eyebrow">{{ $page->text('partners_eyebrow', 'Our Trusted Global Travel Partners') }}</p>
            <h2 id="partners-title" class="!text-white">{{ $page->text('partners_title', 'Our Partners') }}</h2>
            <p class="mt-4 text-lg">{{ $page->text('partners_text') }}</p>
        </div>
        <div class="marquee overflow-hidden" aria-label="Partner brands">
            <div class="marquee-track items-center">
                @foreach([1, 2] as $copy)
                    <ul class="flex shrink-0 items-center gap-14 pr-14" @if($copy === 2) aria-hidden="true" @endif>
                        @foreach($partners as $pt)
                            <li><x-picture :src="$pt->image" :alt="$copy === 1 ? $pt->title : ''" sizes="180px" class="h-12 w-auto max-w-none" /></li>
                        @endforeach
                    </ul>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

{{-- ============ FAQ (also published as FAQPage structured data) ============ --}}
@if($faqs->isNotEmpty())
<section class="section cv-auto" aria-labelledby="faq-title">
    <div class="container-x max-w-3xl">
        <x-section-heading id="faq-title" :eyebrow="$page->text('faq_eyebrow', 'FAQ')" :title="$page->text('faq_title', 'Frequently Asked Questions')" />
        @foreach($faqs as $faq)
            <x-faq-item :question="$faq->question">{{ $faq->answer }}</x-faq-item>
        @endforeach
        <p class="mt-8 text-center"><a href="{{ route('faqs') }}" class="btn-link">See all FAQs <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a></p>
    </div>
</section>
@endif
@endsection
