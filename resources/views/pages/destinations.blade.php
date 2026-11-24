@extends('layouts.app')

@section('content')
<x-page-hero eyebrow="Destinations" title="A Land Of Timeless Charm" text="Distinctive places, rich heritage, and unforgettable moments woven into every journey." image="img/gbt-dest-england.webp" />
<section class="section bg-surface"><div class="container-x">
    @include('partials.breadcrumbs', ['seo' => $seo])
    <div class="mt-6 grid gap-3 md:grid-cols-2">
        @foreach($destinations as $d)
            <a href="{{ route('destinations.show', $d->slug) }}" class="group relative isolate flex min-h-[460px] flex-col justify-between overflow-hidden text-white on-dark">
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
@endsection
