@php
    $tel = setting('phone_tel');
    $tourTypes = \App\Models\TourType::active()->get();
    $destinations = \App\Models\Destination::active()->get();
@endphp
{{-- Top bar: email, phone (tap to call), quote link, enquiry button --}}
<div class="bg-brand text-sm text-white on-dark">
    <div class="container-x flex flex-wrap items-center justify-between gap-x-6 gap-y-1 py-2">
        <div class="flex flex-wrap items-center gap-x-5 gap-y-1">
            <a href="mailto:{{ setting('email') }}" class="inline-flex items-center gap-1.5 hover:text-accent-light"><x-icon name="mail" class="h-4 w-4" /><span class="hidden xs:inline">{{ setting('email') }}</span><span class="xs:hidden">Email</span></a>
            @if($tel)
                <a href="tel:{{ $tel }}" class="inline-flex items-center gap-1.5 font-semibold hover:text-accent-light"><x-icon name="phone" class="h-4 w-4" />{{ setting('phone') }}</a>
            @else
                <span class="inline-flex items-center gap-1.5"><x-icon name="phone" class="h-4 w-4" />{{ setting('phone') }}</span>
            @endif
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('contact') }}" class="hidden underline underline-offset-2 hover:text-accent-light sm:inline">Get Instant Quote</a>
            <button type="button" class="btn btn-primary !min-h-9 !py-1.5" x-data @click="$dispatch('open-enquiry')">Start Your Adventure</button>
        </div>
    </div>
</div>

<header class="sticky top-0 z-40 border-b border-brand/10 bg-white/95 backdrop-blur" x-data="{ open: false }" @keydown.escape="open = false">
    <div class="container-x flex h-16 items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2" aria-label="{{ setting('brand_name') }} home">
            @if(setting('logo'))
                <img src="{{ asset_img(setting('logo')) }}" alt="{{ setting('brand_name') }}" class="h-10 w-auto" height="40">
            @else
                <span class="font-serif text-2xl font-bold tracking-tight text-brand">{{ setting('brand_name') }}</span>
            @endif
        </a>

        <nav class="hidden items-center gap-1 lg:flex" aria-label="Main">
            <div class="relative" x-data="{ sub: false }" @mouseenter="sub = true" @mouseleave="sub = false" @focusout="if (!$el.contains($event.relatedTarget)) sub = false">
                <button type="button" class="flex min-h-11 items-center gap-1 px-3 font-medium text-brand hover:text-success" :aria-expanded="sub" aria-haspopup="true" @click="sub = !sub">
                    Tour types <x-icon name="chevron-down" class="h-4 w-4" />
                </button>
                <ul x-show="sub" x-cloak class="absolute left-0 top-full w-56 rounded-md bg-white p-2 shadow-card ring-1 ring-brand/10">
                    @foreach($tourTypes as $t)
                        <li><a href="{{ route('tours.show', $t->slug) }}" class="block rounded px-3 py-2 hover:bg-surface">{{ $t->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="relative" x-data="{ sub: false }" @mouseenter="sub = true" @mouseleave="sub = false" @focusout="if (!$el.contains($event.relatedTarget)) sub = false">
                <button type="button" class="flex min-h-11 items-center gap-1 px-3 font-medium text-brand hover:text-success" :aria-expanded="sub" aria-haspopup="true" @click="sub = !sub">
                    Destinations <x-icon name="chevron-down" class="h-4 w-4" />
                </button>
                <ul x-show="sub" x-cloak class="absolute left-0 top-full w-56 rounded-md bg-white p-2 shadow-card ring-1 ring-brand/10">
                    @foreach($destinations as $d)
                        <li><a href="{{ route('destinations.show', $d->slug) }}" class="block rounded px-3 py-2 hover:bg-surface">{{ $d->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <a href="{{ route('packages.index') }}" class="px-3 py-2 font-medium text-brand hover:text-success">Packages</a>
            <a href="{{ route('about') }}" class="px-3 py-2 font-medium text-brand hover:text-success">About</a>
            <a href="{{ route('contact') }}" class="px-3 py-2 font-medium text-brand hover:text-success">Contact</a>
        </nav>

        <button type="button" class="inline-flex h-11 w-11 items-center justify-center rounded-md text-brand lg:hidden" @click="open = !open" :aria-expanded="open" aria-controls="mobile-nav" aria-label="Menu">
            <x-icon name="menu" x-show="!open" /><x-icon name="close" x-show="open" x-cloak />
        </button>
    </div>

    <nav id="mobile-nav" x-show="open" x-cloak class="border-t border-brand/10 bg-white lg:hidden" aria-label="Mobile">
        <ul class="container-x space-y-1 py-4">
            @foreach($tourTypes as $t)
                <li><a href="{{ route('tours.show', $t->slug) }}" class="block py-2 font-medium text-brand">{{ $t->name }}</a></li>
            @endforeach
            @foreach($destinations as $d)
                <li><a href="{{ route('destinations.show', $d->slug) }}" class="block py-2 font-medium text-brand">{{ $d->name }}</a></li>
            @endforeach
            <li><a href="{{ route('packages.index') }}" class="block py-2 font-medium text-brand">Packages</a></li>
            <li><a href="{{ route('about') }}" class="block py-2 font-medium text-brand">About</a></li>
            <li><a href="{{ route('contact') }}" class="block py-2 font-medium text-brand">Contact</a></li>
        </ul>
    </nav>
</header>
