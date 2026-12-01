@php
    $lines = fn ($key, $n = 2) => collect(explode("\n", $page->text($key)))->map(fn ($l) => trim($l))->filter()->map(fn ($l) => array_pad(array_map('trim', explode('|', $l, $n)), $n, ''))->all();
@endphp
{{-- ============ WHY CHOOSE US ============ --}}
<section class="section bg-cream" aria-labelledby="why-title">
    <div class="container-x">
        <x-section-heading id="why-title" :eyebrow="$page->text('why_eyebrow', 'Our Difference')" :title="$page->text('why_title', 'Why Choose Britain Trips')" :subtitle="$page->text('why_text')" />
        <ul class="m-carousel grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($lines('why_items', 5) as [$title, $text, $icon, $stat, $label])
                <li class="flex flex-col bg-brand-soft p-7 text-white on-dark">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-white/10 text-accent"><x-icon :name="$icon ?: 'compass'" class="h-7 w-7" /></span>
                    <h3 class="mt-6 !text-[28px] !text-white">{{ $title }}</h3>
                    <p class="mt-3 flex-1 text-sm leading-relaxed text-white/90">{{ $text }}</p>
                    @if($stat)<p class="mt-5 flex items-baseline gap-2 border-t border-white/20 pt-4"><span class="font-serif text-3xl text-accent">{{ $stat }}</span><span class="text-sm">{{ $label }}</span></p>@endif
                </li>
            @endforeach
        </ul>
    </div>
</section>

