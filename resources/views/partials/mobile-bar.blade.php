{{-- Sticky call + quote bar, phones only (the top bar is hidden there). Footer gets bottom padding so it never covers content. --}}
@php($tel = setting('phone_tel'))
<div class="mobile-bar on-dark fixed inset-x-0 bottom-0 z-40 border-t border-accent/40 bg-brand-dark/95 px-3 pt-2.5 backdrop-blur md:hidden" style="padding-bottom:max(0.625rem, env(safe-area-inset-bottom))">
    <div class="flex items-center gap-3">
        @if($tel)
            <a href="tel:{{ $tel }}" class="flex h-12 w-12 shrink-0 items-center justify-center border border-white/70 text-white" aria-label="Call us on {{ setting('phone') }}"><x-icon name="phone" class="h-5 w-5" /></a>
        @endif
        <button type="button" class="btn btn-primary btn-lg flex-1" data-enquiry>Get my free quote</button>
    </div>
</div>
