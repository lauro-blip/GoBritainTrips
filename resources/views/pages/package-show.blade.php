@extends('layouts.app')

@section('content')
<section class="bg-surface pb-4 pt-8">
    <div class="container-x">
        @include('partials.breadcrumbs', ['seo' => $seo])
        <p class="eyebrow mt-4">{{ $package->tourType?->name }} &middot; {{ $package->destination?->name }}</p>
        <h1 class="!text-4xl sm:!text-5xl">{{ $package->title }}</h1>
        <ul class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-sm font-medium text-brand">
            <li class="flex items-center gap-1.5"><x-icon name="clock" class="h-4 w-4" /> {{ $package->days() }} days / {{ $package->nights }} nights</li>
            <li class="flex items-center gap-1.5"><x-icon name="map" class="h-4 w-4" /> {{ $package->destination?->name }}</li>
            <li>@if($package->priceLabel())From <strong class="font-serif text-xl">{{ $package->priceLabel() }}</strong>@else<strong>Request a quote</strong>@endif</li>
        </ul>
    </div>
</section>

<div class="container-x grid gap-10 py-10 lg:grid-cols-[1fr_26rem]">
    <div class="min-w-0 space-y-10">
        <x-picture :src="$package->featured_image ?: 'img/england.webp'" :alt="$package->featured_image_alt ?: $package->title" :eager="true" sizes="(min-width:1024px) 60vw, 100vw" class="aspect-[3/2] w-full rounded-xl object-cover" />

        @if($package->images->isNotEmpty())
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                @foreach($package->images as $img)
                    <x-picture :src="$img->path" :alt="$img->alt" sizes="(min-width:640px) 20vw, 50vw" class="aspect-[3/2] w-full rounded-lg object-cover" />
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
        <div class="rounded-2xl border-4 border-accent bg-white p-5 shadow-card sm:p-6" x-data="{ tab: 'quote' }">
            <div class="mb-4 grid grid-cols-2 rounded-lg bg-surface-alt p-1 text-sm font-semibold" role="tablist">
                <button type="button" role="tab" :aria-selected="tab === 'quote'" class="min-h-11 rounded-md" :class="tab === 'quote' ? 'bg-white text-brand shadow' : 'text-ink'" @click="tab = 'quote'">Get a Quote</button>
                <button type="button" role="tab" :aria-selected="tab === 'question'" class="min-h-11 rounded-md" :class="tab === 'question' ? 'bg-white text-brand shadow' : 'text-ink'" @click="tab = 'question'">Ask Us a Question</button>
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
