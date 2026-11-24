@extends('layouts.app')

@section('content')
<section class="relative isolate overflow-hidden bg-brand text-white on-dark">
    <x-picture :src="$entity->image ?: 'img/hero.webp'" :alt="$entity->image_alt ?: $entity->name" :eager="true" class="absolute inset-0 -z-20 h-full w-full object-cover" />
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-brand-dark/90 via-brand-dark/70 to-brand-dark/40" aria-hidden="true"></div>
    <div class="container-x grid items-center gap-10 py-12 lg:grid-cols-2 lg:py-16">
        <div>
            <p class="text-sm"><a href="{{ route('home') }}" class="underline">Home</a> / {{ $entity->name }}</p>
            <h1 class="mt-3 !text-white">{{ $entity->name }}{{ $kind === 'tour' ? ' Tours' : ' Tours & Trips' }}</h1>
            <p class="mt-5 max-w-xl text-lg text-white/95 sm:text-xl">{{ $entity->short_description }}</p>
        </div>
        <div><x-quiz-card :steps="$quizSteps" /></div>
    </div>
</section>

@if($entity->description)
<section class="section"><div class="container-x max-w-3xl prose-content">{!! $entity->description !!}</div></section>
@endif

<section class="section bg-surface">
    <div class="container-x">
        <x-section-heading :title="'Our '.$entity->name.' trips'" />
        @if($packages->isEmpty())
            <p class="text-center">No trips are listed here yet. <button type="button" class="link" x-data @click="$dispatch('open-enquiry', { topic: 'I am interested in {{ $entity->name }}.' })">Tell us what you want</button>.</p>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">@foreach($packages as $p)<x-package-card :package="$p" />@endforeach</div>
        @endif
    </div>
</section>

@if($faqs->isNotEmpty())
<section class="section"><div class="container-x max-w-3xl">
    <x-section-heading title="Frequently asked questions" />
    @foreach($faqs as $faq)<x-faq-item :question="$faq->question">{{ $faq->answer }}</x-faq-item>@endforeach
</div></section>
@endif
@endsection
