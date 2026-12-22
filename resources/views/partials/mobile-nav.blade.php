{{-- ================= MOBILE NAV (below lg) =================
     Full-screen panel under the logo row. One section open at a time; the page behind is scroll-locked (x-trap on the header)
     and the sticky quote bar is hidden (html.menu-open). Items and order come from Admin > Menus. --}}
@php
    $cityPairs = fn ($list) => $list->map(fn ($c) => [$c->name, $c->url()])->all();
    $pagePairs = fn ($list) => $list->map(fn ($p) => [$p->name === 'Nature And Countryside Lovers' ? 'Nature & Countryside Lovers' : $p->name, $p->url()])->all();
    // group => blocks of [heading|null, heading url|null, [[label, url]...], two columns?]
    $groups = [
        'destinations' => [
            ['England', url('/england'), $cityPairs($engCities), true],
            ['Wales', url('/wales'), $cityPairs($walCities), true],
        ],
        'vacations' => [
            ['England’s Signature Locations', url('/signature-locations/england-signature-locations'), $pagePairs($engLocs), false],
            ['Wales’ Signature Locations', url('/signature-locations/wales-signature-locations'), $pagePairs($walLocs), false],
            ['By Traveler', url('/by-traveler'), $pagePairs($travelers), false],
            [null, null, [['All packages', route('packages.index')]], false],
        ],
        'styles' => [[null, null, $pagePairs($styles), false]],
        'about' => [[null, null, [['Meet Our Team', url('/meet-our-team')], ['Testimonials', route('testimonials')], ['FAQs', route('faqs')], ['Terms and Conditions', route('terms')]], false]],
    ];
    $overview = ['destinations' => 'All destinations', 'vacations' => 'All vacations & experiences', 'styles' => 'All travel styles', 'about' => 'About us'];
    $tel = setting('phone_tel');
    $email = setting('email');
@endphp
<nav id="mobile-nav" data-mnav x-ignore x-show="open" x-cloak x-transition.opacity.duration.200ms class="flex min-h-0 flex-1 flex-col border-t border-white/10 bg-brand-dark text-white lg:hidden" aria-label="Mobile">
    <ul class="min-h-0 flex-1 divide-y divide-white/10 overflow-y-auto overscroll-contain px-[15px] md:px-[60px]">
        @foreach($menuItems as $it)
            @php
                $ik = $it['key'];
                $href = $ik === 'link' ? \App\Support\Menus::href($it['url']) : $navHref[$ik];
                $current = $ik === 'home' ? request()->routeIs('home') : url()->current() === $href;
            @endphp
            @if(isset($groups[$ik]))
                <li>
                    <button type="button" class="flex min-h-14 w-full items-center justify-between gap-3 text-left font-display text-sm font-semibold uppercase tracking-wide"
                            :class="section === '{{ $ik }}' && 'text-highlight'" :aria-expanded="(section === '{{ $ik }}').toString()" aria-controls="m-{{ $ik }}"
                            @click="section = section === '{{ $ik }}' ? null : '{{ $ik }}'">
                        {{ $it['label'] }}
                        <x-icon name="chevron-down" class="h-5 w-5 shrink-0 transition-transform" ::class="section === '{{ $ik }}' && 'rotate-180'" />
                    </button>
                    <div id="m-{{ $ik }}" x-show="section === '{{ $ik }}'" x-cloak class="pb-4">
                        <a href="{{ $href }}" class="flex min-h-11 items-center gap-2 text-sm font-semibold text-highlight">{{ $overview[$ik] }} <x-icon name="arrow-right" class="h-4 w-4" /></a>
                        @foreach($groups[$ik] as [$heading, $headingUrl, $links, $twoCols])
                            @if($heading)
                                <a href="{{ $headingUrl }}" class="mt-3 flex min-h-11 items-center justify-between border-b border-white/10 font-serif text-lg">{{ $heading }} <x-icon name="chevron-right" class="h-4 w-4" /></a>
                            @endif
                            <ul class="{{ $twoCols ? 'grid grid-cols-2 gap-x-4' : '' }}">
                                @foreach($links as [$label, $url])<li><a href="{{ $url }}" class="flex min-h-11 items-center text-[15px] text-white/85">{{ $label }}</a></li>@endforeach
                            </ul>
                        @endforeach
                    </div>
                </li>
            @else
                <li><a href="{{ $href }}" class="flex min-h-14 items-center font-display text-sm font-semibold uppercase tracking-wide {{ $current ? 'text-highlight' : '' }}" @if($current) aria-current="page" @endif>{{ $it['label'] }}</a></li>
            @endif
        @endforeach
    </ul>

    <div class="border-t border-white/10 px-[15px] py-4 md:px-[60px]">
        <button type="button" class="btn btn-primary btn-lg w-full" data-enquiry @click="open = false">Get my free quote</button>
        <div class="mt-3 flex flex-wrap items-center justify-center gap-x-6 text-sm">
            @if($tel)<a href="tel:{{ $tel }}" class="inline-flex min-h-11 items-center gap-2"><x-icon name="phone" class="h-4 w-4" />{{ setting('phone') }}</a>@endif
            @if($email && ! str_contains($email, '[CONFIRM'))<a href="mailto:{{ $email }}" class="inline-flex min-h-11 items-center gap-2"><x-icon name="mail" class="h-4 w-4" />{{ $email }}</a>@endif
        </div>
    </div>
</nav>
