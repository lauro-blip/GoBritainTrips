@php($tel = setting('phone_tel'))
{{-- Top bar (Google Ads landing best practice): email, tap-to-call phone, quote link, enquiry button --}}
<aside aria-label="Contact details" class="hidden bg-brand-dark text-[13px] md:block text-white on-dark">
    <div class="container-x flex flex-wrap items-center justify-between gap-x-6 gap-y-1 py-1.5">
        <div class="flex flex-wrap items-center gap-x-5 gap-y-1">
            <a href="mailto:{{ setting('email') }}" class="inline-flex items-center gap-1.5 hover:text-highlight"><x-icon name="mail" class="h-4 w-4" /><span class="hidden xs:inline">{{ setting('email') }}</span><span class="xs:hidden">Email</span></a>
            @if($tel)
                <a href="tel:{{ $tel }}" class="inline-flex items-center gap-1.5 font-semibold hover:text-highlight"><x-icon name="phone" class="h-4 w-4" />{{ setting('phone') }}</a>
            @else
                <span class="inline-flex items-center gap-1.5"><x-icon name="phone" class="h-4 w-4" />{{ setting('phone') }}</span>
            @endif
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('contact') }}" class="hidden underline underline-offset-2 hover:text-highlight sm:inline">Get Instant Quote</a>
            @php($hdr = \App\Support\Menus::header())
            @if($hdr['cta_url'] !== '')<a href="{{ \App\Support\Menus::href($hdr['cta_url']) }}" class="btn btn-primary !min-h-8 !px-4 !py-1.5 !text-[12px]">{{ $hdr['cta_label'] }}</a>@else<button type="button" class="btn btn-primary !min-h-8 !px-4 !py-1.5 !text-[12px]" data-enquiry>{{ $hdr['cta_label'] }}</button>@endif
        </div>
    </div>
</aside>
