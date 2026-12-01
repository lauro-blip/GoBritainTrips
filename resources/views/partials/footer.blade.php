@php
    $tel = setting('phone_tel');
    $logo = setting('logo') ? asset_img(setting('logo')) : asset('img/logo-white.webp');
@endphp
<footer class="cv-auto bg-brand pb-20 md:pb-0 text-white on-dark">
    <div class="container-x grid gap-10 py-16 sm:grid-cols-2 lg:grid-cols-[1.3fr_1fr_1fr_1.4fr]">
        <div>
            <img src="{{ $logo }}" alt="{{ setting('brand_name') }}" width="556" height="152" class="h-16 w-auto" loading="lazy">
            <p class="mt-4 max-w-xs text-sm leading-relaxed text-white/90">{{ setting('footer_text') }}</p>
        </div>
        <div>
            <p class="mb-4 font-serif text-2xl">Explore</p>
            <ul class="space-y-0.5 text-sm">
                <li><a class="inline-block py-1 hover:text-highlight" href="{{ route('home') }}">Home</a></li>
                <li><a class="inline-block py-1 hover:text-highlight" href="{{ route('destinations.index') }}">Destinations</a></li>
                <li><a class="inline-block py-1 hover:text-highlight" href="{{ route('packages.index') }}">Packages</a></li>
                <li><a class="inline-block py-1 hover:text-highlight" href="{{ route('about') }}">About Us</a></li>
                <li><a class="inline-block py-1 hover:text-highlight" href="{{ route('faqs') }}">FAQs</a></li>
                <li><a class="inline-block py-1 hover:text-highlight" href="{{ route('blog.index') }}">Travel guides</a></li>
                <li><a class="inline-block py-1 hover:text-highlight" href="{{ route('contact') }}">Contact Us</a></li>
            </ul>
        </div>
        <div>
            <p class="mb-4 font-serif text-2xl">Destinations</p>
            <ul class="space-y-0.5 text-sm">
                @foreach(\App\Models\Destination::active()->get() as $d)
                    <li><a class="inline-block py-1 hover:text-highlight" href="{{ url('/'.$d->slug) }}">{{ $d->name }}</a></li>
                @endforeach
            </ul>
            <p class="mb-3 mt-8 font-serif text-2xl">Tour types</p>
            <ul class="space-y-0.5 text-sm">
                @foreach(\App\Models\TourType::active()->get() as $t)
                    <li><a class="inline-block py-1 hover:text-highlight" href="{{ route('tours.show', $t->slug) }}">{{ $t->name }}</a></li>
                @endforeach
            </ul>
        </div>
        <div>
            <p class="mb-4 font-serif text-2xl">Get In Touch</p>
            <address class="space-y-3 break-words text-sm not-italic">
                <p class="flex items-start gap-3"><x-icon name="phone" class="mt-0.5 h-4 w-4 shrink-0" />@if($tel)<a class="hover:text-highlight" href="tel:{{ $tel }}">{{ setting('phone') }}</a>@else<span>{{ setting('phone') }}</span>@endif</p>
                <p class="flex items-start gap-3"><x-icon name="mail" class="mt-0.5 h-4 w-4 shrink-0" /><a class="hover:text-highlight" href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></p>
                @if(setting('address'))<p class="flex items-start gap-3"><x-icon name="map" class="mt-0.5 h-4 w-4 shrink-0" />{{ setting('address') }}</p>@endif
                @if(setting('opening_hours'))<p class="flex items-start gap-3"><x-icon name="clock" class="mt-0.5 h-4 w-4 shrink-0" />{{ setting('opening_hours') }}</p>@endif
            </address>
        </div>
    </div>
    <div class="bg-brand-dark">
        <div class="container-x flex flex-col gap-2 py-5 text-sm sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} {{ company_name() }}. All rights reserved</p>
            <p class="flex gap-5">
                <a class="hover:text-highlight" href="{{ route('terms') }}">Terms &amp; conditions</a>
                <a class="hover:text-highlight" href="{{ route('privacy') }}">Privacy policy</a>
            </p>
        </div>
    </div>
</footer>
