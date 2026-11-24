@extends('layouts.app')

@php
    // "Title | text | icon | value | label" style lines from the admin (Pages > Home)
    $lines = fn ($key, $n = 2) => collect(explode("\n", $page->text($key)))->map(fn ($l) => trim($l))->filter()->map(fn ($l) => array_pad(array_map('trim', explode('|', $l, $n)), $n, ''))->all();
    $strip = collect(explode("\n", $page->text('hero_places')))->map(fn ($l) => trim($l))->filter()->values();
@endphp

@section('no_header', '1')

@section('content')
{{-- ============ HERO (header overlays the photo, as on the live site) ============ --}}
<section class="relative isolate overflow-hidden bg-brand-dark text-white on-dark" aria-labelledby="hero-title">
    <x-picture src="img/gbt-hero.webp" alt="Stonehenge at sunrise across open English grassland" :eager="true" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover" />
    <div class="absolute inset-0 -z-10 bg-gradient-to-b from-brand-dark/65 via-brand/35 to-brand-dark/75" aria-hidden="true"></div>
    @include('partials.header', ['overlay' => true])

    <div class="container-x grid items-center gap-10 pb-14 pt-32 lg:grid-cols-[1.05fr_0.95fr] lg:gap-14 lg:pb-20 lg:pt-40">
        <div class="text-center lg:text-left">
            <h1 id="hero-title" class="!text-white">{{ $page->text('hero_title', 'Uncover The Timeless') }} <span class="hero-em">{{ $page->text('hero_title_em', 'Spirit Of Britain') }}</span></h1>
            <p class="mx-auto mt-8 max-w-xl text-lg leading-relaxed text-white/95 lg:mx-0 lg:text-xl">{{ $page->text('hero_subtitle') }}</p>
            <ul class="mt-8 flex flex-wrap justify-center gap-x-6 gap-y-3 text-sm font-semibold lg:justify-start">
                @foreach(['badge_1' => 'check', 'badge_2' => 'lock', 'badge_3' => 'headset'] as $k => $icon)
                    <li class="flex items-center gap-2"><x-icon :name="$icon" class="h-5 w-5 text-highlight" /> {{ $page->text($k) }}</li>
                @endforeach
            </ul>
        </div>
        <div><x-quiz-card :steps="$quizSteps" /></div>
    </div>

    {{-- Google rating + scrolling place names --}}
    <div class="border-y border-accent/40 bg-brand-dark/85">
        <div class="container-x flex flex-col items-center gap-3 py-4 md:flex-row md:gap-8">
            <p class="flex shrink-0 items-center gap-3 text-sm">
                <x-icon name="google" class="h-5 w-5" /><span class="font-semibold">Google</span>
                <span class="h-5 w-px bg-white/30" aria-hidden="true"></span>
                <span class="flex text-highlight" role="img" aria-label="5 stars">@for($i = 0; $i < 5; $i++)<x-icon name="star-fill" class="h-4 w-4" />@endfor</span>
                <span><strong>{{ setting('rating_score', '4.9/5') }}</strong> <span class="text-white/85">Traveler Rating</span></span>
            </p>
            <div class="marquee min-w-0 flex-1 overflow-hidden border-white/20 md:border-l md:pl-8" aria-label="Places we cover">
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

{{-- ============ SIGNATURE JOURNEYS (package cards, paginated) ============ --}}
<section id="journeys" class="section" aria-labelledby="journeys-title">
    <div class="container-x">
        <x-section-heading id="journeys-title" :eyebrow="$page->text('journeys_eyebrow', 'Signature Journeys')" :title="$page->text('journeys_title', 'Journeys Worth The Crossing')" :subtitle="$page->text('journeys_text')" />
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($packages as $p)<x-package-card :package="$p" />@endforeach
        </div>
        {{ $packages->links('partials.pagination') }}
    </div>
</section>

