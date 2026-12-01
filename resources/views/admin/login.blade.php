<!doctype html>
<html lang="en-GB">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin login | {{ setting('brand_name') }}</title>
    @vite(['resources/css/app.css'])
</head>
{{-- Same look as the goaustriatours.com admin login: navy page, centred white card --}}
<body class="admin-ui flex min-h-screen items-center justify-center bg-brand p-4">
<main class="w-full max-w-sm space-y-4 rounded-2xl bg-white p-8 shadow-2xl">
    <h1 class="text-center !text-[32px]">Admin login</h1>
    <p class="!mt-1 text-center text-sm text-ink/70">{{ setting('brand_name') }}</p>
    <form method="POST" action="{{ route('admin.login.attempt') }}" class="space-y-4">
        @csrf
        <div><label for="email" class="field-label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="field-input" @error('email') aria-invalid="true" aria-describedby="login-err" @enderror></div>
        <div><label for="password" class="field-label">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password" class="field-input"></div>
        @error('email')<p id="login-err" class="field-error" role="alert">{{ $message }}</p>@enderror
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" value="1" class="size-4 accent-brand"> Keep me signed in</label>
        <button class="btn btn-dark w-full">Sign in</button>
    </form>
</main>
</body>
</html>
