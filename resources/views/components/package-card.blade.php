@props(['package'])
<article class="card flex h-full flex-col">
    <a href="{{ route('packages.show', $package->slug) }}" tabindex="-1" aria-hidden="true">
        <x-picture :src="$package->featured_image ?: 'img/england.webp'" :alt="$package->featured_image_alt ?: $package->title" sizes="(min-width:1024px) 33vw, (min-width:640px) 50vw, 100vw" class="aspect-[3/2] w-full object-cover" />
    </a>
    <div class="flex flex-1 flex-col p-5">
        <p class="text-xs font-semibold uppercase tracking-wider text-accent-ink">{{ $package->tourType?->name }} &middot; {{ $package->destination?->name }}</p>
        <h3 class="mt-1"><a href="{{ route('packages.show', $package->slug) }}" class="hover:text-success">{{ $package->title }}</a></h3>
        <p class="mt-1 flex items-center gap-1.5 text-sm"><x-icon name="clock" class="h-4 w-4" /> {{ $package->days() }} days / {{ $package->nights }} nights</p>
        @if($package->summary)<p class="mt-2 text-sm">{{ \Illuminate\Support\Str::limit($package->summary, 120) }}</p>@endif
        <div class="mt-auto flex items-end justify-between gap-3 pt-4">
            <p class="text-sm">@if($package->priceLabel())From <span class="font-serif text-2xl font-semibold text-brand">{{ $package->priceLabel() }}</span>@else<span class="font-semibold text-brand">Request a quote</span>@endif</p>
            <x-button :href="route('packages.show', $package->slug)" variant="dark" class="!px-4">View trip</x-button>
        </div>
    </div>
</article>