{{-- ============ DESTINATIONS ============ --}}
<section class="section bg-surface cv-auto" aria-labelledby="dest-title">
    <div class="container-x">
        <div class="mb-10 flex flex-wrap items-end justify-between gap-6">
            <div class="max-w-2xl">
                <p class="eyebrow">{{ $page->text('dest_eyebrow', 'The British Isles') }}</p>
                <h2 id="dest-title">{{ $page->text('dest_title', 'A Land Of Timeless Charm.') }}</h2>
                <p class="mt-4 text-lg text-brand">{{ $page->text('dest_text') }}</p>
            </div>
            <x-button :href="route('destinations.index')" size="lg">View All Destinations</x-button>
        </div>
        <div class="grid gap-3 md:grid-cols-2">
            @foreach($destinations as $d)
                <a href="{{ route('destinations.show', $d->slug) }}" class="group relative isolate flex min-h-[460px] flex-col justify-between overflow-hidden text-white on-dark md:min-h-[560px]">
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
        <div class="grid gap-3 md:grid-cols-3">
            @foreach($tourTypes as $t)
                <article class="group relative isolate flex min-h-[460px] flex-col justify-end overflow-hidden text-white on-dark">
                    <x-picture :src="$t->image ?: 'img/gbt-hero.webp'" :alt="$t->image_alt ?: $t->name" sizes="(min-width:768px) 33vw, 100vw" class="absolute inset-0 -z-20 h-full w-full object-cover transition-transform duration-700 group-hover:scale-105" />
                    <div class="absolute inset-0 -z-10 bg-gradient-to-t from-brand-dark/95 via-brand-dark/50 to-transparent" aria-hidden="true"></div>
                    <div class="p-6 pt-24">
                        <h3 class="!text-4xl !text-white"><a href="{{ route('tours.show', $t->slug) }}" class="hover:text-highlight">{{ $t->name }}</a></h3>
                        <p class="mt-2 text-sm">{{ $t->short_description }}</p>
                        <div class="mt-5 flex flex-wrap gap-3">
                            <button type="button" class="btn btn-primary !px-4 !py-2.5 !text-[12px]" data-enquiry data-topic="I am interested in a {{ $t->name }} tour.">Get a Quote</button>
                            <button type="button" class="btn btn-outline-light !px-4 !py-2.5 !text-[12px]" data-enquiry data-topic="I have a question about {{ $t->name }} tours: ">Ask Us a Question</button>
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
            <div>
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
            {{-- detail card --}}
            <div>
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
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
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

{{-- ============ WHY CHOOSE US ============ --}}
<section class="section bg-cream" aria-labelledby="why-title">
    <div class="container-x">
        <x-section-heading id="why-title" :eyebrow="$page->text('why_eyebrow', 'Our Difference')" :title="$page->text('why_title', 'Why Choose Britain Trips')" :subtitle="$page->text('why_text')" />
        <ul class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($lines('why_items', 5) as [$title, $text, $icon, $stat, $label])
                <li class="flex flex-col bg-brand-soft p-7 text-white on-dark">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-white/10 text-accent"><x-icon :name="$icon ?: 'compass'" class="h-7 w-7" /></span>
                    <h3 class="mt-6 !text-[28px] !text-white">{{ $title }}</h3>
                    <p class="mt-3 flex-1 text-sm leading-relaxed text-white/90">{{ $text }}</p>
                    @if($stat)<p class="mt-5 flex items-baseline gap-2 border-t border-white/20 pt-4"><span class="font-serif text-3xl text-accent">{{ $stat }}</span><span class="text-sm">{{ $label }}</span></p>@endif
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- ============ HOW IT WORKS ============ --}}
<section class="section" aria-labelledby="how-title">
    <div class="container-x">
        <div class="mb-12 flex flex-wrap items-end justify-between gap-6">
            <div class="max-w-2xl">
                <p class="eyebrow">{{ $page->text('how_eyebrow', 'How It Works') }}</p>
                <h2 id="how-title">{{ $page->text('how_title', 'Your Britain Journey Starts Here') }}</h2>
                <p class="mt-4 text-lg text-brand">{{ $page->text('how_text') }}</p>
            </div>
            <a href="#quiz" class="btn btn-primary btn-lg">Plan My Journey</a>
        </div>
        <ol class="grid gap-10 md:grid-cols-3 md:gap-0">
            @foreach($lines('how_items') as $i => [$title, $text])
                <li class="md:px-8 md:first:pl-0 md:last:pr-0 {{ $i ? 'md:border-l md:border-accent/60' : '' }}">
                    <span class="font-serif text-6xl text-accent-ink" aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span>
                    <h3 class="mt-4">{{ $title }}</h3><p class="mt-2">{{ $text }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- ============ TESTIMONIALS (navy slider) ============ --}}
