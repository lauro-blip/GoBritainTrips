@props(['eyebrow' => null, 'title', 'text' => null, 'image' => 'img/gbt-hero.webp', 'alt' => ''])
{{-- Inner-page banner (live site style): dark photo, uppercase label, big serif title, intro text, Google rating --}}
<section class="relative isolate overflow-hidden bg-brand-dark py-16 text-center text-white on-dark sm:py-24">
    <x-picture :src="$image" :alt="$alt" :eager="true" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover" />
    <div class="absolute inset-0 -z-10 bg-gradient-to-b from-brand-dark/80 via-brand/70 to-brand-dark/85" aria-hidden="true"></div>
    <div class="container-x max-w-3xl">
        @if($eyebrow)<p class="eyebrow">{{ $eyebrow }}</p>@endif
        <h1 class="!text-5xl !text-white sm:!text-6xl">{{ $title }}</h1>
        @if($text)<p class="mx-auto mt-6 text-lg leading-relaxed text-white/95">{{ $text }}</p>@endif
        <p class="mt-8 inline-flex items-center gap-3 text-sm">
            <x-icon name="google" class="h-5 w-5" /><span class="h-5 w-px bg-white/30" aria-hidden="true"></span>
            <span class="flex text-highlight" role="img" aria-label="5 stars">@for($i = 0; $i < 5; $i++)<x-icon name="star-fill" class="h-4 w-4" />@endfor</span>
            <span><strong>{{ setting('rating_score', '4.9/5') }}</strong> Traveler Rating</span>
        </p>
        {{ $slot }}
    </div>
</section>
