<!doctype html>
<html lang="en-GB">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') | {{ setting('brand_name') }} admin</title>
    @vite(['resources/css/app.css', 'resources/js/admin.js'])
</head>
<body class="min-h-screen bg-surface">
@php
    $nav = [
        'Overview' => [['admin.dashboard', 'Dashboard'], ['admin.enquiries.index', 'Enquiries']],
        'Content' => [['admin.packages.index', 'Packages'], ['admin.tour-types.index', 'Tour types'], ['admin.destinations.index', 'Destinations'],
            ['admin.quiz.index', 'Quiz'], ['admin.pages.index', 'Pages'], ['admin.home-items.index', 'Home blocks'], ['admin.content-pages.index', 'Inner pages'], ['admin.testimonials.index', 'Testimonials'], ['admin.faqs.index', 'FAQs'], ['admin.blog.index', 'Blog'], ['admin.media.index', 'Media']],
        'Site' => [['admin.settings.edit', 'Site settings'], ['admin.users.index', 'Admin users']],
    ];
@endphp
<div class="lg:flex">
    <aside class="bg-brand text-white lg:fixed lg:inset-y-0 lg:w-60 lg:overflow-y-auto" x-data="{ open: false }">
        <div class="flex items-center justify-between px-4 py-4">
            <a href="{{ route('admin.dashboard') }}" class="font-serif text-xl font-bold">{{ setting('brand_name') }}</a>
            <button type="button" class="rounded p-2 lg:hidden" @click="open = !open" :aria-expanded="open" aria-label="Menu"><x-icon name="menu" /></button>
        </div>
        <nav class="px-2 pb-4 lg:block" :class="open ? 'block' : 'hidden lg:block'" aria-label="Admin">
            @foreach($nav as $group => $links)
                <p class="mt-4 px-3 text-xs font-semibold uppercase tracking-widest text-accent-light">{{ $group }}</p>
                @foreach($links as [$route, $label])
                    <a href="{{ route($route) }}" @class(['block rounded px-3 py-2 text-sm hover:bg-white/10', 'bg-white/15 font-semibold' => request()->routeIs(Str::beforeLast($route, '.').'.*')])>{{ $label }}</a>
                @endforeach
            @endforeach
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="mt-4 block rounded px-3 py-2 text-sm hover:bg-white/10">View site &nearr;</a>
            <form method="POST" action="{{ route('admin.logout') }}" class="mt-2">@csrf
                <button class="w-full rounded px-3 py-2 text-left text-sm hover:bg-white/10">Log out ({{ auth('admin')->user()->name }})</button>
            </form>
        </nav>
    </aside>

    <main class="min-w-0 flex-1 p-4 sm:p-8 lg:ml-60">
        @if(session('status'))<div class="mb-4 rounded-md bg-success/10 p-3 font-medium text-success" role="status">{{ session('status') }}</div>@endif
        @if(session('error'))<div class="mb-4 rounded-md bg-danger/10 p-3 font-medium text-danger" role="alert">{{ session('error') }}</div>@endif
        @if($errors->any())
            <div class="mb-4 rounded-md bg-danger/10 p-3 text-danger" role="alert"><p class="font-semibold">Please fix the following:</p>
                <ul class="list-disc pl-5 text-sm">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif
        @yield('content')
    </main>
</div>
</body>
</html>
