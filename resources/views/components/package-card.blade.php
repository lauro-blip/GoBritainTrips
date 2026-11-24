@props(['package'])
{{-- Package card: styled like the live site (sand card, DAYS/NIGHTS, struck-through FROM price, MORE INFO + GET A QUOTE) --}}
<article class="flex h-full flex-col bg-surface-alt">
    <a href="{{ route('packages.show', $package->slug) }}" tabindex="-1" aria-hidden="true" class="block overflow-hidden">
        <x-picture :src="$package->featured_image ?: 'img/gbt-hero.webp'" :alt="$package->featured_image_alt ?: $package->title" sizes="(min-width:1024px) 33vw, (min-width:640px) 50vw, 100vw" class="aspect-[393/250] w-full object-cover transition-transform duration-500 hover:scale-105" />
    </a>
    <div class="flex flex-1 flex-col p-6">
        <h3 class="text-[22px] leading-snug"><a href="{{ route('packages.show', $package->slug) }}" class="hover:text-cta">{{ $package->title }}</a></h3>
        <p class="mt-4 flex gap-6 font-display text-[11px] font-semibold uppercase tracking-[0.15em] text-accent-ink">
            <span>Days: <span class="text-brand">{{ $package->days() }}</span></span><span>Nights: <span class="text-brand">{{ $package->nights }}</span></span>
        </p>
        @if($package->summary)<p class="mt-4 text-sm leading-relaxed">{{ \Illuminate\Support\Str::limit($package->summary, 150) }}</p>@endif
        <div class="mt-auto flex items-end justify-between gap-3 pt-5">
            <p>
                @if($package->priceLabel())
                    @if($package->priceWasLabel())<span class="block font-display text-[11px] font-semibold uppercase tracking-wider text-ink line-through">From {{ $package->priceWasLabel() }}</span>@endif
                    <span class="font-serif text-3xl font-medium text-brand">{{ $package->priceLabel() }}</span>
                @else
                    <span class="font-serif text-xl font-medium text-brand">Request a quote</span>
                @endif
            </p>
            <div class="flex items-center gap-4">
                <a href="{{ route('packages.show', $package->slug) }}" class="btn-link">More info<span class="sr-only"> about {{ $package->title }}</span> <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a>
                <button type="button" class="btn btn-primary !px-4 !py-2.5 !text-[12px]" data-enquiry
                        data-topic="I would like a quote for: {{ $package->title }}" data-package="{{ $package->id }}">Get a quote</button>
            </div>
        </div>
    </div>
</article>
