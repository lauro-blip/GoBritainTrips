@extends('layouts.app')

{{-- Single package, laid out like the live site: hero (title + quiz), facts strip, "Package Itinerary" intro, tabs, How It Works, reviews, CTA. --}}
@section('content')
@php
    $heroImage = $package->featured_image ?: 'img/gbt-hero.webp';
    $facts = array_filter([
        ['icon' => 'clock', 'label' => 'Duration', 'value' => $package->days().' days'],
        ['icon' => 'tag', 'label' => 'Price', 'value' => $package->priceLabel() ?: 'On request', 'was' => $package->priceWasLabel()],
        $package->people_going ? ['icon' => 'users', 'label' => 'People going', 'value' => number_format($package->people_going)] : null,
    ]);
    $tabs = array_filter([
        'itinerary' => ! empty($package->itinerary) ? 'Itinerary Details' : null,
        'highlights' => (! empty($package->tour_highlights) || ! empty($package->highlights)) ? 'Tour Highlights' : null,
        'overnights' => filled($package->overnights) ? 'Overnights' : null,
        'includes' => (filled($package->includes_html) || ! empty($package->inclusions) || ! empty($package->exclusions)) ? 'Package Includes' : null,
        'map' => filled($package->map_image) ? 'Map' : null,
    ]);
    // Seeded descriptions repeat the summary (in Title Case): only show a description that actually says something else.
    $plain = fn ($t) => mb_strtolower(preg_replace('/[^\pL\pN]+/u', '', html_entity_decode(strip_tags((string) $t))));
    $showDescription = $plain($package->description) !== '' && $plain($package->description) !== $plain($package->summary);
    $stops = array_filter(array_map('trim', explode('>', (string) $package->route)));
@endphp

<section class="relative isolate overflow-hidden section bg-brand-dark text-white on-dark" aria-labelledby="package-title">
    <x-picture :src="$heroImage" :alt="$package->featured_image_alt ?: $package->title" :eager="true" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover" />
    <div class="absolute inset-0 -z-10 bg-brand-dark/65" aria-hidden="true"></div>
    <div class="container-x grid items-center gap-8 lg:grid-cols-2">
        <h1 id="package-title" class="text-center !text-3xl !leading-tight !text-white sm:!text-4xl lg:text-left lg:!text-5xl">{{ $package->title }}</h1>
        <div id="enquire"><x-quiz-card :steps="$quizSteps" form-name="package_quote" :package="$package" /></div>
    </div>
</section>

<section class="section bg-cream" aria-label="Trip facts">
    <dl class="container-x grid divide-accent/40 text-center {{ count($facts) === 3 ? 'grid-cols-3' : 'grid-cols-2' }} divide-x">
        @foreach($facts as $fact)
            <div class="px-2">
                <x-icon :name="$fact['icon']" class="mx-auto h-9 w-9 text-brand sm:h-14 sm:w-14" />
                <dt class="mt-2 font-serif text-sm uppercase text-brand sm:text-2xl">{{ $fact['label'] }}</dt>
                <dd class="text-lg font-bold text-cta sm:text-3xl">{{ $fact['value'] }}</dd>
                @if(! empty($fact['was']))<dd class="text-xs text-ink sm:text-sm">from <s>{{ $fact['was'] }}</s></dd>@endif
            </div>
        @endforeach
    </dl>
</section>

<section class="cv-auto pt-[45px] md:pt-[90px]" aria-labelledby="pkg-itinerary-title">
    <div class="container-x max-w-5xl text-center">
        <h2 id="pkg-itinerary-title">Package Itinerary</h2>
        @if($package->summary)<p class="mt-4 text-lg leading-relaxed">{{ $package->summary }}</p>@endif
        @if($stops)
            <ol class="mt-6 flex flex-wrap items-center justify-center gap-x-2 gap-y-1 text-sm font-medium text-brand" aria-label="Route">
                @foreach($stops as $stop)<li class="flex items-center gap-2">{{ $stop }}@unless($loop->last)<span class="text-accent-ink" aria-hidden="true">&mdash; &bull;</span>@endunless</li>@endforeach
            </ol>
        @endif
        @if($showDescription)<div class="prose-content mt-6 text-left">{!! $package->description !!}</div>@endif
        <p class="mt-6 flex flex-wrap justify-center gap-3">
            <button type="button" class="btn btn-primary" data-enquiry data-topic="I would like a quote for: {{ $package->title }}" data-package="{{ $package->id }}">Get my free quote</button>
            <button type="button" class="link text-sm" data-enquiry data-package="{{ $package->id }}" data-topic="I have a question about: {{ $package->title }}">Ask us a question</button>
        </p>
    </div>
</section>

