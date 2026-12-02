@extends('layouts.admin')
@section('title', 'Google Sheet')

@section('content')
<h1 class="!text-3xl">Google Sheet log</h1>
<div class="mt-6 max-w-3xl space-y-8">
    <div class="card p-5 sm:p-6">
        <p class="text-sm">Sheet log: <strong class="{{ $on ? 'text-success' : 'text-danger' }}">{{ $on ? 'ON' : 'OFF' }}</strong>
            @unless($on) &mdash; enquiries are saved here but not added to the sheet until both values below are set.@endunless</p>
        <p class="mt-2 text-sm text-ink/80">Every form submission is added as a new row, with one tab per form: {{ implode(', ', $tabs) }}. All stored fields are included (contact details, answers, consent record and all UTM / click-ID values).</p>
        @error('sheets')<p class="mt-3 rounded-lg bg-red-50 p-3 text-sm text-red-800" role="alert">{{ $message }}</p>@enderror
    </div>

    <form method="POST" action="{{ route('admin.sheets.update') }}" autocomplete="off" class="card space-y-5 p-5 sm:p-6">
        @csrf @method('PUT')
        <h2 class="!text-2xl">Connection</h2>
        <p class="text-sm text-ink/80">Follow the steps in <code>docs/reference/GOOGLE_SHEET.md</code> (about 3 minutes): paste the script into the sheet, deploy it as a web app, then paste its address and your chosen secret here and into the script.</p>

        <div>
            <label for="sheets_webhook_url" class="field-label">Web app URL</label>
            <input id="sheets_webhook_url" type="url" name="sheets_webhook_url" value="{{ old('sheets_webhook_url', $url) }}" placeholder="{{ $envOn ? 'Using the value from .env' : 'https://script.google.com/macros/s/.../exec' }}" class="field-input font-mono text-sm">
            @error('sheets_webhook_url')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="sheets_secret" class="field-label">Secret</label>
            <input id="sheets_secret" type="password" name="sheets_secret" autocomplete="new-password" spellcheck="false" placeholder="{{ $secretHint ? 'Saved ('.$secretHint.'). Leave blank to keep it.' : 'The same secret you put in the script' }}" class="field-input font-mono text-sm">
            <p class="mt-1 text-xs text-ink/70">Stored encrypted and never shown again.</p>
            @error('sheets_secret')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        @if($hasSaved)
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="clear" value="1"> Remove the saved values (switch the sheet log off)</label>
        @endif

        <button class="btn btn-dark">Save</button>
    </form>

    <form method="POST" action="{{ route('admin.sheets.test') }}" class="card p-5 sm:p-6">
        @csrf
        <h2 class="!text-2xl">Send a test row</h2>
        <p class="mt-2 text-sm text-ink/80">Adds one labelled row to a "Connection test" tab in your sheet. Save first.</p>
        <button class="btn btn-outline mt-4">Send a test row</button>
    </form>
</div>
@endsection
