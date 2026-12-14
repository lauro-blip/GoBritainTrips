@php
    $lines = fn ($key, $n = 2) => collect(explode("\n", $page->text($key)))->map(fn ($l) => trim($l))->filter()->map(fn ($l) => array_pad(array_map('trim', explode('|', $l, $n)), $n, ''))->all();
@endphp
{{-- ============ WHY CHOOSE US ============
     Desktop: intro + button on the left, a 2x2 grid of cards on the right. Phones: centred intro, cards as a carousel. --}}
<section class="section bg-cream" aria-labelledby="why-title">
    <div class="container-x grid items-start gap-10 lg:grid-cols-12 lg:gap-14">
        <div class="text-center lg:col-span-4 lg:sticky lg:top-28 lg:text-left">
            <p class="eyebrow">{{ $page->text('why_eyebrow', 'Our Difference') }}</p>
            <h2 id="why-title">{{ $page->text('why_title', 'Why Choose Britain Trips') }}</h2>
            @if($page->text('why_text'))<p class="mt-4 text-lg text-ink">{{ $page->text('why_text') }}</p>@endif
            <p class="mt-8"><button type="button" class="btn btn-primary btn-lg" data-enquiry>Get my free quote</button></p>
        </div>
        <ul class="m-carousel grid gap-5 sm:grid-cols-2 lg:col-span-8 lg:gap-6">
            @foreach($lines('why_items', 5) as $i => [$title, $text, $icon, $stat, $label])
                <li class="group relative flex flex-col overflow-hidden bg-brand-soft p-7 text-white on-dark transition duration-300 hover:-translate-y-1 hover:shadow-card lg:p-9">
                    <span class="absolute inset-x-0 top-0 h-1 origin-left scale-x-[.25] bg-accent transition-transform duration-500 group-hover:scale-x-100" aria-hidden="true"></span>
                    <div class="flex items-start justify-between gap-4">
                        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full border border-accent/60 bg-white/10 text-accent transition-colors group-hover:bg-accent group-hover:text-brand-dark"><x-icon :name="$icon ?: 'compass'" class="h-7 w-7" /></span>
                        <span class="select-none font-serif text-5xl leading-none text-white/35" aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span>
                    </div>
                    <h3 class="mt-6 !text-[26px] !leading-tight !text-white">{{ $title }}</h3>
                    <p class="mt-3 flex-1 text-[15px] leading-relaxed text-white/90">{{ $text }}</p>
                    @if($stat)
                        <p class="mt-6 flex items-baseline gap-3 border-t border-white/20 pt-5">
                            <span class="font-serif text-4xl leading-none text-accent">{{ $stat }}</span>
                            <span class="text-xs font-semibold uppercase tracking-wider text-white/85">{{ $label }}</span>
                        </p>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
</section>
