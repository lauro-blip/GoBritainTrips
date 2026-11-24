@extends('layouts.app')

@section('content')
<x-page-hero eyebrow="Contact Us" :title="$page->text('hero_title', 'Your Britain Journey Starts Here')" :text="$page->text('hero_text', 'Tell us what you have in mind, and we will help shape a Britain trip around your interests, pace, and travel style.')" image="img/gbt-dest-england.webp" />
<section class="section bg-surface"><div class="container-x grid gap-10 lg:grid-cols-[1fr_34rem]">
    <div>
        @include('partials.breadcrumbs', ['seo' => $seo])
        <div class="prose-content mt-4 text-lg">{!! $page->body !!}</div>
        <address class="mt-8 space-y-4 not-italic">
            <p class="flex items-center gap-3"><x-icon name="mail" class="h-5 w-5 text-accent-ink" /> <a class="link" href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></p>
            <p class="flex items-center gap-3"><x-icon name="phone" class="h-5 w-5 text-accent-ink" />
                @if(setting('phone_tel'))<a class="link" href="tel:{{ setting('phone_tel') }}">{{ setting('phone') }}</a>@else{{ setting('phone') }}@endif</p>
            @if(setting('address'))<p class="flex items-center gap-3"><x-icon name="map" class="h-5 w-5 text-accent-ink" /> {{ setting('address') }}</p>@endif
            @if(setting('opening_hours'))<p class="flex items-center gap-3"><x-icon name="clock" class="h-5 w-5 text-accent-ink" /> {{ setting('opening_hours') }}</p>@endif
        </address>
        <ul class="mt-8 space-y-2 font-semibold text-brand">
            <li class="flex items-center gap-2"><x-icon name="lock" class="h-5 w-5 text-success" /> Your Data Stays Private</li>
            <li class="flex items-center gap-2"><x-icon name="check" class="h-5 w-5 text-success" /> Free. No Obligation</li>
            <li class="flex items-center gap-2"><x-icon name="headset" class="h-5 w-5 text-success" /> Support All The Way</li>
        </ul>
    </div>
    <div class="border-4 border-highlight bg-white p-5 shadow-card sm:p-7">
        <h2 class="mb-4 !text-3xl">Create Your Dream Journey</h2>
        <x-enquiry-form form-name="contact_page" :extras="true" />
    </div>
</div></section>
@endsection

@section('no_cta', '1')
