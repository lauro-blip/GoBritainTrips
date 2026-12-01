@props(['package'])
{{-- Package card: styled like the live site (sand card, DAYS/NIGHTS, struck-through FROM price, MORE INFO + GET A QUOTE).
     Phones follow the live site's mobile card: image, title, divider, price, then MORE INFO + GET A QUOTE (no days or summary). --}}
<article class="flex h-full flex-col bg-surface-alt">
    <a href="{{ route('packages.show', $package->slug) }}" tabindex="-1" aria-hidden="true" class="block overflow-hidden">
        <x-picture :src="$package->featured_image ?: 'img/gbt-hero.webp'" :alt="$package->featured_image_alt ?: $package->title" sizes="(min-width:1024px) 33vw, (min-width:640px) 50vw, 100vw" class="aspect-[393/250] w-full object-cover transition-transform duration-500 hover:scale-105" />
    </a>
    <div class="flex flex-1 flex-col p-6">
        <h3 class="text-2xl leading-snug sm:text-[22px]"><a href="{{ route('packages.show', $package->slug) }}" class="hover:text-cta">{{ $package->title }}</a></h3>
        <p class="mt-4 hidden gap-6 font-display text-[11px] font-semibold uppercase tracking-[0.15em] text-accent-ink sm:flex">
            <span>Days: <span class="text-brand">{{ $package->days() }}</span></span><span>Nights: <span class="text-brand">{{ $package->nights }}</span></span>
        </p>
        @if($package->summary)<p class="mt-4 hidden text-sm leading-relaxed sm:block">{{ \Illuminate\Support\Str::limit($package->summary, 150) }}</p>@endif
        <div class="mt-auto flex flex-col gap-5 border-t border-accent/40 pt-5 max-sm:mt-6 sm:flex-row sm:items-end sm:justify-between sm:gap-3 sm:border-0 sm:pt-5">
            <p class="flex items-baseline gap-3 sm:block">
                @if($package->priceLabel())
                    @if($package->priceWasLabel())<span class="block font-display text-[11px] font-semibold uppercase tracking-wider text-ink line-through">From {{ $package->priceWasLabel() }}</span>@endif
                    <span class="font-serif text-4xl font-medium text-brand sm:text-3xl">{{ $package->priceLabel() }}</span>
                @else
                    <span class="font-serif text-xl font-medium text-brand">Request a quote</span>
                @endif
            </p>
            <div class="flex items-center justify-between gap-4 sm:justify-start">
                <a href="{{ route('packages.show', $package->slug) }}" class="btn-link">More info<span class="sr-only"> about {{ $package->title }}</span> <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a>
                <button type="button" class="btn btn-primary !px-5 !py-3 !text-[12px] sm:!px-4 sm:!py-2.5" data-enquiry
                        data-topic="I would like a quote for: {{ $package->title }}" data-package="{{ $package->id }}">Get a quote</button>
            </div>
        </div>
    </div>
</article>
