@extends('layouts.admin')
@section('title', 'Security')

@section('content')
<h1 class="!text-3xl">Security</h1>
<form method="POST" action="{{ route('admin.security.update') }}" autocomplete="off" class="mt-6 max-w-3xl space-y-8">
    @csrf @method('PUT')

    <div class="card space-y-4 p-5 sm:p-6">
        <h2 class="!text-2xl">Automatic sign-out</h2>
        <p class="text-sm text-ink/80">Admins are signed out after this many minutes without any activity. Choosing "Keep me signed in on this device" at login still keeps that device signed in.</p>
        <div>
            <label for="admin_idle_minutes" class="field-label">Sign out after (minutes idle)</label>
            <input id="admin_idle_minutes" type="number" name="admin_idle_minutes" min="5" max="{{ $serverMax }}" value="{{ old('admin_idle_minutes', $minutes) }}" required class="field-input w-40">
            <p class="mt-1 text-xs text-ink/70">Between 5 and {{ $serverMax }} (the server session limit).</p>
            @error('admin_idle_minutes')<p class="field-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="card space-y-4 p-5 sm:p-6">
        <h2 class="!text-2xl">Sign in with Google</h2>
        <p class="text-sm">Status: <strong class="{{ $googleOn ? 'text-success' : 'text-danger' }}">{{ $googleOn ? 'ON' : 'OFF' }}</strong>. When on, the sign-in page shows a "Sign in with Google" button. It only works for people who already have an admin user here with the same, Google-verified email address. Passwords keep working.</p>
        <ol class="list-decimal space-y-1 pl-5 text-sm text-ink/80">
            <li>In Google Cloud Console create an OAuth client of type <em>Web application</em> (APIs &amp; Services &gt; Credentials).</li>
            <li>Add this under <em>Authorised redirect URIs</em>: <code class="break-all">{{ $redirectUri }}</code></li>
            <li>Paste the Client ID and Client secret below.</li>
        </ol>
        <div>
            <label for="google_client_id" class="field-label">Client ID</label>
            <input id="google_client_id" type="text" name="google_client_id" value="{{ old('google_client_id', $clientId) }}" spellcheck="false" class="field-input font-mono text-sm" placeholder="1234567890-abc.apps.googleusercontent.com">
            @error('google_client_id')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="google_client_secret" class="field-label">Client secret</label>
            <input id="google_client_secret" type="password" name="google_client_secret" autocomplete="new-password" spellcheck="false" class="field-input font-mono text-sm" placeholder="{{ $secretHint ? 'Saved ('.$secretHint.'). Leave blank to keep it.' : 'GOCSPX-...' }}">
            <p class="mt-1 text-xs text-ink/70">Stored encrypted and never shown again.</p>
            @error('google_client_secret')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        @if($clientId || $secretHint)<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="clear_google" value="1"> Remove the saved Google values (switch Google sign-in off)</label>@endif
    </div>

    <button class="btn btn-dark">Save</button>
</form>
@endsection
