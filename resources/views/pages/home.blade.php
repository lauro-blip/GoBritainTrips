@extends('layouts.app')

@php
    $lines = fn ($key) => collect(explode("\n", $page->text($key)))->filter()->map(fn ($l) => array_pad(explode('|', $l, 2), 2, ''))->all();
@endphp

@section('content')
{{-- 3. HERO --}}
<section class="relative isolate overflow-hidden bg-brand text-white on-dark">
    <x-picture src="img/hero.webp" alt="Rolling green hills and farmland under a dramatic sky in the English countryside" :eager="true" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover" />
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-brand-dark/90 via-brand-dark/70 to-brand-dark/40" aria-hidden="true"></div>
    <div class="container-x grid items-center gap-10 py-12 lg:grid-cols-2 lg:py-20">
        <div>
            <h1 class="!text-white">{{ $page->text('hero_title', 'Uncover the Timeless Spirit of Britain') }}</h1>
            <p class="mt-5 max-w-xl text-lg text-white/95 sm:text-xl">{{ $page->text('hero_subtitle') }}</p>
            <ul class="mt-7 grid max-w-xl gap-3 sm:grid-cols-3">
                @foreach(['badge_1' => 'shield', 'badge_2' => 'map', 'badge_3' => 'star'] as $k => $icon)
                    <li class="flex items-center gap-2 rounded-lg bg-white/10 px-3 py-2 text-sm font-semibold ring-1 ring-white/25">
                        <x-icon :name="$icon" class="h-5 w-5 shrink-0 text-accent-light" /> {{ $page->text($k) }}
                    </li>
                @endforeach
            </ul>
            <p class="mt-6 flex flex-wrap items-center gap-3">
                @if(setting('phone_tel'))
                    <x-button :href="'tel:'.setting('phone_tel')" variant="outline-light" size="lg"><x-icon name="phone" class="h-5 w-5" /> Call {{ setting('phone') }}</x-button>
                @endif
            </p>
        </div>
        <div>
            <x-quiz-card :steps="$quizSteps" />
        </div>
    </div>
</section>

{{-- 4. WHY --}}
<section class="section bg-surface" aria-labelledby="why-title">
    <div class="container-x">
        <x-section-heading id="why-title" :title="$page->text('why_title', 'Why travellers choose us')" eyebrow="Why us" />
        <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($lines('why_items') as [$title, $text])
                <li class="card p-6"><h3>{{ $title }}</h3><p class="mt-2 text-sm">{{ $text }}</p></li>
            @endforeach
        </ul>
    </div>
</section>

{{-- 5. TOUR TYPES --}}
<section class="section" aria-labelledby="types-title">
    <div class="container-x">
        <x-section-heading id="types-title" :title="$page->text('types_title', 'Choose how you want to travel')" eyebrow="Tour types" />
        <div class="grid gap-6 md:grid-cols-3">
            @foreach($tourTypes as $t)
                <article class="card flex flex-col">
                    <x-picture :src="$t->image ?: 'img/england.webp'" :alt="$t->image_alt ?: $t->name" sizes="(min-width:768px) 33vw, 100vw" class="aspect-[3/2] w-full object-cover" />
                    <div class="flex flex-1 flex-col p-6">
                        <h3><a href="{{ route('tours.show', $t->slug) }}" class="hover:text-success">{{ $t->name }}</a></h3>
                        <p class="mt-2 flex-1 text-sm">{{ $t->short_description }}</p>
                        <div class="mt-5 flex flex-wrap gap-3">
                            <button type="button" class="btn btn-primary" x-data @click="$dispatch('open-enquiry', { topic: 'I am interested in a {{ $t->name }} tour.' })">Get a Quote</button>
                            <button type="button" class="btn btn-outline" x-data @click="$dispatch('open-enquiry', { topic: 'I have a question about {{ $t->name }} tours: ' })">Ask Us a Question</button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 6. FEATURED PACKAGES --}}
<section class="section bg-surface" aria-labelledby="packages-title">
    <div class="container-x">
        <x-section-heading id="packages-title" :title="$page->text('packages_title', 'Featured trips')" eyebrow="Packages" />
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($packages as $p)<x-package-card :package="$p" />@endforeach
        </div>
        <p class="mt-10 text-center"><x-button :href="route('packages.index')" variant="dark" size="lg">See all packages</x-button></p>
    </div>
</section>

{{-- 7. HOW IT WORKS --}}
<section class="section" aria-labelledby="how-title">
    <div class="container-x">
        <x-section-heading id="how-title" :title="$page->text('how_title', 'How it works')" eyebrow="Simple process" />
        <ol class="grid gap-6 md:grid-cols-3">
            @foreach($lines('how_items') as $i => [$title, $text])
                <li class="text-center">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-brand font-serif text-2xl font-semibold text-white">{{ $i + 1 }}</span>
                    <h3 class="mt-4">{{ $title }}</h3><p class="mt-2 text-sm">{{ $text }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- 8. TESTIMONIALS (placeholders until real reviews are supplied) --}}
<section class="section bg-surface" aria-labelledby="testimonials-title">
    <div class="container-x">
        <x-section-heading id="testimonials-title" :title="$page->text('testimonials_title', 'What travellers say')" eyebrow="Reviews" />
        <div class="grid gap-6 md:grid-cols-3">
            @foreach($testimonials as $t)
                <figure class="card p-6">
                    <blockquote class="text-base">&ldquo;{{ $t->quote }}&rdquo;</blockquote>
                    <figcaption class="mt-4 text-sm font-semibold text-brand">{{ $t->name }}@if($t->location), <span class="font-normal">{{ $t->location }}</span>@endif</figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>

{{-- 9. FAQ --}}
<section class="section" aria-labelledby="faq-title">
    <div class="container-x max-w-3xl">
        <x-section-heading id="faq-title" :title="$page->text('faq_title', 'Frequently asked questions')" eyebrow="FAQ" />
        @foreach($faqs as $faq)
            <x-faq-item :question="$faq->question">{{ $faq->answer }}</x-faq-item>
        @endforeach
    </div>
</section>

{{-- 10. FINAL CTA --}}
<section class="bg-brand py-16 text-center text-white on-dark">
    <div class="container-x max-w-3xl">
        <h2 class="!text-white">{{ $page->text('cta_title', 'Ready to start planning your trip?') }}</h2>
        <p class="mt-3 text-lg text-white/90">{{ $page->text('cta_text') }}</p>
        <p class="mt-7 flex flex-wrap justify-center gap-3">
            <a href="#quiz" class="btn btn-primary btn-lg">Start Your Adventure</a>
            @if(setting('phone_tel'))<x-button :href="'tel:'.setting('phone_tel')" variant="outline-light" size="lg"><x-icon name="phone" class="h-5 w-5" /> {{ setting('phone') }}</x-button>@endif
        </p>
    </div>
</section>
@endsection
