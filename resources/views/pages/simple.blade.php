@extends('layouts.app')

@section('content')
<section class="section"><div class="container-x max-w-3xl">
    @include('partials.breadcrumbs', ['seo' => $seo])
    <h1 class="mt-4 !text-4xl sm:!text-5xl">{{ $heading }}</h1>
    <div class="prose-content mt-6">{!! $page->body !!}</div>
    <p class="mt-8"><x-button :href="route('contact')" size="lg">Contact us for a quote</x-button></p>
</div></section>
@endsection
