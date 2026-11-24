@extends('layouts.app')

@section('content')
<section class="section"><div class="container-x grid gap-10 lg:grid-cols-[1fr_32rem]">
    <div>
        @include('partials.breadcrumbs', ['seo' => $seo])
        <h1 class="mt-4 !text-4xl sm:!text-5xl">Contact Us</h1>
        <div class="prose-content mt-4 text-lg">{!! $page->body !!}</div>
        <address class="mt-8 space-y-3 not-italic">
            <p class="flex items-center gap-3"><x-icon name="mail" class="h-5 w-5 text-accent-dark" /> <a class="link" href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></p>
            <p class="flex items-center gap-3"><x-icon name="phone" class="h-5 w-5 text-accent-dark" />
                @if(setting('phone_tel'))<a class="link" href="tel:{{ setting('phone_tel') }}">{{ setting('phone') }}</a>@else{{ setting('phone') }}@endif</p>
            @if(setting('address'))<p class="flex items-center gap-3"><x-icon name="map" class="h-5 w-5 text-accent-dark" /> {{ setting('address') }}</p>@endif
            @if(setting('opening_hours'))<p class="flex items-center gap-3"><x-icon name="clock" class="h-5 w-5 text-accent-dark" /> {{ setting('opening_hours') }}</p>@endif
        </address>
    </div>
    <div class="rounded-2xl border-4 border-accent bg-white p-5 shadow-card sm:p-6">
        <h2 class="mb-4 !text-2xl">Send us your enquiry</h2>
        <x-enquiry-form form-name="contact_page" :extras="true" />
    </div>
</div></section>
@endsection
