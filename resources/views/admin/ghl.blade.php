@extends('layouts.admin')
@section('title', 'GoHighLevel')

@section('content')
<h1 class="!text-3xl">GoHighLevel connection</h1>
<div class="mt-6 max-w-3xl space-y-8">
    <div class="card p-5 sm:p-6">
        <p class="text-sm">Sync status: <strong class="{{ $on ? 'text-success' : 'text-danger' }}">{{ $on ? 'ON' : 'OFF' }}</strong>
            @unless($on) &mdash; enquiries are saved here but not sent to GoHighLevel until both values below are set.@endunless</p>
        @error('ghl')<p class="mt-3 rounded-lg bg-red-50 p-3 text-sm text-red-800" role="alert">{{ $message }}</p>@enderror
    </div>

    <form method="POST" action="{{ route('admin.ghl.update') }}" autocomplete="off" class="card space-y-5 p-5 sm:p-6">
        @csrf @method('PUT')
        <h2 class="!text-2xl">Keys</h2>
        <p class="text-sm text-ink/80">In GoHighLevel: Settings &gt; Private Integrations &gt; create an integration with the Contacts and Custom Fields scopes (read and write), then copy its token. The Location ID is under Settings &gt; Business Profile (or the number in the URL when you are inside the sub-account).</p>

        <div>
            <label for="ghl_location_id" class="field-label">Location ID</label>
            <input id="ghl_location_id" type="text" name="ghl_location_id" value="{{ old('ghl_location_id', $locationId) }}" placeholder="{{ $envLocation ? 'Using the value from .env' : '' }}" class="field-input font-mono text-sm">
            @error('ghl_location_id')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="ghl_api_token" class="field-label">Private Integration Token (PIT)</label>
            <input id="ghl_api_token" type="password" name="ghl_api_token" autocomplete="new-password" spellcheck="false"
                   placeholder="{{ $tokenHint ? 'Saved ('.$tokenHint.'). Leave blank to keep it.' : ($envToken ? 'Using the value from .env' : 'pit-...') }}" class="field-input font-mono text-sm">
            <p class="mt-1 text-xs text-ink/70">Stored encrypted and never shown again. Paste a new token to replace it.</p>
            @error('ghl_api_token')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        @if($hasSaved)
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="clear" value="1"> Remove the saved values (fall back to the server .env file, or switch sync off)</label>
        @endif

        <button class="btn btn-dark">Save</button>
    </form>

    <div class="grid gap-6 sm:grid-cols-2">
        <form method="POST" action="{{ route('admin.ghl.test') }}" class="card p-5 sm:p-6">
            @csrf
            <h2 class="!text-2xl">Test connection</h2>
            <p class="mt-2 text-sm text-ink/80">Checks the saved token and Location ID by reading the contact custom fields. It does not create or change anything in GoHighLevel. Save first.</p>
            <button class="btn btn-outline mt-4">Test connection</button>
        </form>
        <form method="POST" action="{{ route('admin.ghl.fields') }}" class="card p-5 sm:p-6">
            @csrf
            <h2 class="!text-2xl">Create missing fields</h2>
            <p class="mt-2 text-sm text-ink/80">Creates the contact custom fields this site writes (quiz answers, tracking, consent). Ones that already exist are left alone; do not rename them in GoHighLevel.</p>
            <button class="btn btn-outline mt-4">Create missing fields</button>
        </form>
    </div>
</div>
@endsection
