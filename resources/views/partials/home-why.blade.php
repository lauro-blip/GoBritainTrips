@php
    $lines = fn ($key, $n = 2) => collect(explode("\n", $page->text($key)))->map(fn ($l) => trim($l))->filter()->map(fn ($l) => array_pad(array_map('trim', explode('|', $l, $n)), $n, ''))->all();
@endphp
{{-- ============ WHY CHOOSE US ============
     Centred heading, four white cards with a navy icon badge straddling the top edge, stat strip at the bottom,
     then a navy banner with the rating and the quote button. Phones: the cards are a carousel. --}}
<section class="section bg-cream cv-auto" aria-labelledby="why-title">
    <div class="container-x">
        <x-section-heading id="why-title" :eyebrow="$page->text('why_eyebrow', 'Our Difference')" :title="$page->text('why_title', 'Why Choose Britain Trips')" :subtitle="$page->text('why_text')" />

        <ul class="m-carousel mt-14 grid gap-x-5 gap-y-14 pt-7 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($lines('why_items', 5) as $i => [$title, $text, $icon, $stat, $label])
                <li class="group relative flex flex-col items-center bg-white px-6 pt-12 max-sm:mt-8 max-sm:mb-2 text-center shadow-card transition duration-300 hover:-translate-y-1.5">
                    <span class="absolute -top-7 left-1/2 flex h-14 w-14 -translate-x-1/2 items-center justify-center rounded-full border-4 border-cream bg-brand text-accent shadow-card transition-colors duration-300 group-hover:bg-accent group-hover:text-brand-dark"><x-icon :name="$icon ?: 'compass'" class="h-6 w-6" /></span>
                    <h3 class="!text-2xl !leading-tight !text-brand">{{ $title }}</h3>
                    <span class="mt-3 block h-0.5 w-10 bg-accent transition-all duration-500 group-hover:w-20" aria-hidden="true"></span>
                    <p class="mt-4 flex-1 pb-7 text-[15px] leading-relaxed text-ink">{{ $text }}</p>
                    @if($stat)
                        <p class="-mx-6 flex w-[calc(100%+3rem)] items-baseline justify-center gap-2 bg-surface px-4 py-4 transition-colors duration-300 group-hover:bg-brand">
                            <span class="font-serif text-3xl leading-none text-accent-ink transition-colors group-hover:text-accent">{{ $stat }}</span>
                            <span class="text-xs font-semibold uppercase tracking-wider text-brand transition-colors group-hover:text-white">{{ $label }}</span>
                        </p>
                    @else
                        <span class="-mx-6 block h-14 w-[calc(100%+3rem)] bg-surface" aria-hidden="true"></span>
                    @endif
                </li>
            @endforeach
        </ul>

        <div class="on-dark mt-12 flex flex-col items-center justify-between gap-5 bg-brand px-6 py-6 text-center text-white sm:px-10 md:flex-row md:text-left">
            <p class="flex flex-wrap items-center justify-center gap-x-4 gap-y-2 md:justify-start">
                <span class="flex text-highlight" role="img" aria-label="5 stars">@for($i = 0; $i < 5; $i++)<x-icon name="star-fill" class="h-5 w-5" />@endfor</span>
                <span class="font-serif text-3xl text-accent">{{ setting('rating_score', '4.9/5') }}</span>
                <span class="text-sm font-semibold uppercase tracking-wider text-white/90">Traveler Rating</span>
            </p>
            <p class="hidden text-white/85 lg:block">Tell us what you have in mind and we will plan the rest.</p>
            <button type="button" class="btn btn-primary btn-lg shrink-0" data-enquiry>Get my free quote</button>
        </div>
    </div>
</section>
