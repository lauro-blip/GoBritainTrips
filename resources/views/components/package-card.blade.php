@props(['package'])
{{-- Package card: styled like the live site (sand card, DAYS/NIGHTS, struck-through FROM price, MORE INFO + GET A QUOTE).
     Phones: a horizontal card, tall photo on the left, then days/nights, title, divider, price + DETAILS, full-width quote button. --}}
<article class="flex h-full bg-surface-alt max-sm:min-h-[19rem] sm:flex-col">
    <a href="{{ route('packages.show', $package->slug) }}" tabindex="-1" aria-hidden="true" class="block overflow-hidden max-sm:relative max-sm:w-[30%] max-sm:shrink-0">
        <x-picture :src="$package->featured_image ?: 'img/gbt-hero.webp'" :alt="$package->featured_image_alt ?: $package->title" sizes="(min-width:1024px) 33vw, (min-width:640px) 50vw, 30vw" class="w-full object-cover transition-transform duration-500 hover:scale-105 max-sm:absolute max-sm:inset-0 max-sm:h-full sm:aspect-[393/250]" />
    </a>
    <div class="flex min-w-0 flex-1 flex-col p-4 sm:p-6">
        <p class="mb-2 font-display text-[11px] font-semibold uppercase tracking-[0.15em] text-accent-ink sm:hidden"><span class="text-brand">{{ $package->days() }}</span> Days &middot; <span class="text-brand">{{ $package->nights }}</span> Nights</p>
        <h3 class="text-xl leading-snug sm:text-[22px]"><a href="{{ route('packages.show', $package->slug) }}" class="hover:text-cta">{{ $package->title }}</a></h3>
        <p class="mt-4 hidden gap-6 font-display text-[11px] font-semibold uppercase tracking-[0.15em] text-accent-ink sm:flex">
            <span>Days: <span class="text-brand">{{ $package->days() }}</span></span><span>Nights: <span class="text-brand">{{ $package->nights }}</span></span>
        </p>
        @if($package->summary)<p class="mt-4 hidden text-sm leading-relaxed sm:block">{{ \Illuminate\Support\Str::limit($package->summary, 150) }}</p>@endif
        <div class="mt-auto grid grid-cols-[1fr_auto] items-end gap-x-3 gap-y-4 border-t border-accent/40 pt-4 max-sm:mt-4 sm:flex sm:items-end sm:gap-4 sm:border-0 sm:pt-5">
            <p class="sm:mr-auto">
                @if($package->priceLabel())
                    @if($package->priceWasLabel())<span class="block font-display text-[11px] font-semibold uppercase tracking-wider text-ink line-through">From {{ $package->priceWasLabel() }}</span>@endif
                    <span class="font-serif text-3xl font-medium text-brand">{{ $package->priceLabel() }}</span>
                @else
                    <span class="font-serif text-xl font-medium text-brand">Request a quote</span>
                @endif
            </p>
            <a href="{{ route('packages.show', $package->slug) }}" class="btn-link mb-1 sm:mb-0"><span class="sm:hidden">Details</span><span class="hidden sm:inline">More info</span><span class="sr-only"> about {{ $package->title }}</span> <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a>
            <button type="button" class="btn btn-primary col-span-2 w-full !py-3 !text-[12px] sm:w-auto sm:!px-4 sm:!py-2.5" data-enquiry
                    data-topic="I would like a quote for: {{ $package->title }}" data-package="{{ $package->id }}">Get a quote</button>
        </div>
    </div>
</article>
