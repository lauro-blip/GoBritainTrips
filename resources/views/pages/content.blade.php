@extends('layouts.app')

@php
    $hubs = collect($cp->groups ?? []);
    $isTeam = $cp->slug === 'meet-our-team';
    $title = fn ($c) => $children->get($c['href'] ?? '')?->name ?? \Illuminate\Support\Str::title(mb_strtolower($c['title']));
    $tw = preg_split('/\s+/', trim($cp->title));
    $em = count($tw) <= 2 ? 1 : (count($tw) <= 5 ? 2 : 3);
    $titlePlain = count($tw) > 1 ? implode(' ', array_slice($tw, 0, -$em)) : '';
    $titleEm = implode(' ', array_slice($tw, -$em));
    $quoteTopic = 'I am interested in '.$cp->name.'.';
@endphp

@section('content')
{{-- ============ HERO: photo, eyebrow, H1, intro + the quiz card (same layout as the live inner pages) ============ --}}
<section class="relative isolate overflow-hidden bg-brand-dark text-white on-dark" aria-labelledby="page-title">
    <x-picture :src="$cp->hero_image ?: 'img/gbt-hero.webp'" :alt="$cp->hero_alt ?: $cp->name" :eager="true" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover" />
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-brand-dark/90 via-brand-dark/65 to-brand-dark/30" aria-hidden="true"></div>
    <div class="container-x grid items-center gap-6 py-[45px] md:py-[90px] lg:grid-cols-2 lg:gap-10">
        <div class="hero-copy text-center lg:text-left">
            @if($cp->eyebrow)<p class="eyebrow !text-white">{{ $cp->eyebrow }}</p>@endif
            <h1 id="page-title" class="!text-white">@if($titlePlain){{ $titlePlain }} @endif<span class="hero-em">{{ $titleEm }}</span></h1>
            @if($cp->text)<p class="mx-auto mt-6 hidden max-w-xl text-lg lg:mx-0 leading-relaxed text-white/95 md:block">{{ $cp->text }}</p>@endif
            <p class="mt-8 hidden items-center gap-3 text-sm md:inline-flex">
                <x-icon name="google" class="h-5 w-5" /><span class="h-5 w-px bg-white/30" aria-hidden="true"></span>
                <span class="flex text-highlight" role="img" aria-label="5 stars">@for($i = 0; $i < 5; $i++)<x-icon name="star-fill" class="h-4 w-4" />@endfor</span>
                <span><strong>{{ setting('rating_score', '4.9/5') }}</strong> Traveler Rating</span>
            </p>
        </div>
        <div><x-quiz-card :steps="$quizSteps" /></div>
    </div>
</section>

{{-- ============ SPLIT: photo + heading + bullets + CTA ============ --}}
@if($cp->split)
<section class="section" aria-labelledby="split-title">
    <div class="container-x grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
        @if(! empty($cp->split['image']))
            <x-picture :src="$cp->split['image']" :alt="$cp->name" sizes="(min-width:1024px) 50vw, 100vw" class="aspect-[4/3] w-full object-cover" />
        @endif
        <div class="{{ empty($cp->split['image']) ? 'lg:col-span-2 mx-auto max-w-3xl text-center' : '' }}">
            <p class="eyebrow">{{ $cp->split['eyebrow'] ?? '' }}</p>
            <h2 id="split-title">{{ $cp->split['heading'] ?? '' }}</h2>
            <p class="mt-5 text-lg leading-relaxed">{{ $cp->split['text'] ?? '' }}</p>
            @if(! empty($cp->split['bullets']))
                <ul class="mt-6 space-y-3">
                    @foreach($cp->split['bullets'] as $b)
                        <li class="flex gap-3"><x-icon name="check" class="mt-0.5 h-5 w-5 shrink-0 text-success" /><span>{{ $b }}</span></li>
                    @endforeach
                </ul>
            @endif
            @unless($isTeam)
            <button type="button" class="btn btn-primary btn-lg mt-8" data-enquiry data-topic="{{ $quoteTopic }}">Plan My Journey</button>
            @endunless
        </div>
    </div>
</section>
@endif

{{-- ============ CURATED PACKAGES ============ --}}
@if($cp->packages_block)
<section class="section bg-surface cv-auto" aria-labelledby="pk-title">
    <div class="container-x">
        <x-section-heading id="pk-title" :eyebrow="$cp->packages_block['eyebrow'] ?? null" :title="$cp->packages_block['heading'] ?? 'Curated journeys'" :subtitle="$cp->packages_block['text'] ?? null" />
        @if($packages->isEmpty())
            <div class="mx-auto max-w-xl bg-white p-8 text-center shadow-card">
                <p class="font-serif text-2xl text-brand">New {{ $cp->name }} journeys are being added.</p>
                <p class="mt-3">Tell us what you have in mind and we will plan it for you.</p>
                <button type="button" class="btn btn-primary mt-6" data-enquiry data-topic="{{ $quoteTopic }}">Request a quote</button>
            </div>
        @else
            <p class="mb-5 text-sm">Showing 1&ndash;{{ $packages->count() }} of {{ $packages->count() }} {{ \Illuminate\Support\Str::plural('package', $packages->count()) }}</p>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">@foreach($packages as $p)<x-package-card :package="$p" />@endforeach</div>
        @endif
    </div>