@if($testimonials->isNotEmpty())
<section class="bg-brand py-20 text-center text-white on-dark sm:py-24 cv-auto" aria-label="Traveller reviews"
         x-data="{ i: 0, n: {{ $testimonials->count() }}, timer: null }"
         x-init="if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) timer = setInterval(() => i = (i + 1) % n, 8000)" @focusin="clearInterval(timer)">
    <div class="container-x max-w-4xl">
        <p class="inline-flex items-center gap-3 text-sm"><x-icon name="google" class="h-5 w-5" /><span class="font-semibold">Google</span><span class="h-5 w-px bg-white/30" aria-hidden="true"></span>
            <span class="flex text-highlight" role="img" aria-label="5 stars">@for($k = 0; $k < 5; $k++)<x-icon name="star-fill" class="h-4 w-4" />@endfor</span>
            <span><strong>{{ setting('rating_score', '4.9/5') }}</strong> Traveler Rating</span></p>
        <div class="relative mt-10 min-h-[17rem] sm:min-h-[14rem]" aria-live="polite">
            @foreach($testimonials as $k => $t)
                <figure x-show="i === {{ $k }}" @if($k) x-cloak @endif class="fade-up">
                    <blockquote class="font-serif text-3xl italic leading-snug sm:text-4xl">&ldquo;{{ $t->quote }}&rdquo;</blockquote>
                    <figcaption class="mt-8"><span class="font-serif text-xl font-semibold">{{ $t->name }}</span>@if($t->location)<span class="mt-1 block text-sm">{{ $t->location }}</span>@endif</figcaption>
                </figure>
            @endforeach
        </div>
        <div class="mt-6 flex justify-center gap-2" role="group" aria-label="Choose a review">
            @foreach($testimonials as $k => $t)
                <button type="button" class="flex h-6 w-6 items-center justify-center" @click="i = {{ $k }}; clearInterval(timer)" :aria-current="i === {{ $k }} ? 'true' : 'false'" aria-label="Review {{ $k + 1 }}">
                    <span class="h-3 w-3 rounded-full transition" :class="i === {{ $k }} ? 'bg-accent' : 'bg-white/30'"></span></button>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============ GALLERY ("Beyond the postcard") ============ --}}
@if($gallery->isNotEmpty())
<section class="section cv-auto" aria-labelledby="gallery-title">
    <div class="container-x">
        <div class="mb-10 grid items-end gap-6 md:grid-cols-2">
            <div><p class="eyebrow">{{ $page->text('gallery_eyebrow', 'A Visual Journey') }}</p><h2 id="gallery-title">{{ $page->text('gallery_title', 'Beyond The Postcard') }}</h2></div>
            <p class="text-lg text-brand">{{ $page->text('gallery_text') }}</p>
        </div>
        <ul class="grid grid-cols-2 gap-3 md:grid-cols-12">
            @foreach($gallery as $k => $g)
                @php($span = [0 => 'md:col-span-3', 1 => 'md:col-span-3', 2 => 'md:col-span-6', 3 => 'md:col-span-6', 4 => 'md:col-span-3', 5 => 'md:col-span-3'][$k % 6])
                <li class="group relative isolate h-56 overflow-hidden text-white on-dark sm:h-72 md:h-96 {{ $span }} {{ in_array($k % 6, [2, 3]) ? 'col-span-2' : '' }}">
                    <x-picture :src="$g->image" :alt="$g->image_alt ?: $g->title" sizes="(min-width:768px) 40vw, 50vw" class="absolute inset-0 -z-20 h-full w-full object-cover transition-transform duration-700 group-hover:scale-105" />
                    <div class="absolute inset-0 -z-10 bg-gradient-to-t from-brand-dark/85 via-transparent to-transparent" aria-hidden="true"></div>
                    <p class="absolute bottom-0 left-0 p-5 font-serif text-xl font-semibold sm:text-2xl">{{ $g->title }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif

{{-- ============ OUR STORY (stats) ============ --}}
@if($stats->isNotEmpty())
<section class="section bg-slate text-white on-dark cv-auto" aria-labelledby="story-title">
    <div class="container-x grid items-center gap-12 lg:grid-cols-2">
        <div>
            <p class="eyebrow">{{ $page->text('story_eyebrow', 'Our Story') }}</p>
            <h2 id="story-title" class="!text-white">{{ $page->text('story_title', 'A Legacy Of British Journeys') }}</h2>
            <p class="mt-5 max-w-lg text-lg leading-relaxed">{{ $page->text('story_text') }}</p>
            <p class="mt-8"><button type="button" class="btn btn-primary btn-lg" data-enquiry>Request My Free Quote</button></p>
        </div>
        <ul class="border-t border-accent/50">
            @foreach($stats as $s)
                <li class="flex items-center gap-4 border-b border-accent/50 py-5">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-accent text-accent"><x-icon :name="$s->icon ?: 'compass'" class="h-5 w-5" /></span>
                    <div class="flex-1"><p class="font-medium">{{ $s->title }}</p><p class="text-sm text-white/75">{{ $s->subtitle }}</p></div>
                    <p class="font-serif text-5xl">{{ $s->value }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif

{{-- ============ PARTNERS ============ --}}
@if($partners->isNotEmpty())
<section class="bg-brand py-16 text-white on-dark cv-auto" aria-labelledby="partners-title">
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
