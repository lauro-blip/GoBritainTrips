<!doctype html>
<html lang="en-GB">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Sign in | {{ setting('brand_name') }} admin</title>
    @vite(['resources/css/app.css'])
</head>
{{-- Admin sign-in: navy page, centred white card. Email OR username; show/hide password; clear errors; no JS needed to sign in. --}}
<body class="admin-ui flex min-h-screen flex-col items-center justify-center bg-brand p-4">
@php($error = $throttled ?? $errors->first('login') ?: $errors->first('password'))
<main class="w-full max-w-md">
    <div class="mb-6 text-center">
        <img src="{{ asset('img/logo-white.webp') }}" width="210" height="64" alt="{{ setting('brand_name') }}" class="mx-auto h-14 w-auto">
        <p class="mt-3 text-xs font-semibold uppercase tracking-[0.2em] text-white/70">Admin area</p>
    </div>
    <div class="rounded-2xl bg-white p-6 shadow-2xl sm:p-8">
        <h1 class="text-center !text-[28px]">Sign in</h1>
        <p class="mt-1 text-center text-sm text-ink/70">Use your email address or your username.</p>

        @if($error)
            <p id="login-err" class="mt-5 flex items-start gap-2 rounded-lg border border-red-300 bg-red-50 p-3 text-sm text-red-900" role="alert">
                <svg class="mt-0.5 size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5M12 16.5h.01"/></svg>
                <span>{{ $error }}</span>
            </p>
        @endif

        <form method="POST" action="{{ route('admin.login.attempt') }}" class="mt-5 space-y-4" x-data="{ show: false, caps: false }">
            @csrf
            <div>
                <label for="login" class="field-label">Email or username</label>
                <input id="login" name="login" type="text" value="{{ old('login', $login ?? '') }}" required autofocus autocomplete="username" autocapitalize="none" autocorrect="off" spellcheck="false" class="field-input" @if($error) aria-invalid="true" aria-describedby="login-err" @endif>
            </div>
            <div>
                <label for="password" class="field-label">Password</label>
                <div class="relative">
                    <input id="password" name="password" :type="show ? 'text' : 'password'" type="password" required autocomplete="current-password" class="field-input !pr-20" @keyup="caps = $event.getModifierState && $event.getModifierState('CapsLock')" @keydown="caps = $event.getModifierState && $event.getModifierState('CapsLock')">
                    <button type="button" class="absolute inset-y-0 right-0 my-1 mr-1 rounded-md px-3 text-sm font-semibold text-brand hover:bg-surface-alt focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand" @click="show = !show" :aria-pressed="show" aria-controls="password"><span x-text="show ? 'Hide' : 'Show'">Show</span></button>
                </div>
                <p x-show="caps" x-cloak class="mt-1 text-xs text-amber-800" role="status">Caps Lock is on.</p>
            </div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" value="1" class="size-4 accent-brand"> Keep me signed in on this device</label>
            <button class="btn btn-dark w-full">Sign in</button>
        </form>
        @if(\App\Support\GoogleSignIn::enabled())
            <p class="mt-4 text-center text-xs uppercase tracking-wider text-ink/60">or</p>
            <a href="{{ route('admin.google.redirect') }}" class="btn btn-outline mt-3 w-full">Sign in with Google</a>
        @endif
    </div>
    <p class="mt-5 text-center text-sm"><a href="{{ route('home') }}" class="text-white/80 underline underline-offset-4 hover:text-white">&larr; Back to {{ setting('brand_name') }}</a></p>
</main>
@vite(['resources/js/admin.js'])
</body>
</html>
