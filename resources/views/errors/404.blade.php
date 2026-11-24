@php($seo = \App\Support\Seo::make('Page not found | '.setting('brand_name'), 'This page could not be found.', ['noindex' => true]))
@extends('layouts.app')

@section('content')
<section class="section"><div class="container-x max-w-2xl text-center">
    <p class="eyebrow">Error 404</p>
    <h1 class="!text-4xl sm:!text-5xl">We can&rsquo;t find that page</h1>
    <p class="mt-4 text-lg">The page may have moved. Try one of these instead.</p>
    <p class="mt-8 flex flex-wrap justify-center gap-3">
        <x-button :href="route('home')">Home</x-button>
        <x-button :href="route('packages.index')" variant="dark">Packages</x-button>
        <x-button :href="route('contact')" variant="outline">Contact us</x-button>
    </p>
</div></section>
@endsection