</section>
@endif

{{-- ============ HUB CARD GROUPS ============ --}}
@foreach($hubs as $gi => $g)
<section class="section cv-auto {{ $loop->odd ? '' : 'bg-surface' }}" aria-labelledby="grp-{{ $gi }}">
    <div class="container-x">
        <div class="mb-10 flex flex-wrap items-end justify-between gap-6">
            <div class="max-w-3xl">
                @if(! empty($g['eyebrow']))<p class="eyebrow">{{ $g['eyebrow'] }}</p>@endif
                <h2 id="grp-{{ $gi }}">{{ $g['heading'] ?? '' }}</h2>
                @if(! empty($g['text']))<p class="mt-4 text-lg">{{ $g['text'] }}</p>@endif
            </div>
            <button type="button" class="btn btn-primary" data-enquiry data-topic="{{ $quoteTopic }}">Request a quote</button>
        </div>

        @if(($g['type'] ?? '') === 'cities')
            <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($g['cards'] as $c)
                    @php($child = $children->get($c['href'] ?? ''))
                    <li>
                        <a href="{{ url('/'.($c['href'] ?? '')) }}" class="group relative isolate flex min-h-[280px] flex-col justify-end overflow-hidden p-6 text-white on-dark">
                            <x-picture :src="$child?->tile() ?: 'img/gbt-hero.webp'" alt="" sizes="(min-width:1024px) 25vw, (min-width:640px) 50vw, 100vw" class="absolute inset-0 -z-20 h-full w-full object-cover transition-transform duration-700 group-hover:scale-105" />
                            <span class="absolute inset-0 -z-10 bg-gradient-to-t from-brand-dark/90 via-brand-dark/30 to-transparent" aria-hidden="true"></span>
                            <h3 class="!text-2xl !text-white">{{ $title($c) }}</h3>
                            <p class="mt-1 text-sm text-white/90">{{ $c['blurb'] }}</p>
                            <span class="mt-3 inline-flex items-center gap-2 font-display text-xs font-semibold uppercase tracking-wider">Discover <x-icon name="arrow-right" class="h-4 w-4" /></span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @else
            <ul class="grid gap-6 sm:grid-cols-2 sm:gap-y-0 lg:grid-cols-3">
                @foreach($g['cards'] as $c)
                    @php($child = $children->get($c['href'] ?? ''))
                    <li class="flex flex-col bg-brand text-white on-dark max-sm:mb-0 sm:mb-6 sm:row-span-3 sm:grid sm:grid-rows-subgrid sm:gap-y-0">
                        <a href="{{ url('/'.($c['href'] ?? '')) }}" tabindex="-1" aria-hidden="true" class="block overflow-hidden">
                            <x-picture :src="($c['image'] ?? null) ?: ($child?->tile() ?: 'img/gbt-hero.webp')" :alt="$title($c)" sizes="(min-width:1024px) 33vw, (min-width:640px) 50vw, 100vw" class="aspect-[2/1] w-full object-cover transition-transform duration-500 hover:scale-105" />
                        </a>
                        <div class="px-7 pt-7">
                            <h3 class="!text-3xl !text-white"><a href="{{ url('/'.($c['href'] ?? '')) }}" class="hover:text-highlight">{{ $title($c) }}</a></h3>
                            @if(! empty($c['blurb']))<p class="mt-3 leading-relaxed text-white">{{ $c['blurb'] }}</p>@endif
                        </div>
                        <div class="flex flex-col justify-end px-7 pb-7">
                            <div class="mt-auto">
                                @if(! empty($c['meta']))
                                    <dl class="mt-6 border-t border-accent/50">
                                        @foreach($c['meta'] as [$k, $v])
                                            <div class="flex min-h-[3.25rem] items-center justify-between gap-4 border-b border-accent/50 py-2">
                                                <dt class="whitespace-nowrap font-display text-[11px] font-semibold uppercase tracking-[0.15em] text-accent">{{ $k }}</dt>
                                                <dd class="text-right font-display text-[11px] font-bold uppercase leading-snug tracking-[0.12em]">{{ $v }}</dd>
                                            </div>
                                        @endforeach
                                    </dl>
                                @endif
                                <div class="flex items-center justify-between gap-3 pt-6">
                                    <button type="button" class="btn btn-primary !px-5 !py-3 !text-[12px]" data-enquiry data-topic="I would like a quote for: {{ $title($c) }}">Get quote</button>
                                    <a href="{{ url('/'.($c['href'] ?? '')) }}" class="inline-flex items-center gap-2 font-display text-xs font-bold uppercase tracking-wider hover:text-highlight">More info<span class="sr-only"> about {{ $title($c) }}</span> <x-icon name="arrow-right" class="h-4 w-4" /></a>
                                </div>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
@endforeach

@unless($isTeam)
@include('partials.home-why')
@include('partials.home-how')
@include('partials.home-testimonials')
@endunless
@endsection
