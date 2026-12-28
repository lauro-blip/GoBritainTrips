@extends('layouts.admin')
@section('title', 'Enquiry #'.$enquiry->id)

@section('content')
@php
    $row = fn ($label, $value) => '<div class="grid grid-cols-[10rem_1fr] gap-2 border-b border-brand/10 py-2 text-sm"><dt class="font-semibold text-brand">'.e($label).'</dt><dd class="break-words">'.($value === null || $value === '' ? '-' : e($value)).'</dd></div>';
    $touch = function ($t) use ($row) { $out = ''; foreach (['utm_source','utm_medium','utm_campaign','utm_term','utm_content','gclid','gbraid','wbraid','referrer','landing_page'] as $k) { $out .= $row($k, $t[$k] ?? null); } return $out; };
@endphp
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="!text-3xl">{{ $enquiry->fullName() }}</h1>
    <a href="{{ route('admin.enquiries.index') }}" class="link text-sm">&larr; Back to enquiries</a>
</div>
<p class="mt-1 text-sm">Received {{ $enquiry->created_at->format('j F Y, H:i') }} &middot; {{ $enquiry->form_name }}@if($enquiry->package_name) &middot; {{ $enquiry->package_name }}@endif</p>

<div class="mt-6 grid gap-6 lg:grid-cols-[1fr_22rem]">
    <div class="space-y-6">
        <section class="card p-5"><h2 class="!text-xl">Contact and trip</h2>
            <dl class="mt-2">{!! $row('Email', $enquiry->email) !!}{!! $row('Phone (E.164)', $enquiry->phone_e164) !!}{!! $row('Preferred travel date', $enquiry->travel_date) !!}
                {!! $row('Second quote from partner', $enquiry->second_quote) !!}{!! $row('Time of year', $enquiry->time_of_year) !!}{!! $row('Group size', $enquiry->group_size) !!}{!! $row('Nights', $enquiry->nights) !!}
                {!! $row('Special request', $enquiry->message) !!}</dl>
            <p class="mt-3 flex flex-wrap gap-3 text-sm"><a class="link" href="mailto:{{ $enquiry->email }}">Email</a><a class="link" href="tel:{{ $enquiry->phone_e164 }}">Call</a></p>
        </section>

        @if($enquiry->quiz_answers)
        <section class="card p-5"><h2 class="!text-xl">Quiz answers</h2>
            <dl class="mt-2">@foreach($enquiry->quiz_answers as $key => $a){!! $row(\Illuminate\Support\Str::headline($key), $a['label']) !!}@endforeach</dl></section>
        @endif

        <section class="card p-5"><h2 class="!text-xl">Consent evidence</h2>
            <p class="text-xs">Stored at submission time for compliance and chargeback disputes.</p>
            <dl class="mt-2">{!! $row('Consent given', $enquiry->consent_given ? 'Yes (box ticked)' : 'No') !!}{!! $row('Consent time', $enquiry->consented_at?->toIso8601String()) !!}{!! $row('Terms version', $enquiry->terms_version) !!}
                {!! $row('IP address', $enquiry->ip_address) !!}{!! $row('User agent', $enquiry->user_agent) !!}{!! $row('Page URL', $enquiry->page_url) !!}</dl>
            <p class="mt-3 text-sm font-semibold text-brand">Exact consent text shown:</p>
            <blockquote class="mt-1 rounded bg-surface p-3 text-sm">{{ $enquiry->consent_text }}</blockquote></section>

        <section class="card p-5"><h2 class="!text-xl">Tracking</h2>
            <h3 class="mt-3 !text-base">First touch</h3><dl>{!! $touch($enquiry->tracking_first ?? []) !!}</dl>
            <h3 class="mt-4 !text-base">Latest touch</h3><dl>{!! $touch($enquiry->tracking_last ?? []) !!}</dl></section>
    </div>

    <aside class="space-y-6">
        <section class="card p-5"><h2 class="!text-xl">Status</h2>
            @if(auth('admin')->user()->hasAbility('enquiries.manage'))<form method="POST" action="{{ route('admin.enquiries.status', $enquiry) }}" class="mt-3 flex gap-2">@csrf
                <label for="status" class="sr-only">Status</label>
                <select id="status" name="status" class="field-input">@foreach(\App\Models\Enquiry::STATUSES as $s)<option value="{{ $s }}" @selected($enquiry->status === $s)>{{ ucfirst($s) }}</option>@endforeach</select>
                <button class="btn btn-dark">Save</button></form>@else<p class="mt-3 text-sm"><span class="pill pill-{{ $enquiry->status }}">{{ $enquiry->status }}</span></p>@endif</section>

        <section class="card p-5"><h2 class="!text-xl">GoHighLevel</h2>
            <p class="mt-2 text-sm">Status: <strong @class(['text-danger' => $enquiry->ghl_status === 'failed', 'text-success' => $enquiry->ghl_status === 'synced'])>{{ $enquiry->ghl_status }}</strong></p>
            @if($enquiry->ghl_contact_id)<p class="break-all text-xs">Contact ID: {{ $enquiry->ghl_contact_id }}</p>@endif
            @if($enquiry->ghl_synced_at)<p class="text-xs">Synced {{ $enquiry->ghl_synced_at->format('j M Y, H:i') }}</p>@endif
            @if($enquiry->ghl_error)<p class="mt-1 text-xs text-danger">{{ $enquiry->ghl_error }}</p>@endif
            @if(auth('admin')->user()->hasAbility('enquiries.manage'))<form method="POST" action="{{ route('admin.enquiries.ghl', $enquiry) }}" class="mt-3">@csrf<button class="btn btn-outline">Retry sync</button></form>@endif</section>

        <section class="card p-5"><h2 class="!text-xl">Google Sheet</h2>
            <p class="mt-2 text-sm">Status: <strong @class(['text-danger' => $enquiry->sheet_status === 'failed', 'text-success' => $enquiry->sheet_status === 'synced'])>{{ $enquiry->sheet_status }}</strong></p>
            @if($enquiry->sheet_synced_at)<p class="text-xs">Added {{ $enquiry->sheet_synced_at->format('j M Y, H:i') }}</p>@endif
            @if($enquiry->sheet_error)<p class="mt-1 text-xs text-danger">{{ $enquiry->sheet_error }}</p>@endif
            @if(auth('admin')->user()->hasAbility('enquiries.manage'))<form method="POST" action="{{ route('admin.enquiries.sheet', $enquiry) }}" class="mt-3">@csrf<button class="btn btn-outline">Send to Google Sheet again</button></form>@endif</section>

        <section class="card p-5"><h2 class="!text-xl">Internal notes</h2>
            @if(auth('admin')->user()->hasAbility('enquiries.manage'))<form method="POST" action="{{ route('admin.enquiries.note', $enquiry) }}" class="mt-3">@csrf
                <label for="note" class="sr-only">Add a note</label>
                <textarea id="note" name="body" rows="3" required class="field-input" placeholder="Add a note"></textarea>
                <button class="btn btn-dark mt-2">Add note</button></form>@endif
            <ul class="mt-4 space-y-3">@foreach($enquiry->notes as $n)
                <li class="rounded bg-surface p-3 text-sm"><p>{{ $n->body }}</p><p class="mt-1 text-xs">{{ $n->author?->name ?? 'Unknown' }}, {{ $n->created_at->format('j M, H:i') }}</p></li>@endforeach</ul></section>

        @if(auth('admin')->user()->hasAbility('enquiries.delete'))<form method="POST" action="{{ route('admin.enquiries.destroy', $enquiry) }}" data-confirm="Permanently delete this enquiry and its consent record?">@csrf @method('DELETE')
            <button class="text-sm text-danger underline">Delete enquiry</button></form>@endif
    </aside>
</div>
@endsection
