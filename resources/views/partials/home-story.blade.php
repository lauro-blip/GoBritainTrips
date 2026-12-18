{{-- ============ OUR STORY (stats) ============ --}}
@if($stats->isNotEmpty())
<section class="section relative isolate overflow-hidden bg-slate text-white on-dark cv-auto" aria-labelledby="story-title">
    {{-- decorative photo under a navy wash --}}
    <x-picture src="img/gbt-gal-medieval.webp" alt="" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover opacity-60" />
    <div class="absolute inset-0 -z-10 bg-gradient-to-b from-brand-dark/65 via-slate/55 to-brand-dark/75" aria-hidden="true"></div>
    <div class="container-x">
        <div class="mx-auto max-w-3xl text-center">
            <p class="eyebrow justify-center">{{ $page->text('story_eyebrow', 'Our Story') }}</p>
            <h2 id="story-title" class="!text-white">{{ $page->text('story_title', 'A Legacy Of British Journeys') }}</h2>
            <p class="mt-5 text-lg leading-relaxed">{{ $page->text('story_text') }}</p>
        </div>
        <ul class="mx-auto mt-10 grid max-w-5xl grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
            @foreach($stats as $s)
                <li class="group flex flex-col items-center border border-white/20 bg-brand-dark/55 px-3 py-7 text-center shadow-card backdrop-blur-sm transition duration-300 hover:-translate-y-1 hover:border-accent/70 hover:bg-brand-dark/70 sm:px-5 sm:py-9">
                    <p class="font-serif text-5xl leading-none text-white sm:text-6xl" @if(preg_match('/^\d+\+?$/', trim($s->value))) data-count="{{ (int) $s->value }}" data-suffix="{{ str_ends_with(trim($s->value), '+') ? '+' : '' }}" @endif>{{ $s->value }}</p>
                    <span class="mt-4 block h-px w-10 bg-accent transition-all duration-500 group-hover:w-20" aria-hidden="true"></span>
                    <p class="mt-4 font-display text-xs font-semibold uppercase tracking-[0.14em] sm:text-[13px]">{{ $s->title }}</p>
                    <p class="mt-1 text-sm text-white/75">{{ $s->subtitle }}</p>
                </li>
            @endforeach
        </ul>
        <div class="mx-auto mt-10 max-w-5xl border-t border-white/25 pt-10 text-center">
            <button type="button" class="btn btn-primary btn-lg" data-enquiry>Request My Free Quote <x-icon name="arrow-right" class="h-4 w-4" /></button>
        </div>
    </div>
</section>
@endif
