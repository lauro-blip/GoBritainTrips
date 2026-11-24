@extends('layouts.app')

@section('content')
<x-page-hero eyebrow="FAQs" title="Your Britain Trip, Made Clear" text="Find answers to common questions about planning your Britain journey, from tailor-made itineraries and travel styles to bookings and practical details." image="img/gbt-dest-wales.webp" />
<section class="section"><div class="container-x max-w-3xl">
    @include('partials.breadcrumbs', ['seo' => $seo])
    <div class="mt-4">
        @forelse($faqs as $faq)<x-faq-item :question="$faq->question">{{ $faq->answer }}</x-faq-item>@empty<p>FAQs are coming soon.</p>@endforelse
    </div>
    <p class="mt-10"><x-button :href="route('contact')" size="lg">Ask us a question</x-button></p>
</div></section>
@endsection
