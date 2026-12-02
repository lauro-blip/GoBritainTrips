{{-- Home: trust strip. Built only from Admin > Trust & tracking; blank or "[CONFIRM" values never show. --}}
@php
    $clean = fn ($v) => ($v = trim((string) $v)) !== '' && ! str_contains($v, '[CONFIRM') ? $v : '';
    $marks = collect(range(1, 4))->map(fn ($n) => [
        'label' => $clean(setting("trust_mark_{$n}_label")), 'logo' => $clean(setting("trust_mark_{$n}_logo")), 'url' => $clean(setting("trust_mark_{$n}_url")),
    ])->filter(fn ($m) => $m['label'] !== '' || $m['logo'] !== '')->values();
    $established = $clean(setting('established_line'));
    $reviewText = $clean(setting('review_summary'));
    $reviewUrl = $clean(setting('review_url'));
@endphp
@if($marks->isNotEmpty() || $established !== '' || $reviewText !== '')
<section class="border-b border-accent/30 bg-surface" aria-label="Why you can trust us">
    <div class="container-x flex flex-col items-center gap-4 py-6 text-center md:flex-row md:flex-wrap md:justify-center md:gap-x-10">
        @if($established !== '')<p class="font-serif text-lg italic text-brand">{{ $established }}</p>@endif
        @if($marks->isNotEmpty())
            <ul class="flex flex-wrap items-center justify-center gap-x-8 gap-y-3" aria-label="Memberships and protection">
                @foreach($marks as $m)
                    <li class="font-display text-xs font-semibold uppercase tracking-[0.15em] text-brand">
                        @if($m['url'] !== '')<a href="{{ $m['url'] }}" target="_blank" rel="noopener" class="hover:text-cta">@endif
                        @if($m['logo'] !== '')<x-picture :src="$m['logo']" :alt="$m['label'] ?: 'Membership logo'" sizes="120px" class="h-10 w-auto" />@else<span>{{ $m['label'] }}</span>@endif
                        @if($m['url'] !== '')</a>@endif
                    </li>
                @endforeach
            </ul>
        @endif
        @if($reviewText !== '')<p class="text-sm font-medium text-brand">@if($reviewUrl !== '')<a href="{{ $reviewUrl }}" target="_blank" rel="noopener" class="underline underline-offset-2 hover:text-cta">{{ $reviewText }}</a>@else{{ $reviewText }}@endif</p>@endif
    </div>
</section>
@endif
