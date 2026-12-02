<!doctype html>
<html lang="en-GB" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>document.documentElement.classList.add('js')</script>
    @include('partials.seo', ['seo' => $seo])
    @if(setting('favicon'))<link rel="icon" href="{{ asset_img(setting('favicon')) }}">@endif
    {{-- Preload the LCP image with the SAME srcset the <img> uses, so the browser fetches it only once --}}
    @if($seo->preload && ($pre = picture_info($seo->preload)))
        <link rel="preload" as="image" href="{{ asset_img($seo->preload) }}" imagesrcset="{{ $pre['srcset'] }}" imagesizes="100vw" fetchpriority="high">
    @endif
    <link rel="preload" href="{{ asset('fonts/inter-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/playfair-display-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if($gtm = setting('gtm_id'))
        <script>window.dataLayer=window.dataLayer||[];(function(w,d,s,l,i){w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ $gtm }}');</script>
    @endif
    @include('partials.tracking-head')
    @stack('head')
</head>
<body class="min-h-screen">
@if($gtm)<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtm }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>@endif
<a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:z-[100] focus:rounded focus:bg-white focus:p-3">Skip to main content</a>

@include('partials.topbar')
{{-- The home page puts the header inside its hero (transparent overlay), so it opts out here --}}
@if(! \Illuminate\Support\Facades\View::hasSection('no_header'))
    @include('partials.header')
@endif

<main id="main">
    @yield('content')
</main>

@if(! \Illuminate\Support\Facades\View::hasSection('no_cta'))
    @include('partials.cta')
@endif
@include('partials.footer')
@include('partials.mobile-bar')
@include('partials.enquiry-modal')
@stack('scripts')
</body>
</html>
