@php
    $overlay = $overlay ?? false;   // true on the home page: transparent over the hero, solid navy once scrolled
    $logo = setting('logo') ? asset_img(setting('logo')) : asset('img/logo-white.webp');

    // Mega-menu data (all from the content_pages table, edited in admin > Inner pages)
    $cities = \App\Models\ContentPage::section('city')->get();
    $engCities = $cities->filter(fn ($c) => str_starts_with($c->slug, 'england/'))->sortBy(fn ($c) => $c->slug === 'england/london' ? 0 : 1)->values();
    $walCities = $cities->filter(fn ($c) => str_starts_with($c->slug, 'wales/'))->values();
    $countries = \App\Models\ContentPage::active()->whereIn('slug', ['england', 'wales'])->get()->keyBy('slug');
    $pick = fn (array $slugs) => \App\Models\ContentPage::active()->whereIn('slug', $slugs)->get()->sortBy(fn ($p) => array_search($p->slug, $slugs))->values();
    $engLocs = $pick(['signature-locations/london', 'signature-locations/the-cotswolds', 'signature-locations/stonehenge', 'signature-locations/oxford']);
    $walLocs = $pick(['signature-locations/eryri-snowdonia-national-park', 'signature-locations/conwy-castle', 'signature-locations/pembrokeshire-coast', 'signature-locations/cardiff']);
    $travelers = $pick(['by-traveler/first-time-traveler', 'by-traveler/couples', 'by-traveler/families', 'by-traveler/honeymooners']);
    $styles = $pick(['travel-styles/couples', 'travel-styles/first-time-visitors', 'travel-styles/history-buffs', 'travel-styles/nature-countryside-lovers', 'travel-styles/luxury-seekers', 'travel-styles/solo-travelers']);
    $styleIcons = ['users', 'compass', 'landmark', 'tree', 'diamond', 'map'];
    $about = [
        ['About Us', 'Thoughtfully crafted journeys across Britain, shaped by local knowledge and your travel style.', route('about'), 'img/ip-countryside-walks.webp'],
        ['Meet Our Team', 'Meet the people behind your journey, dedicated to making every trip personal and seamless.', url('/meet-our-team'), 'img/ip-whisky-gin-trails.webp'],
        ['Testimonials', 'Hear from travelers who have explored Britain with us and shared their unforgettable experiences.', route('testimonials'), 'img/ip-castles-history.webp'],
        ['Terms and Conditions', 'Find the essential details about our bookings, travel policies, and journey arrangements.', route('terms'), 'img/ip-cliffs-of-dover.webp'],
    ];
    // Header items (Admin > Menus): order, labels, hidden items and custom links
    $menuItems = collect(\App\Support\Menus::header()['items'])->reject(fn ($i) => $i['hidden'])->values();
    $navHref = ['home' => route('home'), 'destinations' => url('/destinations'), 'vacations' => url('/vacations-experiences'), 'styles' => url('/travel-styles'), 'about' => route('about'), 'contact' => route('contact')];
    $megaKey = ['destinations' => 'dest', 'vacations' => 'vac', 'styles' => 'style', 'about' => 'about'];
    $navBtn = 'nav-link flex min-h-11 items-center gap-1';
    $link = 'block py-2 text-sm font-medium text-brand hover:text-cta';
