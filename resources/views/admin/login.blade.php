<!doctype html>
<html lang="en-GB">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin login | {{ setting('brand_name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center bg-surface p-4">
<main class="w-full max-w-sm rounded-xl bg-white p-8 shadow-card">
    <h1 class="!text-3xl">Admin login</h1>
    <p class="mb-6 mt-1 text-sm">{{ setting('brand_name') }}</p>
    <form method="POST" action="{{ route('admin.login.attempt') }}" class="space-y-4">
        @csrf
        <div><label for="email" class="field-label">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="field-input"></div>
        <div><label for="password" class="field-label">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password" class="field-input"></div>
        @error('email')<p class="field-error" role="alert">{{ $message }}</p>@enderror
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" value="1" class="h-4 w-4"> Keep me signed in</label>
        <button class="btn btn-dark w-full">Log in</button>
    </form>
</main>
</body>
</html>
