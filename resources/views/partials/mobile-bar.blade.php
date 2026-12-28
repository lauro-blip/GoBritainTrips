{{-- Sticky call + quote bar, phones only (the top bar is hidden there). Footer gets bottom padding so it never covers content. --}}
@php
    $phone = trim((string) setting('phone'));
    $phone = str_contains($phone, '[CONFIRM') ? '' : $phone;
    $tel = trim((string) setting('phone_tel')) ?: ($phone ? preg_replace('/[^0-9+]/', '', $phone) : '');
    $tel = preg_match('/^\+?[0-9]{6,16}$/', $tel) ? $tel : '';
@endphp
<aside aria-label="Call or get a quote" class="mobile-bar on-dark fixed inset-x-0 bottom-0 z-40 border-t border-accent/40 bg-brand-dark/95 px-3 pt-2.5 backdrop-blur md:hidden" style="padding-bottom:max(0.625rem, env(safe-area-inset-bottom))">
    <div class="flex items-center gap-3">
        @if($tel)
            <a href="tel:{{ $tel }}" class="flex h-12 shrink-0 items-center justify-center gap-2 border border-white/70 px-3 text-white max-[359px]:gap-1.5 max-[359px]:px-2" aria-label="Call us on {{ $phone ?: $tel }}">
                <x-icon name="phone" class="h-5 w-5 shrink-0" />
                <span class="whitespace-nowrap font-display text-[13px] font-bold tracking-wide max-[359px]:text-[11px]">{{ $phone ?: $tel }}</span>
            </a>
        @endif
        <button type="button" class="btn btn-primary btn-lg min-w-0 flex-1 whitespace-nowrap !px-2 !text-[12px] !tracking-wide" data-enquiry>Get my free quote</button>
    </div>
</aside>
