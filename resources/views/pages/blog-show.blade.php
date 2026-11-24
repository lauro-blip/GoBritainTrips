@extends('layouts.app')

@section('content')
<article class="section"><div class="container-x max-w-3xl">
    @include('partials.breadcrumbs', ['seo' => $seo])
    <h1 class="mt-4 !text-4xl sm:!text-5xl">{{ $post->title }}</h1>
    <p class="mt-2 text-sm"><time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('j F Y') }}</time></p>
    @if($post->image)<x-picture :src="$post->image" :alt="$post->image_alt ?? $post->title" :eager="true" class="mt-6 aspect-[3/2] w-full rounded-xl object-cover" />@endif
    <div class="prose-content mt-6">{!! $post->body !!}</div>
    <p class="mt-8"><x-button :href="route('contact')" size="lg">Plan your trip with us</x-button></p>
</div></article>
@endsection
