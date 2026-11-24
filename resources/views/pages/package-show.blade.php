@extends('layouts.app')

@section('content')
<x-page-hero :eyebrow="trim(($package->tourType?->name).' · '.($package->destination?->name), ' ·')" :title="$package->title" :image="$package->featured_image ?: 'img/gbt-hero.webp'" :alt="$package->featured_image_alt ?: $package->title">
    <dl class="mx-auto mt-8 grid max-w-xl grid-cols-3 border-y border-accent/50 py-4 text-center">
        <div><dt class="font-display text-[10px] font-semibold uppercase tracking-[0.2em] text-accent">Duration</dt><dd class="mt-1 font-serif text-3xl">{{ $package->days() }} <span class="text-base">days</span></dd></div>
        <div class="border-x border-accent/50"><dt class="font-display text-[10px] font-semibold uppercase tracking-[0.2em] text-accent">Price</dt><dd class="mt-1 font-serif text-3xl">{{ $package->priceLabel() ?: 'On request' }}</dd></div>
        <div><dt class="font-display text-[10px] font-semibold uppercase tracking-[0.2em] text-accent">People going</dt><dd class="mt-1 font-serif text-3xl">{{ $package->people_going ?: '–' }}</dd></div>
    </dl>
</x-page-hero>
<div class="bg-surface py-3"><div class="container-x">@include('partials.breadcrumbs', ['seo' => $seo])</div></div>

<div class="container-x grid gap-10 py-10 lg:grid-cols-[1fr_26rem]">
    <div class="min-w-0 space-y-10">
        @if($package->route)
            <section aria-label="Route"><p class="eyebrow">Package Itinerary</p>
                <p class="font-serif text-2xl text-brand">{{ str_replace('>', ' → ', $package->route) }}</p></section>
        @endif

        @if($package->images->isNotEmpty())
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                @foreach($package->images as $img)
                    <x-picture :src="$img->path" :alt="$img->alt" sizes="(min-width:640px) 20vw, 50vw" class="aspect-[3/2] w-full object-cover" />
                @endforeach
            </div>
        @endif

        @if($package->summary)<p class="text-xl font-medium text-brand">{{ $package->summary }}</p>@endif
        @if($package->description)<div class="prose-content">{!! $package->description !!}</div>@endif

        @if(! empty($package->highlights))
            <section aria-labelledby="highlights"><h2 id="highlights" class="!text-3xl">Highlights</h2>
                <ul class="mt-4 grid gap-2 sm:grid-cols-2">
                    @foreach($package->highlights as $h)<li class="flex gap-2"><x-icon name="check" class="mt-0.5 h-5 w-5 shrink-0 text-success" /> {{ $h }}</li>@endforeach
                </ul>
            </section>
        @endif

        @if(! empty($package->itinerary))
            <section aria-labelledby="itinerary"><h2 id="itinerary" class="!text-3xl">Day-by-day itinerary</h2>
                <div class="mt-4">
                    @foreach($package->itinerary as $day)
                        <details class="group border-b border-brand/15 py-3" @if($loop->first) open @endif>
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-3 font-semibold text-brand [&::-webkit-details-marker]:hidden">
                                <span>{{ $day['title'] ?? 'Day '.$loop->iteration }}</span>
                                <x-icon name="chevron-down" class="h-5 w-5 transition-transform group-open:rotate-180" />
                            </summary>
                            <p class="mt-2">{{ $day['body'] ?? '' }}</p>
                        </details>
                    @endforeach
                </div>
            </section>
        @endif

        @if(! empty($package->inclusions) || ! empty($package->exclusions))
            <section class="grid gap-8 sm:grid-cols-2" aria-label="What is included">
                <div><h2 class="!text-2xl">Included</h2><ul class="mt-3 space-y-2">@foreach($package->inclusions ?? [] as $i)<li class="flex gap-2"><x-icon name="check" class="mt-0.5 h-5 w-5 shrink-0 text-success" /> {{ $i }}</li>@endforeach</ul></div>
                <div><h2 class="!text-2xl">Not included</h2><ul class="mt-3 space-y-2">@foreach($package->exclusions ?? [] as $i)<li class="flex gap-2"><x-icon name="cross" class="mt-0.5 h-5 w-5 shrink-0 text-danger" /> {{ $i }}</li>@endforeach</ul></div>
            </section>
        @endif

        @if(! empty($package->faqs))
            <section aria-labelledby="pfaq"><h2 id="pfaq" class="!text-3xl">Questions about this trip</h2>
                @foreach($package->faqs as $f)<x-faq-item :question="$f['question'] ?? ''">{{ $f['answer'] ?? '' }}</x-faq-item>@endforeach
            </section>
        @endif
    </div>

    {{-- Quote / question forms: both send this package's ID and name with the enquiry --}}
    <aside class="lg:sticky lg:top-24 lg:self-start" aria-label="Enquire about this trip" id="enquire">
        <div class="border-4 border-highlight bg-white p-5 shadow-card sm:p-6" x-data="{ tab: 'quote' }">
            <div class="mb-4 grid grid-cols-2 bg-surface-alt p-1 text-sm font-semibold" role="tablist">
                <button type="button" role="tab" :aria-selected="tab === 'quote'" class="min-h-11" :class="tab === 'quote' ? 'bg-white text-brand shadow' : 'text-ink'" @click="tab = 'quote'">Get a Quote</button>
                <button type="button" role="tab" :aria-selected="tab === 'question'" class="min-h-11" :class="tab === 'question' ? 'bg-white text-brand shadow' : 'text-ink'" @click="tab = 'question'">Ask Us a Question</button>
            </div>
            <div x-show="tab === 'quote'" role="tabpanel">
                <h2 class="mb-1 !text-2xl">Get a free quote</h2>
                <p class="mb-4 text-sm">Tell us about your trip and we will come back with a tailored quote.</p>
                <x-enquiry-form form-name="package_quote" :package="$package" :extras="true" submit="Get my free quote" />
            </div>
            <div x-show="tab === 'question'" x-cloak role="tabpanel">
                <h2 class="mb-1 !text-2xl">Ask us a question</h2>
                <p class="mb-4 text-sm">Not sure yet? Ask anything about this trip.</p>
                <x-enquiry-form form-name="package_question" :package="$package" submit="Send my question" />
            </div>
        </div>
    </aside>
</div>

@if($related->isNotEmpty())
<section class="section bg-surface"><div class="container-x">
    <x-section-heading title="You might also like" />
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">@foreach($related as $p)<x-package-card :package="$p" />@endforeach</div>
</div></section>
@endif
@endsection