@endphp
<header x-data="{ open: false, section: null, scrolled: false, menu: null, country: 'england', city: null, cityUrl: '', ptype: '' }" @scroll.window.passive="scrolled = window.scrollY > 80"
        x-trap.noscroll="open" x-effect="document.documentElement.classList.toggle('menu-open', open)" @resize.window="if (window.innerWidth >= 1024) open = false"
        @keydown.escape="open = false; menu = null" @mouseleave="menu = null"
        class="on-dark z-40 w-full transition-colors duration-300 {{ $overlay ? 'absolute left-0 top-0' : 'sticky top-0 bg-brand-dark/95' }}"
        :class="[open && '!fixed inset-0 z-50 flex h-dvh flex-col !bg-brand-dark'{!! $overlay ? ", scrolled ? '!fixed bg-brand-dark/95 shadow-lg' : 'bg-gradient-to-b from-brand-dark/70 to-transparent'" : '' !!}]">
    <div class="container-x flex h-16 shrink-0 items-center justify-between gap-4 sm:h-20">
        <a href="{{ route('home') }}" class="shrink-0" aria-label="{{ setting('brand_name') }} home">
            <img src="{{ $logo }}" alt="{{ setting('brand_name') }}" width="556" height="152" class="h-10 w-auto sm:h-14">
        </a>

        <nav class="hidden items-center lg:flex" aria-label="Main" @focusout="if (!$el.closest('header').contains($event.relatedTarget)) menu = null">
            @foreach($menuItems as $it)
                @php
                    $ik = $it['key'];
                    $href = $ik === 'link' ? \App\Support\Menus::href($it['url']) : $navHref[$ik];
                    $label = $it['label'];
                @endphp
                @if(isset($megaKey[$ik]))
                    @php $key = $megaKey[$ik]; @endphp
                {{-- Label = real link (hover opens the mega menu; on touch screens the first tap opens it, the second follows the link).
                     Chevron = separate toggle so keyboard users can open the menu without leaving the page. --}}
                <div class="flex items-center" @pointerenter="if ($event.pointerType === 'mouse') menu = '{{ $key }}'">
                    <a href="{{ $href }}" class="{{ $navBtn }} !pr-0.5 {{ url()->current() === $href ? '!text-highlight' : '' }}" :class="menu === '{{ $key }}' && '!text-highlight'"
                       @pointerdown="ptype = $event.pointerType"
                       @click="if (ptype !== 'mouse' && ptype !== '' && menu !== '{{ $key }}') { $event.preventDefault(); menu = '{{ $key }}' } ptype = ''">{{ $label }}</a>
                    <button type="button" class="flex min-h-11 items-center pr-2 text-white hover:text-highlight" :class="menu === '{{ $key }}' && '!text-highlight'"
                            :aria-expanded="menu === '{{ $key }}'" aria-label="{{ $label }} menu"
                            @click="menu = menu === '{{ $key }}' ? null : '{{ $key }}'"><x-icon name="chevron-down" class="h-4 w-4 transition" ::class="menu === '{{ $key }}' && 'rotate-180'" /></button>
                </div>
                @else
                    <a href="{{ $href }}" class="nav-link {{ ($ik === 'home' ? request()->routeIs('home') : url()->current() === $href) ? '!text-highlight' : '' }}" @mouseenter="menu = null">{{ $label }}</a>
                @endif
            @endforeach
        </nav>

        <button type="button" class="inline-flex h-11 w-11 items-center justify-center text-white lg:hidden" @click="gbtInit($el.closest('header').querySelector('[data-mnav]')); open = !open; section = null" :aria-expanded="open" aria-controls="mobile-nav" aria-label="Menu">
            <x-icon name="menu" x-show="!open" /><x-icon name="close" x-show="open" x-cloak />
        </button>
    </div>

    {{-- ================= MEGA MENUS (desktop) ================= --}}
    <div class="hidden lg:block" data-mega x-ignore>
        {{-- Destinations: countries, then their cities (Popular Destinations by default) --}}
        <div x-show="menu === 'dest'" x-cloak class="absolute inset-x-0 top-full bg-cream text-ink shadow-xl" @mouseleave="city = null">
            <div class="container-x grid grid-cols-[18rem_1fr_16rem] gap-10 py-8">
                <div>
                    <a href="{{ url('/destinations') }}" class="group flex items-center gap-3"><span class="flex h-11 w-11 items-center justify-center rounded-full bg-success text-white transition group-hover:bg-cta"><x-icon name="compass" class="h-5 w-5" /></span>
                        <span><span class="block font-serif text-xl text-brand group-hover:text-cta">Explore By Country</span><span class="block text-sm text-ink/70">Discover breathtaking countries</span></span></a>
                    <ul class="mt-6 divide-y divide-accent/30 border-y border-accent/30">
                        @foreach(['england' => 'England', 'wales' => 'Wales'] as $k => $n)
                            <li><a href="{{ url('/'.$k) }}" class="flex items-center justify-between py-3 font-display text-sm font-semibold uppercase tracking-wide text-slate hover:text-cta" @mouseenter="country = '{{ $k }}'" :class="country === '{{ $k }}' && 'text-cta'">{{ $n }} <x-icon name="chevron-right" class="h-4 w-4" /></a></li>
                        @endforeach
                    </ul>
                    <a href="{{ url('/destinations') }}" class="mt-5 inline-flex items-center gap-2 font-display text-xs font-semibold uppercase tracking-wider text-cta">View All Destinations <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a>
                </div>
                <div>
                    <a :href="country === 'wales' ? '{{ url('/wales') }}' : '{{ url('/england') }}'" href="{{ url('/england') }}" class="group flex items-center gap-3"><span class="flex h-11 w-11 items-center justify-center rounded-full bg-success text-white transition group-hover:bg-cta"><x-icon name="map" class="h-5 w-5" /></span>
                        <span><span class="block font-serif text-xl text-brand group-hover:text-cta" x-text="country === 'wales' ? 'Wales Destinations' : 'Popular Destinations'">Popular Destinations</span><span class="block text-sm text-ink/70">Find Your Britain Adventure</span></span></a>
                    <ul class="mt-6 grid grid-cols-4 gap-x-6 gap-y-1" x-show="country === 'england'">
                        @foreach($engCities->take(16) as $c)<li><a href="{{ $c->url() }}" class="{{ $link }}" @mouseenter="city = '{{ $c->tile() ? asset_img($c->tile()) : '' }}'; cityUrl = '{{ $c->url() }}'">{{ $c->name }}</a></li>@endforeach
                    </ul>
                    <ul class="mt-6 grid grid-cols-4 gap-x-6 gap-y-1" x-show="country === 'wales'" x-cloak>
                        @foreach($walCities as $c)<li><a href="{{ $c->url() }}" class="{{ $link }}" @mouseenter="city = '{{ $c->tile() ? asset_img($c->tile()) : '' }}'; cityUrl = '{{ $c->url() }}'">{{ $c->name }}</a></li>@endforeach
                    </ul>
                </div>
                {{-- preview photo of the hovered city: clickable (goes to that city; before any hover, to the country page) --}}
                <a :href="cityUrl || (country === 'wales' ? '{{ url('/wales') }}' : '{{ url('/england') }}')" href="{{ url('/destinations') }}" tabindex="-1" aria-hidden="true" class="relative hidden min-h-[11rem] overflow-hidden bg-surface-alt xl:block">
                    <template x-if="city"><img :src="city" alt="" class="absolute inset-0 h-full w-full object-cover" loading="lazy"></template>
                </a>
            </div>
        </div>

        {{-- Vacations & Experiences: signature locations (England, Wales) + by traveler --}}
        <div x-show="menu === 'vac'" x-cloak class="absolute inset-x-0 top-full bg-cream text-ink shadow-xl">
            <div class="container-x grid grid-cols-3 gap-10 py-8">
                @foreach([
                    ['England’s Signature Locations', 'Places That Tell a Story', $engLocs, 'View All locations', url('/signature-locations/england-signature-locations')],
                    ['Wales’ Signature Locations', 'Where Coast Meets Castle', $walLocs, 'View All locations', url('/signature-locations/wales-signature-locations')],
                    ['By Traveler', 'Journeys for every travel style.', $travelers, 'View All Traveler Types', url('/by-traveler')],
                ] as [$h, $sub, $items, $all, $allUrl])
                    <div>
                        <a href="{{ $allUrl }}" class="group flex items-center gap-3"><span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-success text-white transition group-hover:bg-cta"><x-icon name="bookmark" class="h-5 w-5" /></span>
                            <span><span class="block font-serif text-xl text-brand group-hover:text-cta">{{ $h }}</span><span class="block text-sm text-ink/70">{{ $sub }}</span></span></a>
                        <ul class="mt-5 divide-y divide-accent/30 border-b border-accent/30">
                            @foreach($items as $it)
                                <li><a href="{{ $it->url() }}" class="group flex items-center gap-4 py-3">
                                    <span class="h-[3.25rem] w-[4.25rem] shrink-0 overflow-hidden rounded-lg bg-surface-alt">@if($it->tile())<x-picture :src="$it->tile()" alt="" sizes="70px" class="h-full w-full object-cover" />@endif</span>
                                    <span class="flex-1"><span class="block font-display text-sm font-semibold text-slate group-hover:text-cta">{{ $it->name }}</span><span class="block text-xs text-ink/80">{{ $it->nav_tagline }}</span></span>
                                    <x-icon name="chevron-right" class="h-4 w-4 text-slate" /></a></li>
                            @endforeach
                        </ul>
                        <a href="{{ $allUrl }}" class="mt-4 inline-flex items-center gap-2 font-display text-xs font-semibold uppercase tracking-wider text-cta">{{ $all }} <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Travel Styles: pitch panel + six styles --}}
        <div x-show="menu === 'style'" x-cloak class="absolute inset-x-0 top-full bg-cream text-ink shadow-xl">
            <div class="grid grid-cols-[22rem_1fr]">
                <div class="relative isolate flex flex-col justify-center overflow-hidden p-8 text-white">
                    <x-picture src="img/ip-literary-britain.webp" alt="" sizes="360px" class="absolute inset-0 -z-20 h-full w-full object-cover" />
                    <span class="absolute inset-0 -z-10 bg-brand-dark/55" aria-hidden="true"></span>
                    <p class="eyebrow !text-white">Travel Your Way</p>
                    <a href="{{ url('/travel-styles') }}" class="font-serif text-4xl leading-tight after:absolute after:inset-0 hover:text-highlight">See Britain Differently</a>
                    <p class="mt-4 text-sm leading-relaxed">Find a travel style that suits you, from scenic countryside escapes to cultural journeys and thoughtfully tailored holidays across Britain.</p>
                </div>
                <div>
                    <ul class="grid grid-cols-3 divide-x divide-y divide-accent/30">
                        @foreach($styles as $i => $s)
                            <li class="group relative p-6 transition hover:bg-white"><span class="flex h-11 w-11 items-center justify-center rounded-full border border-success text-success transition group-hover:bg-success group-hover:text-white"><x-icon name="{{ $styleIcons[$i] ?? 'compass' }}" class="h-5 w-5" /></span>
                                <p class="mt-4 font-display text-base font-semibold text-brand">{{ $s->name === 'Nature And Countryside Lovers' ? 'Nature & Countryside Lovers' : $s->name }}</p>
                                <p class="mt-2 text-sm text-ink/80">{{ $s->nav_tagline }}</p>
                                <a href="{{ $s->url() }}" class="mt-3 inline-flex items-center gap-2 font-display text-xs font-semibold uppercase tracking-wider text-cta after:absolute after:inset-0">Explore <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a></li>
                        @endforeach
                    </ul>
                    <div class="flex items-center justify-between gap-6 border-t border-accent/30 px-10 py-5">
                        <a href="{{ url('/travel-styles') }}" class="group flex items-center gap-4 text-sm uppercase tracking-wide hover:text-cta"><span class="flex h-11 w-11 items-center justify-center rounded-full border border-success text-success transition group-hover:bg-success group-hover:text-white"><x-icon name="compass" class="h-5 w-5" /></span>Your travel style. Your perfect Britain journey.</a>
                        <a href="{{ url('/travel-styles') }}" class="inline-flex items-center gap-2 border border-cta px-5 py-2.5 font-display text-xs font-semibold uppercase tracking-wider text-cta hover:bg-cta hover:text-white">Explore all journey <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a>
                    </div>
                </div>
            </div>
        </div>

        {{-- About Us --}}
        <div x-show="menu === 'about'" x-cloak class="absolute inset-x-0 top-full bg-cream text-ink shadow-xl">
            <div class="grid grid-cols-[20rem_1fr]">
                <div class="relative isolate flex flex-col justify-center overflow-hidden p-8 text-white">
                    <x-picture src="img/ip-edinburgh-castle.webp" alt="" sizes="320px" class="absolute inset-0 -z-20 h-full w-full object-cover" />
                    <span class="absolute inset-0 -z-10 bg-brand-dark/60" aria-hidden="true"></span>
                    <p class="eyebrow !text-white">Get To Know Us</p>
                    <a href="{{ route('about') }}" class="font-serif text-4xl leading-tight after:absolute after:inset-0 hover:text-highlight">Plan With Peace Of Mind</a>
                    <p class="mt-4 text-sm leading-relaxed">Learn about our team, explore traveler feedback, and review the important details that help make your Britain trip seamless and stress-free.</p>
                </div>
                <ul class="grid grid-cols-4 gap-4 p-5">
                    @foreach($about as [$t, $d, $u, $im])
                        <li class="group relative flex flex-col bg-white transition hover:shadow-card">
                            <span class="block h-44 overflow-hidden"><x-picture :src="$im" alt="" sizes="220px" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" /></span>
                            <div class="flex flex-1 flex-col p-5"><p class="font-serif text-2xl leading-tight text-brand">{{ $t }}</p><p class="mt-3 flex-1 text-sm text-ink/80">{{ $d }}</p>
                                <a href="{{ $u }}" class="mt-4 inline-flex items-center gap-3 font-display text-[11px] font-semibold uppercase tracking-wider text-cta after:absolute after:inset-0">Learn More<span class="sr-only"> about {{ $t }}</span> <x-icon name="arrow-right" class="h-4 w-4 text-brand" /></a></div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    @include('partials.mobile-nav')
</header>
