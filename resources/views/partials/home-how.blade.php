@php
    $lines = fn ($key, $n = 2) => collect(explode("\n", $page->text($key)))->map(fn ($l) => trim($l))->filter()->map(fn ($l) => array_pad(array_map('trim', explode('|', $l, $n)), $n, ''))->all();
    $howIcons = ['map', 'calendar', 'mail'];   // one per step: destinations, plans, quote
@endphp
{{-- ============ HOW IT WORKS ============
     Centred heading; three steps joined by a dashed line through the numbered circles (desktop); quote button underneath.
     Phones: the steps are a carousel (the line is hidden). --}}
<section class="section cv-auto" aria-labelledby="how-title">
    <div class="container-x">
        <x-section-heading id="how-title" :eyebrow="$page->text('how_eyebrow', 'How It Works')" :title="$page->text('how_title', 'Your Britain Journey Starts Here')" :subtitle="$page->text('how_text')" />

        <ol class="m-carousel relative mt-14 grid gap-5 md:grid-cols-3 md:gap-8">
            {{-- connecting line behind the number circles --}}
            <span class="pointer-events-none absolute left-[16.7%] right-[16.7%] top-9 hidden border-t-2 border-dashed border-accent/70 md:block" aria-hidden="true"></span>
            @foreach($lines('how_items') as $i => [$title, $text])
                <li class="group relative flex flex-col items-center bg-surface px-7 pb-9 pt-7 text-center transition duration-300 hover:-translate-y-1 hover:bg-white hover:shadow-card md:bg-transparent md:pt-0 md:hover:bg-surface">
                    <span class="relative flex h-[4.5rem] w-[4.5rem] items-center justify-center rounded-full border-4 border-white bg-brand font-serif text-3xl text-accent shadow-card transition-colors duration-300 group-hover:bg-accent group-hover:text-brand-dark" aria-hidden="true">{{ $i + 1 }}</span>
                    <span class="mt-5 flex h-10 w-10 items-center justify-center rounded-full border border-success text-success"><x-icon :name="$howIcons[$i] ?? 'compass'" class="h-5 w-5" /></span>
                    <h3 class="mt-4 !text-2xl !leading-tight">{{ $title }}</h3>
                    <p class="mt-3 text-[15px] leading-relaxed">{{ $text }}</p>
                </li>
            @endforeach
        </ol>

        <div class="mt-10 text-center">
            <button type="button" class="btn btn-primary btn-lg" data-enquiry>Plan My Journey</button>
            <p class="mt-3 text-sm text-ink">Free. No obligation. Takes less than a minute.</p>
        </div>
    </div>
</section>
