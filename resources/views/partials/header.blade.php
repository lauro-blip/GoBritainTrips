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
<header x-data="{ open: false, scrolled: false, menu: null, country: 'england', city: null, ptype: '' }" @scroll.window.passive="scrolled = window.scrollY > 80"
        @keydown.escape="open = false; menu = null" @mouseleave="menu = null"
        class="on-dark z-40 w-full transition-colors duration-300 {{ $overlay ? 'absolute left-0 top-0' : 'sticky top-0 bg-brand-dark/95' }}"
        @if($overlay) :class="scrolled ? '!fixed bg-brand-dark/95 shadow-lg' : 'bg-gradient-to-b from-brand-dark/70 to-transparent'" @endif>
    <div class="container-x flex h-16 items-center sm:h-20 justify-between gap-4">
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

        <button type="button" class="inline-flex h-11 w-11 items-center justify-center text-white lg:hidden" @click="open = !open" :aria-expanded="open" aria-controls="mobile-nav" aria-label="Menu">
            <x-icon name="menu" x-show="!open" /><x-icon name="close" x-show="open" x-cloak />
        </button>
    </div>

    {{-- ================= MEGA MENUS (desktop) ================= --}}
    <div class="hidden lg:block">
        {{-- Destinations: countries, then their cities (Popular Destinations by default) --}}
        <div x-show="menu === 'dest'" x-cloak class="absolute inset-x-0 top-full bg-cream text-ink shadow-xl" @mouseleave="city = null">
            <div class="container-x grid grid-cols-[18rem_1fr_16rem] gap-10 py-8">
                <div>
                    <div class="flex items-center gap-3"><span class="flex h-11 w-11 items-center justify-center rounded-full bg-success text-white"><x-icon name="compass" class="h-5 w-5" /></span>
                        <div><p class="font-serif text-xl text-brand">Explore By Country</p><p class="text-sm text-ink/70">Discover breathtaking countries</p></div></div>
                    <ul class="mt-6 divide-y divide-accent/30 border-y border-accent/30">
                        @foreach(['england' => 'England', 'wales' => 'Wales'] as $k => $n)
                            <li><a href="{{ url('/'.$k) }}" class="flex items-center justify-between py-3 font-display text-sm font-semibold uppercase tracking-wide text-slate hover:text-cta" @mouseenter="country = '{{ $k }}'" :class="country === '{{ $k }}' && 'text-cta'">{{ $n }} <x-icon name="chevron-right" class="h-4 w-4" /></a></li>
                        @endforeach
                    </ul>
                    <a href="{{ url('/destinations') }}" class="mt-5 inline-flex items-center gap-2 font-display text-xs font-semibold uppercase tracking-wider text-cta">View All Destinations <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a>
                </div>
                <div>
                    <div class="flex items-center gap-3"><span class="flex h-11 w-11 items-center justify-center rounded-full bg-success text-white"><x-icon name="map" class="h-5 w-5" /></span>
                        <div><p class="font-serif text-xl text-brand" x-text="country === 'wales' ? 'Wales Destinations' : 'Popular Destinations'">Popular Destinations</p><p class="text-sm text-ink/70">Find Your Britain Adventure</p></div></div>
                    <ul class="mt-6 grid grid-cols-4 gap-x-6 gap-y-1" x-show="country === 'england'">
                        @foreach($engCities->take(16) as $c)<li><a href="{{ $c->url() }}" class="{{ $link }}" @mouseenter="city = '{{ $c->tile() ? asset_img($c->tile()) : '' }}'">{{ $c->name }}</a></li>@endforeach
                    </ul>
                    <ul class="mt-6 grid grid-cols-4 gap-x-6 gap-y-1" x-show="country === 'wales'" x-cloak>
                        @foreach($walCities as $c)<li><a href="{{ $c->url() }}" class="{{ $link }}" @mouseenter="city = '{{ $c->tile() ? asset_img($c->tile()) : '' }}'">{{ $c->name }}</a></li>@endforeach
                    </ul>
                </div>
                <div class="relative hidden min-h-[11rem] overflow-hidden bg-surface-alt xl:block">
                    <template x-if="city"><img :src="city" alt="" class="absolute inset-0 h-full w-full object-cover" loading="lazy"></template>
                </div>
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
                        <div class="flex items-center gap-3"><span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-success text-white"><x-icon name="bookmark" class="h-5 w-5" /></span>
                            <div><p class="font-serif text-xl text-brand">{{ $h }}</p><p class="text-sm text-ink/70">{{ $sub }}</p></div></div>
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
                    <p class="font-serif text-4xl leading-tight">See Britain Differently</p>
                    <p class="mt-4 text-sm leading-relaxed">Find a travel style that suits you, from scenic countryside escapes to cultural journeys and thoughtfully tailored holidays across Britain.</p>
                </div>
                <div>
                    <ul class="grid grid-cols-3 divide-x divide-y divide-accent/30">
                        @foreach($styles as $i => $s)
                            <li class="p-6"><span class="flex h-11 w-11 items-center justify-center rounded-full border border-success text-success"><x-icon name="{{ $styleIcons[$i] ?? 'compass' }}" class="h-5 w-5" /></span>
                                <p class="mt-4 font-display text-base font-semibold text-brand">{{ $s->name === 'Nature And Countryside Lovers' ? 'Nature & Countryside Lovers' : $s->name }}</p>
                                <p class="mt-2 text-sm text-ink/80">{{ $s->nav_tagline }}</p>
                                <a href="{{ $s->url() }}" class="mt-3 inline-flex items-center gap-2 font-display text-xs font-semibold uppercase tracking-wider text-cta">Explore <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a></li>
                        @endforeach
                    </ul>
                    <div class="flex items-center justify-between gap-6 border-t border-accent/30 px-10 py-5">
                        <p class="flex items-center gap-4 text-sm uppercase tracking-wide"><span class="flex h-11 w-11 items-center justify-center rounded-full border border-success text-success"><x-icon name="compass" class="h-5 w-5" /></span>Your travel style. Your perfect Britain journey.</p>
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
                    <p class="font-serif text-4xl leading-tight">Plan With Peace Of Mind</p>
                    <p class="mt-4 text-sm leading-relaxed">Learn about our team, explore traveler feedback, and review the important details that help make your Britain trip seamless and stress-free.</p>
                </div>
                <ul class="grid grid-cols-4 gap-4 p-5">
                    @foreach($about as [$t, $d, $u, $im])
                        <li class="flex flex-col bg-white">
                            <x-picture :src="$im" alt="" sizes="220px" class="h-44 w-full object-cover" />
                            <div class="flex flex-1 flex-col p-5"><p class="font-serif text-2xl leading-tight text-brand">{{ $t }}</p><p class="mt-3 flex-1 text-sm text-ink/80">{{ $d }}</p>
                                <a href="{{ $u }}" class="mt-4 inline-flex items-center gap-3 font-display text-[11px] font-semibold uppercase tracking-wider text-cta">Learn More<span class="sr-only"> about {{ $t }}</span> <x-icon name="arrow-right" class="h-4 w-4 text-brand" /></a></div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    {{-- ================= MOBILE NAV ================= --}}
    <nav id="mobile-nav" x-show="open" x-cloak class="max-h-[80vh] overflow-y-auto border-t border-white/10 bg-brand-dark lg:hidden" aria-label="Mobile">
        <ul class="container-x space-y-1 pb-24 pt-4 font-display text-sm uppercase tracking-wide">
            @php
                $mobileGroups = [
                    'destinations' => [[['England', url('/england')], ['Wales', url('/wales')]], $cities],
                    'vacations' => [[['England’s Signature Locations', url('/signature-locations/england-signature-locations')], ['Wales’ Signature Locations', url('/signature-locations/wales-signature-locations')], ['By Traveler', url('/by-traveler')], ['All packages', route('packages.index')]], collect()],
                    'styles' => [$styles->map(fn ($s) => [$s->name, $s->url()])->all(), collect()],
                    'about' => [[['Meet Our Team', url('/meet-our-team')], ['Testimonials', route('testimonials')], ['FAQs', route('faqs')], ['Terms and Conditions', route('terms')]], collect()],
                ];
            @endphp
            @foreach($menuItems as $it)
                @php
                    $ik = $it['key'];
                    $href = $ik === 'link' ? \App\Support\Menus::href($it['url']) : $navHref[$ik];
                    $label = $it['label'];
                @endphp
                @if(isset($mobileGroups[$ik]))
                    @php [$subs, $more] = $mobileGroups[$ik]; @endphp
                <li x-data="{ o: false }">
                    <div class="flex items-center justify-between"><a href="{{ $href }}" class="block flex-1 py-2.5">{{ $label }}</a>
                        <button type="button" class="flex h-11 w-11 items-center justify-center" @click="o = !o" :aria-expanded="o" aria-label="{{ $label }} submenu"><x-icon name="chevron-down" class="h-5 w-5 transition" ::class="o && 'rotate-180'" /></button></div>
                    <ul x-show="o" x-cloak class="space-y-0.5 pb-2 pl-4 normal-case tracking-normal text-white/85">
                        @foreach($subs as [$sl, $su])<li><a href="{{ $su }}" class="block py-2">{{ $sl }}</a></li>@endforeach
                        @foreach($more as $c)<li><a href="{{ $c->url() }}" class="block py-1.5 pl-3 text-white/70">{{ $c->name }}</a></li>@endforeach
                    </ul>
                </li>
                @else
                    <li><a href="{{ $href }}" class="block py-2.5">{{ $label }}</a></li>
                @endif
            @endforeach
        </ul>
    </nav>
</header>
