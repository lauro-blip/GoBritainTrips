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
    {{-- Colours, fonts and button shape from Admin > Design (nothing is added when the brand defaults are in use) --}}
    @if($designCss = \App\Support\Design::css())<style>{!! $designCss !!}</style>@endif
    @if($gtm = setting('gtm_id'))
        <script>window.dataLayer=window.dataLayer||[];(function(w,d,s,l,i){w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ $gtm }}');</script>
    @endif
    @include('partials.tracking-head')
    @stack('head')
</head>
<body class="min-h-screen">
@if(\App\Support\Design::isPreview())
    <div class="fixed inset-x-0 bottom-0 z-[90] flex flex-wrap items-center justify-center gap-3 bg-black px-4 py-2 text-sm text-white md:bottom-auto md:top-0">Previewing an unsaved design (only you can see this). <a class="underline" href="{{ route('admin.design.edit') }}">Back to Design to save or change it</a></div>
@endif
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
