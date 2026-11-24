@extends('layouts.app')

@section('content')
<x-page-hero :eyebrow="$heading" :title="$page->text('hero_title', $heading)" :text="$page->text('hero_text')" :image="$page->text('hero_image', 'img/gbt-hero.webp')" />
<section class="section"><div class="container-x max-w-3xl">
    @include('partials.breadcrumbs', ['seo' => $seo])
    <div class="prose-content mt-6 text-lg">{!! $page->body !!}</div>
    <p class="mt-10"><x-button :href="route('contact')" size="lg">Contact us for a quote</x-button></p>
</div></section>
@endsection
