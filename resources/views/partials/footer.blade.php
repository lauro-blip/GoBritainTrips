@php($tel = setting('phone_tel'))
<footer class="bg-brand text-white on-dark">
    <div class="container-x grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-4">
        <div class="sm:col-span-2">
            <p class="font-serif text-2xl font-bold">{{ setting('brand_name') }}</p>
            <p class="mt-3 max-w-md text-white/85">{{ setting('footer_text') }}</p>
        </div>
        <div>
            <p class="mb-3 font-semibold text-accent-light">Explore</p>
            <ul class="space-y-2 text-white/90">
                <li><a class="hover:text-accent-light" href="{{ route('packages.index') }}">Packages</a></li>
                @foreach(\App\Models\TourType::active()->get() as $t)
                    <li><a class="hover:text-accent-light" href="{{ route('tours.show', $t->slug) }}">{{ $t->name }}</a></li>
                @endforeach
                @foreach(\App\Models\Destination::active()->get() as $d)
                    <li><a class="hover:text-accent-light" href="{{ route('destinations.show', $d->slug) }}">{{ $d->name }}</a></li>
                @endforeach
                <li><a class="hover:text-accent-light" href="{{ route('blog.index') }}">Travel guides</a></li>
                <li><a class="hover:text-accent-light" href="{{ route('about') }}">About us</a></li>
            </ul>
        </div>
        <div>
            <p class="mb-3 font-semibold text-accent-light">Get in touch</p>
            <address class="space-y-2 break-words not-italic text-white/90">
                <p><a class="hover:text-accent-light" href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></p>
                <p>@if($tel)<a class="hover:text-accent-light" href="tel:{{ $tel }}">{{ setting('phone') }}</a>@else{{ setting('phone') }}@endif</p>
                @if(setting('address'))<p>{{ setting('address') }}</p>@endif
                @if(setting('opening_hours'))<p>{{ setting('opening_hours') }}</p>@endif
            </address>
        </div>
    </div>
    <div class="border-t border-white/15">
        <div class="container-x flex flex-col gap-2 py-5 text-sm text-white/80 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} {{ company_name() }}. All rights reserved.</p>
            <p class="flex gap-4">
                <a class="underline hover:text-accent-light" href="{{ route('terms') }}">Terms &amp; Conditions</a>
                <a class="underline hover:text-accent-light" href="{{ route('privacy') }}">Privacy Policy</a>
            </p>
        </div>
    </div>
</footer>
