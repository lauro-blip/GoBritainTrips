@extends('layouts.admin')
@section('title', 'Site settings')

@section('content')
@php
    $input = fn ($key, $label, $help = null, $type = 'text') => '<div><label class="field-label" for="s-'.$key.'">'.e($label).'</label><input id="s-'.$key.'" type="'.$type.'" name="'.$key.'" value="'.e(old($key, setting($key))).'" class="field-input">'.($help ? '<p class="mt-1 text-xs">'.e($help).'</p>' : '').'</div>';
@endphp
<h1 class="!text-3xl">Site settings</h1>

<form method="POST" enctype="multipart/form-data" action="{{ route('admin.settings.update') }}" class="mt-6 space-y-8">@csrf @method('PUT')
    <section class="card grid gap-4 p-5 sm:grid-cols-2 sm:p-8"><h2 class="!text-2xl sm:col-span-2">Brand and legal</h2>
        {!! $input('brand_name', 'Brand name') !!}
        {!! $input('company_name', 'Legal company name', 'Used in the SMS consent text on every form and in the legal pages. Check with your legal adviser.') !!}
        <div class="sm:col-span-2">{!! $input('tagline', 'Tagline') !!}</div>
        <div class="sm:col-span-2">{!! $input('footer_text', 'Footer text') !!}</div>
        {!! $input('rating_score', 'Google rating shown on the site (e.g. 4.9/5)', 'Only show a rating you can verify.') !!}
        <div class="sm:col-span-2">{!! $input('modal_heading', 'Enquiry pop-up heading') !!}</div>
    </section>

    <section class="card grid gap-4 p-5 sm:grid-cols-2 sm:p-8"><h2 class="!text-2xl sm:col-span-2">Contact details</h2>
        {!! $input('email', 'Public email', null, 'email') !!}
        {!! $input('phone', 'Phone (as displayed)') !!}
        {!! $input('phone_tel', 'Phone for tap-to-call', 'Digits only with a leading +, e.g. +441234567890. Leave blank to show the phone without a link.') !!}
        {!! $input('opening_hours', 'Opening hours') !!}
        <div class="sm:col-span-2">{!! $input('address', 'Address') !!}</div>
        <div class="sm:col-span-2">{!! $input('notification_emails', 'Staff notification emails', 'Comma separated. Every new enquiry is emailed here.') !!}</div>
        {!! $input('social_facebook', 'Facebook URL') !!}{!! $input('social_instagram', 'Instagram URL') !!}{!! $input('social_youtube', 'YouTube URL') !!}
    </section>

    <section class="card grid gap-4 p-5 sm:grid-cols-2 sm:p-8"><h2 class="!text-2xl sm:col-span-2">Images</h2>
        @foreach(['logo' => 'Logo', 'favicon' => 'Favicon (square PNG)', 'default_og_image' => 'Default social sharing image'] as $key => $label)
            <div><label class="field-label" for="s-{{ $key }}">{{ $label }}</label>
                @if(setting($key))<x-picture :src="setting($key)" alt="" class="mb-2 h-16 w-auto rounded bg-surface-alt" sizes="150px" />@endif
                <input id="s-{{ $key }}" type="file" name="{{ $key }}" accept="image/jpeg,image/png,image/webp" class="field-input !py-2"></div>
        @endforeach
    </section>

    <section class="card grid gap-4 p-5 sm:grid-cols-2 sm:p-8"><h2 class="!text-2xl sm:col-span-2">Search defaults</h2>
        <div class="sm:col-span-2">{!! $input('default_meta_title', 'Default page title') !!}</div>
        <div class="sm:col-span-2">{!! $input('default_meta_description', 'Default meta description') !!}</div>
    </section>

    <section class="card grid gap-4 p-5 sm:grid-cols-2 sm:p-8"><h2 class="!text-2xl sm:col-span-2">Tracking and security</h2>
        <div class="sm:col-span-2">{!! $input('gtm_id', 'Google Tag Manager ID', 'e.g. GTM-ABC1234. The snippet only appears on the site when this is set.') !!}</div>
        <div><label class="field-label" for="s-rc1">reCAPTCHA v2 site key</label><input id="s-rc1" name="recaptcha_site_key" value="" placeholder="{{ setting('recaptcha_site_key') ? 'Set (enter a new one to replace)' : ($envCaptcha ? 'Using the key from .env' : 'Not set') }}" class="field-input"></div>
        <div><label class="field-label" for="s-rc2">reCAPTCHA v2 secret key</label><input id="s-rc2" type="password" autocomplete="new-password" name="recaptcha_secret_key" value="" placeholder="{{ setting('recaptcha_secret_key') ? 'Set (hidden)' : 'Using .env or not set' }}" class="field-input"></div>
        <p class="text-xs sm:col-span-2">Leave both blank to keep the current keys. Keys here override the values in <code>.env</code>.</p>
        <div class="rounded-lg bg-surface p-4 sm:col-span-2"><p class="font-semibold text-brand">GoHighLevel: <span class="{{ $ghl ? 'text-success' : 'text-danger' }}">{{ $ghl ? 'ON (token and location ID found in .env)' : 'OFF' }}</span></p>
            <p class="mt-1 text-sm">The token and location ID are set only in the server <code>.env</code> file (GHL_API_TOKEN, GHL_LOCATION_ID), never here. Then run <code>php artisan ghl:setup</code>.</p></div>
    </section>

    <button class="btn btn-dark btn-lg">Save settings</button>
</form>
@endsection