@if($tabs)
<div class="container-x py-[45px] md:py-[90px]" x-data="{ tab: '{{ array_key_first($tabs) }}' }">
    {{-- Tab bar from md; on phones each panel has its own bar (accordion). Without JavaScript every panel is shown. --}}
    <div class="mb-8 hidden gap-1 md:flex" role="tablist" aria-label="Trip details">
        @foreach($tabs as $key => $label)
            <button type="button" role="tab" id="tab-{{ $key }}" aria-controls="panel-{{ $key }}" :aria-selected="(tab === '{{ $key }}').toString()"
                    class="min-h-12 flex-1 px-3 text-sm font-semibold uppercase text-white" :class="tab === '{{ $key }}' ? 'bg-cta' : 'bg-success hover:bg-brand'" @click="tab = '{{ $key }}'">{{ $label }}</button>
        @endforeach
    </div>

    @foreach($tabs as $key => $label)
        <button type="button" class="mb-1 flex min-h-12 w-full items-center justify-between px-4 text-sm font-semibold uppercase text-white md:hidden"
                :class="tab === '{{ $key }}' ? 'bg-cta' : 'bg-success'" :aria-expanded="(tab === '{{ $key }}').toString()" aria-controls="panel-{{ $key }}" @click="tab = '{{ $key }}'">
            {{ $label }} <x-icon name="chevron-down" class="h-4 w-4" />
        </button>
        <section id="panel-{{ $key }}" aria-label="{{ $label }}" class="py-6 md:py-0 {{ $loop->first ? '' : 'max-md:mb-1' }}" :class="tab !== '{{ $key }}' && 'hidden'">
            <h3 class="mb-6 !text-3xl">{{ $label }}</h3>

            @if($key === 'itinerary')
                <ol class="ml-1 border-l-4 border-brand">
                    @foreach($package->itinerary as $day)
                        @php
                            $title = trim((string) preg_replace('/^day\s*\d+\s*[:.\-–]\s*/iu', '', $day['title'] ?? ''));
                            $photos = $package->day_images[$loop->index] ?? [];
                        @endphp
                        <li class="relative pb-10 pl-5 sm:pl-8">
                            <span class="mb-2 flex items-center gap-2 text-sm font-semibold text-brand"><span class="absolute left-0 top-2.5 h-px w-4 bg-ink sm:w-6" aria-hidden="true"></span>Day {{ $loop->iteration }}</span>
                            <div class="grid items-start gap-5 {{ $photos ? 'md:grid-cols-2 md:gap-10' : '' }}">
                                @if($photos)
                                    <div class="space-y-3">
                                        @foreach($photos as $photo)<x-picture :src="$photo" :alt="$title ?: $package->title" sizes="(min-width:768px) 40vw, 90vw" class="aspect-[3/2] w-full object-cover" />@endforeach
                                    </div>
                                @endif
                                <div>
                                    <h4 class="!font-sans !text-xl uppercase">{{ $title ?: 'Day '.$loop->iteration }}</h4>
                                    <p class="mt-3 whitespace-pre-line leading-relaxed">{{ $day['body'] ?? '' }}</p>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ol>
            @elseif($key === 'highlights')
                @if(! empty($package->tour_highlights))
                    @foreach($package->tour_highlights as $day)
                        <details class="group mb-2 border border-brand/15" @if($loop->first) open @endif>
                            <summary class="flex min-h-12 cursor-pointer list-none items-center justify-between gap-3 bg-surface px-4 py-2 font-semibold text-brand [&::-webkit-details-marker]:hidden">
                                <span>{{ $day['title'] ?? '' }}</span><x-icon name="chevron-down" class="h-5 w-5 shrink-0 transition-transform group-open:rotate-180" />
                            </summary>
                            <ul class="space-y-2 p-4">
                                @foreach(array_filter(array_map('trim', explode('•', $day['body'] ?? ''))) as $point)<li class="flex gap-2"><x-icon name="check" class="mt-0.5 h-5 w-5 shrink-0 text-success" /> {{ $point }}</li>@endforeach
                            </ul>
                        </details>
                    @endforeach
                @else
                    <ul class="grid gap-2 sm:grid-cols-2">@foreach($package->highlights as $h)<li class="flex gap-2"><x-icon name="check" class="mt-0.5 h-5 w-5 shrink-0 text-success" /> {{ $h }}</li>@endforeach</ul>
                @endif
            @elseif($key === 'overnights')
                <div class="prose-content">{!! $package->overnights !!}</div>
            @elseif($key === 'includes')
                @if(filled($package->includes_html))
                    <div class="prose-content">{!! $package->includes_html !!}</div>
                @endif
                <div class="grid gap-8 sm:grid-cols-2">
                    @if(blank($package->includes_html) && ! empty($package->inclusions))
                        <div><h4>Included</h4><ul class="mt-3 space-y-2">@foreach($package->inclusions as $i)<li class="flex gap-2"><x-icon name="check" class="mt-0.5 h-5 w-5 shrink-0 text-success" /> {{ $i }}</li>@endforeach</ul></div>
                    @endif
                    @if(! empty($package->exclusions))
                        <div><h4>Not included</h4><ul class="mt-3 space-y-2">@foreach($package->exclusions as $i)<li class="flex gap-2"><x-icon name="cross" class="mt-0.5 h-5 w-5 shrink-0 text-danger" /> {{ $i }}</li>@endforeach</ul></div>
                    @endif
                </div>
            @else
                <x-picture :src="$package->map_image" :alt="'Route map: '.$package->title" sizes="(min-width:768px) 765px, 95vw" class="mx-auto h-auto w-full max-w-3xl" />
            @endif
        </section>
    @endforeach
</div>
@endif

@if(! empty($package->faqs))
<section class="cv-auto container-x max-w-3xl pb-[45px] md:pb-[90px]" aria-labelledby="pfaq"><h2 id="pfaq" class="!text-3xl">Questions about this trip</h2>
    @foreach($package->faqs as $f)<x-faq-item :question="$f['question'] ?? ''">{{ $f['answer'] ?? '' }}</x-faq-item>@endforeach
</section>
@endif

@include('partials.home-how')
@include('partials.home-testimonials')

@if($related->isNotEmpty())
<section class="section cv-auto bg-surface"><div class="container-x">
    <x-section-heading title="You might also like" />
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">@foreach($related as $p)<x-package-card :package="$p" />@endforeach</div>
</div></section>
@endif
@endsection
