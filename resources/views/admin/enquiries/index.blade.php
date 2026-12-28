@extends('layouts.admin')
@section('title', 'Enquiries')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="!text-3xl">Enquiries</h1>
    @if(auth('admin')->user()->hasAbility('enquiries.manage'))<a class="btn btn-outline" href="{{ route('admin.enquiries.export', request()->query()) }}">Export CSV</a>@endif
</div>

<form method="GET" class="card mt-6 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-6" aria-label="Filter enquiries">
    <div class="lg:col-span-2"><label for="q" class="field-label">Search</label><input id="q" name="q" value="{{ request('q') }}" placeholder="Name, email, phone, package" class="field-input"></div>
    <div><label for="status" class="field-label">Status</label>
        <select id="status" name="status" class="field-input"><option value="">All</option>@foreach(\App\Models\Enquiry::STATUSES as $s)<option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
    <div><label for="form" class="field-label">Source form</label>
        <select id="form" name="form" class="field-input"><option value="">All</option>@foreach($forms as $f)<option @selected(request('form') === $f)>{{ $f }}</option>@endforeach</select></div>
    <div><label for="from" class="field-label">From</label><input id="from" type="date" name="from" value="{{ request('from') }}" class="field-input"></div>
    <div><label for="to" class="field-label">To</label><input id="to" type="date" name="to" value="{{ request('to') }}" class="field-input"></div>
    <div class="flex items-end gap-2 lg:col-span-2"><button class="btn btn-dark">Filter</button><a href="{{ route('admin.enquiries.index') }}" class="link text-sm">Reset</a></div>
    <div><label for="source" class="field-label">UTM source</label><input id="source" name="source" value="{{ request('source') }}" placeholder="e.g. google" class="field-input"></div>
</form>

<div class="card mt-6 overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-surface-alt"><tr><th class="px-4 py-3">Date</th><th>Name</th><th>Contact</th><th>Form / package</th><th>Source</th><th>Status</th><th>GHL</th></tr></thead>
        <tbody>
        @forelse($enquiries as $e)
            <tr class="border-t border-brand/10">
                <td class="whitespace-nowrap px-4 py-3">{{ $e->created_at->format('j M Y, H:i') }}</td>
                <td><a class="link" href="{{ route('admin.enquiries.show', $e) }}">{{ $e->fullName() }}</a></td>
                <td>{{ $e->email }}<br><span class="text-xs">{{ $e->phone_e164 }}</span></td>
                <td>{{ $e->form_name }}@if($e->package_name)<br><span class="text-xs">{{ $e->package_name }}</span>@endif</td>
                <td>{{ $e->tracking_last['utm_source'] ?? ($e->tracking_last['gclid'] ?? false ? 'google (gclid)' : '-') }}</td>
                <td><span class="pill pill-{{ $e->status }}">{{ $e->status }}</span></td>
                <td><span @class(['text-xs font-semibold', 'text-danger' => $e->ghl_status === 'failed', 'text-success' => $e->ghl_status === 'synced'])>{{ $e->ghl_status }}</span></td>
            </tr>
        @empty<tr><td colspan="7" class="px-4 py-6">No enquiries match.</td></tr>@endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $enquiries->links() }}</div>
@endsection
