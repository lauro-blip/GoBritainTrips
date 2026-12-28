{{-- ============ FEATURED PLACES (navy) ============ --}}
@if($places->isNotEmpty())
<section class="section bg-brand text-white on-dark cv-auto" aria-labelledby="places-title" x-data="{ cur: 0 }">
    <div class="container-x">
        <x-section-heading id="places-title" :dark="true" :eyebrow="$page->text('places_eyebrow', 'Featured Places')" :title="$page->text('places_title', 'A Closer Look At Britain')" :subtitle="$page->text('places_text')" />
        <div class="grid gap-8 lg:grid-cols-[1fr_1.15fr_1.1fr] lg:items-start">
            {{-- map with the selected place highlighted --}}
            <div class="relative hidden aspect-[4/5] overflow-hidden bg-brand-dark lg:block">
                @foreach($places as $i => $pl)
                    @if($pl->extra_image)
                        <div x-show="cur === {{ $i }}" @if($i) x-cloak @endif class="fade-up absolute inset-0"><x-picture :src="$pl->extra_image" :alt="'Map of England highlighting '.$pl->title" sizes="360px" class="h-full w-full object-cover" /></div>
                    @endif
                @endforeach
            </div>
            {{-- list --}}
            <div class="max-md:hidden">
                <p class="mb-3 font-display text-xs font-semibold uppercase tracking-[0.2em] text-accent">{{ $page->text('places_list_label', 'Six Places We Know Best') }}</p>
                <ul class="border-t border-accent/50">
                    @foreach($places as $i => $pl)
                        <li class="border-b border-accent/50">
                            <button type="button" class="flex w-full items-center justify-between gap-4 px-2 py-5 text-left transition hover:bg-white/5 sm:px-6" :class="cur === {{ $i }} ? 'bg-white/5' : ''"
                                    @click="cur = {{ $i }}" @mouseenter="cur = {{ $i }}" @focus="cur = {{ $i }}" :aria-pressed="cur === {{ $i }} ? 'true' : 'false'">
                                <span class="font-serif text-3xl">{{ $pl->title }}</span>
                                <span class="font-display text-[11px] font-semibold uppercase tracking-[0.2em] text-white/70">{{ $pl->value }}</span>
                            </button>
                        </li>
                    @endforeach
                </ul>
            </div>
            {{-- detail card (a swipe carousel on phones) --}}
            <div class="m-carousel">
                @foreach($places as $i => $pl)
                    <article x-show="cur === {{ $i }}" @if($i) x-cloak @endif class="fade-up bg-brand-dark">
                        <div class="relative">
                            <x-picture :src="$pl->image" :alt="$pl->image_alt ?: $pl->title" sizes="(min-width:1024px) 30vw, 100vw" class="aspect-[16/10] w-full object-cover" />
                            <p class="absolute bottom-3 left-3 bg-brand-dark/80 px-2.5 py-1 font-serif text-sm">{{ $pl->value }}@if($pl->metaValue('County')) &middot; {{ $pl->metaValue('County') }}@endif</p>
                        </div>
                        <div class="p-6">
                            <p class="font-display text-[11px] font-semibold uppercase tracking-[0.2em] text-accent">Featured place</p>
                            <h3 class="mt-3 !text-4xl !text-white">{{ $pl->title }}</h3>
                            @if($pl->meta)
                                <dl class="mt-4">
                                    @foreach($pl->meta as $row)
                                        <div class="flex items-baseline justify-between gap-4 border-b border-accent/40 py-2.5">
                                            <dt class="font-display text-[11px] font-semibold uppercase tracking-[0.15em] text-accent">{{ $row['label'] }}</dt>
                                            <dd class="text-right font-display text-[11px] font-bold uppercase tracking-wider">{{ $row['value'] }}</dd>
                                        </div>
                                    @endforeach
                                </dl>
                            @endif
                            <button type="button" class="mt-5 inline-flex min-h-6 items-center gap-2 font-display text-xs font-bold uppercase tracking-wider hover:text-highlight" data-enquiry data-topic="I would like to visit {{ ($pl->title) }}.">Discover this place <x-icon name="arrow-right" class="h-4 w-4" /></button>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif
