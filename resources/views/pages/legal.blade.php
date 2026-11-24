@extends('layouts.app')

@section('content')
<x-page-hero :eyebrow="$heading" :title="$page->text('hero_title', $heading)" :text="$page->text('hero_text')" image="img/gbt-cta-bg.webp" />
<section class="section"><div class="container-x max-w-3xl">
    @include('partials.breadcrumbs', ['seo' => $seo])
    <p class="mt-2 text-sm">Version {{ config('gotour.terms_version') }}</p>
    <div class="prose-content mt-6">{!! fill_company($page->body) !!}</div>
</div></section>
@endsection
