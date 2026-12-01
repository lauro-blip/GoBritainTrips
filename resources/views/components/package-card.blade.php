@props(['package'])
{{-- Package card: styled like the live site (sand card, DAYS/NIGHTS, struck-through FROM price, MORE INFO + GET A QUOTE) --}}
<article class="flex h-full flex-col bg-surface-alt">
    <a href="{{ route('packages.show', $package->slug) }}" tabindex="-1" aria-hidden="true" class="block overflow-hidden">
        <x-picture :src="$package->featured_image ?: 'img/gbt-hero.webp'" :alt="$package->featured_image_alt ?: $package->title" sizes="(min-width:1024px) 33vw, (min-width:640px) 50vw, 100vw" class="aspect-[393/250] w-full object-cover transition-transform duration-500 hover:scale-105" />
    </a>
    <div class="flex flex-1 flex-col p-5 sm:p-6">
        <h3 class="text-xl leading-snug sm:text-[22px]"><a href="{{ route('packages.show', $package->slug) }}" class="hover:text-cta">{{ $package->title }}</a></h3>
        <p class="mt-3 flex gap-6 font-display text-[11px] font-semibold uppercase tracking-[0.15em] text-accent-ink sm:mt-4">
            <span>Days: <span class="text-brand">{{ $package->days() }}</span></span><span>Nights: <span class="text-brand">{{ $package->nights }}</span></span>
        </p>
        @if($package->summary)<p class="mt-4 hidden text-sm leading-relaxed sm:block">{{ \Illuminate\Support\Str::limit($package->summary, 150) }}</p>@endif
        <div class="mt-auto flex flex-col gap-4 border-t border-accent/30 pt-4 sm:flex-row sm:items-end sm:justify-between sm:gap-3 sm:border-0 sm:pt-5">
            <p>
                @if($package->priceLabel())
                    @if($package->priceWasLabel())<span class="block font-display text-[11px] font-semibold uppercase tracking-wider text-ink line-through">From {{ $package->priceWasLabel() }}</span>@endif
                    <span class="font-serif text-3xl font-medium text-brand">{{ $package->priceLabel() }}</span>
                @else
                    <span class="font-serif text-xl font-medium text-brand">Request a quote</span>
                @endif
            </p>
            {{-- Phones: two equal full-width buttons. sm+: text link + small button, as on the live site --}}
            <div class="grid grid-cols-2 gap-3 sm:flex sm:items-center sm:gap-4">
                <a href="{{ route('packages.show', $package->slug) }}" class="btn btn-outline !px-3 !py-2.5 !text-[12px] sm:hidden">More info<span class="sr-only"> about {{ $package->title }}</span></a>
                <a href="{{ route('packages.show', $package->slug) }}" class="btn-link hidden sm:inline-flex">More info<span class="sr-only"> about {{ $package->title }}</span> <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a>
                <button type="button" class="btn btn-primary !px-3 !py-2.5 !text-[12px] sm:!px-4" data-enquiry
                        data-topic="I would like a quote for: {{ $package->title }}" data-package="{{ $package->id }}">Get a quote</button>
            </div>
        </div>
    </div>
</article>
