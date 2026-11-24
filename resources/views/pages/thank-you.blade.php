@extends('layouts.app')

@section('content')
<section class="section"><div class="container-x max-w-2xl text-center">
    <x-icon name="check" class="mx-auto h-16 w-16 rounded-full bg-success/10 p-3 text-success" />
    <h1 class="mt-6 !text-4xl sm:!text-5xl">Thank you!</h1>
    <p class="mt-4 text-lg">We have your enquiry. A travel specialist will be in touch soon with your tailored quote.</p>
    <p class="mt-8 flex flex-wrap justify-center gap-3">
        <x-button :href="route('packages.index')" variant="dark">Browse packages</x-button>
        <x-button :href="route('home')" variant="outline">Back to home</x-button>
    </p>
</div></section>
@endsection

@push('scripts')
@if($event)
{{-- Fires once per submission (flashed event). Attach the Google Ads conversion to this event in GTM. --}}
<script>
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({ event: 'generate_lead', form_name: @js($event['form_name'] ?? null), package_name: @js($event['package_name'] ?? null) });
</script>
@endif
@endpush
