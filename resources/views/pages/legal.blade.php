@extends('layouts.app')

@section('content')
<section class="section"><div class="container-x max-w-3xl">
    @include('partials.breadcrumbs', ['seo' => $seo])
    <h1 class="mt-4 !text-4xl sm:!text-5xl">{{ $heading }}</h1>
    <p class="mt-2 text-sm">Version {{ config('gotour.terms_version') }}</p>
    <div class="prose-content mt-6">{!! fill_company($page->body) !!}</div>
</div></section>
@endsection
