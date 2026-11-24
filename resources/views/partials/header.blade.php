@php
    $overlay = $overlay ?? false;   // true on the home page: transparent over the hero, solid navy once scrolled
    $tourTypes = \App\Models\TourType::active()->get();
    $destinations = \App\Models\Destination::active()->get();
    $logo = setting('logo') ? asset_img(setting('logo')) : asset('img/logo-white.webp');
@endphp
<header x-data="{ open: false, scrolled: false }" @scroll.window.passive="scrolled = window.scrollY > 80" @keydown.escape="open = false"
        class="on-dark z-40 w-full transition-colors duration-300 {{ $overlay ? 'absolute left-0 top-0' : 'sticky top-0 bg-brand-dark/95' }}"
        @if($overlay) :class="scrolled ? '!fixed bg-brand-dark/95 shadow-lg' : 'bg-gradient-to-b from-brand-dark/70 to-transparent'" @endif>
    <div class="container-x flex h-20 items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="shrink-0" aria-label="{{ setting('brand_name') }} home">
            <img src="{{ $logo }}" alt="{{ setting('brand_name') }}" width="556" height="152" class="h-12 w-auto sm:h-14">
        </a>

        <nav class="hidden items-center lg:flex" aria-label="Main">
            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? '!text-highlight' : '' }}">Home</a>

            <div class="relative" x-data="{ sub: false }" @mouseenter="sub = true" @mouseleave="sub = false" @focusout="if (!$el.contains($event.relatedTarget)) sub = false">
                <button type="button" class="nav-link flex min-h-11 items-center gap-1" :aria-expanded="sub" aria-haspopup="true" @click="sub = !sub">Destinations <x-icon name="chevron-down" class="h-4 w-4" /></button>
                <ul x-show="sub" x-cloak class="absolute left-0 top-full w-56 bg-brand-dark p-2 shadow-card ring-1 ring-white/10">
                    <li><a href="{{ route('destinations.index') }}" class="block px-3 py-2 text-sm hover:text-highlight">All destinations</a></li>
                    @foreach($destinations as $d)<li><a href="{{ route('destinations.show', $d->slug) }}" class="block px-3 py-2 text-sm hover:text-highlight">{{ $d->name }}</a></li>@endforeach
                </ul>
            </div>

            <div class="relative" x-data="{ sub: false }" @mouseenter="sub = true" @mouseleave="sub = false" @focusout="if (!$el.contains($event.relatedTarget)) sub = false">
                <button type="button" class="nav-link flex min-h-11 items-center gap-1" :aria-expanded="sub" aria-haspopup="true" @click="sub = !sub">Vacations &amp; Experiences <x-icon name="chevron-down" class="h-4 w-4" /></button>
                <ul x-show="sub" x-cloak class="absolute left-0 top-full w-64 bg-brand-dark p-2 shadow-card ring-1 ring-white/10">
                    <li><a href="{{ route('packages.index') }}" class="block px-3 py-2 text-sm hover:text-highlight">All packages</a></li>
                    @foreach($tourTypes as $t)<li><a href="{{ route('tours.show', $t->slug) }}" class="block px-3 py-2 text-sm hover:text-highlight">{{ $t->name }}</a></li>@endforeach
                </ul>
            </div>

            <div class="relative" x-data="{ sub: false }" @mouseenter="sub = true" @mouseleave="sub = false" @focusout="if (!$el.contains($event.relatedTarget)) sub = false">
                <button type="button" class="nav-link flex min-h-11 items-center gap-1" :aria-expanded="sub" aria-haspopup="true" @click="sub = !sub">About Us <x-icon name="chevron-down" class="h-4 w-4" /></button>
                <ul x-show="sub" x-cloak class="absolute left-0 top-full w-56 bg-brand-dark p-2 shadow-card ring-1 ring-white/10">
                    <li><a href="{{ route('about') }}" class="block px-3 py-2 text-sm hover:text-highlight">About us</a></li>
                    <li><a href="{{ route('testimonials') }}" class="block px-3 py-2 text-sm hover:text-highlight">Testimonials</a></li>
                    <li><a href="{{ route('faqs') }}" class="block px-3 py-2 text-sm hover:text-highlight">FAQs</a></li>
                </ul>
            </div>

            <a href="{{ route('contact') }}" class="nav-link">Contact Us</a>
        </nav>

        <button type="button" class="inline-flex h-11 w-11 items-center justify-center text-white lg:hidden" @click="open = !open" :aria-expanded="open" aria-controls="mobile-nav" aria-label="Menu">
            <x-icon name="menu" x-show="!open" /><x-icon name="close" x-show="open" x-cloak />
        </button>
    </div>

    <nav id="mobile-nav" x-show="open" x-cloak class="border-t border-white/10 bg-brand-dark lg:hidden" aria-label="Mobile">
        <ul class="container-x space-y-1 py-4 font-display text-sm uppercase tracking-wide">
            <li><a href="{{ route('home') }}" class="block py-2.5">Home</a></li>
            <li><a href="{{ route('destinations.index') }}" class="block py-2.5">Destinations</a></li>
            @foreach($destinations as $d)<li><a href="{{ route('destinations.show', $d->slug) }}" class="block py-2 pl-4 text-white/80 normal-case tracking-normal">{{ $d->name }}</a></li>@endforeach
            <li><a href="{{ route('packages.index') }}" class="block py-2.5">Vacations &amp; Experiences</a></li>
            @foreach($tourTypes as $t)<li><a href="{{ route('tours.show', $t->slug) }}" class="block py-2 pl-4 text-white/80 normal-case tracking-normal">{{ $t->name }}</a></li>@endforeach
            <li><a href="{{ route('about') }}" class="block py-2.5">About Us</a></li>
            <li><a href="{{ route('testimonials') }}" class="block py-2 pl-4 text-white/80 normal-case tracking-normal">Testimonials</a></li>
            <li><a href="{{ route('faqs') }}" class="block py-2 pl-4 text-white/80 normal-case tracking-normal">FAQs</a></li>
            <li><a href="{{ route('contact') }}" class="block py-2.5">Contact Us</a></li>
        </ul>
    </nav>
</header>
