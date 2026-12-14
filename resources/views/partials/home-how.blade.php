@php
    $lines = fn ($key, $n = 2) => collect(explode("\n", $page->text($key)))->map(fn ($l) => trim($l))->filter()->map(fn ($l) => array_pad(array_map('trim', explode('|', $l, $n)), $n, ''))->all();
@endphp
{{-- ============ HOW IT WORKS ============ --}}
<section class="section" aria-labelledby="how-title">
    <div class="container-x">
        <div class="mb-12 flex flex-wrap items-end justify-center gap-6 text-center md:justify-between md:text-left">
            <div class="max-w-2xl">
                <p class="eyebrow">{{ $page->text('how_eyebrow', 'How It Works') }}</p>
                <h2 id="how-title">{{ $page->text('how_title', 'Your Britain Journey Starts Here') }}</h2>
                <p class="mt-4 text-lg text-brand">{{ $page->text('how_text') }}</p>
            </div>
            <button type="button" class="btn btn-primary btn-lg" data-enquiry>Plan My Journey</button>
        </div>
        <ol class="m-carousel grid gap-10 md:grid-cols-3 md:gap-0">
            @foreach($lines('how_items') as $i => [$title, $text])
                <li class="md:px-8 md:first:pl-0 md:last:pr-0 {{ $i ? 'md:border-l md:border-accent/60' : '' }}">
                    <span class="font-serif text-6xl text-accent-ink" aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span>
                    <h3 class="mt-4">{{ $title }}</h3><p class="mt-2">{{ $text }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

