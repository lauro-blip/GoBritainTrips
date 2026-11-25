{{-- ============ TESTIMONIALS (navy slider) ============ --}}
@if($testimonials->isNotEmpty())
<section class="bg-brand py-20 text-center text-white on-dark sm:py-24 cv-auto" aria-label="Traveller reviews"
         x-data="{ i: 0, n: {{ $testimonials->count() }}, timer: null }"
         x-init="if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) timer = setInterval(() => i = (i + 1) % n, 8000)" @focusin="clearInterval(timer)">
    <div class="container-x max-w-4xl">
        <p class="inline-flex items-center gap-3 text-sm"><x-icon name="google" class="h-5 w-5" /><span class="font-semibold">Google</span><span class="h-5 w-px bg-white/30" aria-hidden="true"></span>
            <span class="flex text-highlight" role="img" aria-label="5 stars">@for($k = 0; $k < 5; $k++)<x-icon name="star-fill" class="h-4 w-4" />@endfor</span>
            <span><strong>{{ setting('rating_score', '4.9/5') }}</strong> Traveler Rating</span></p>
        <div class="relative mt-10 min-h-[17rem] sm:min-h-[14rem]" aria-live="polite">
            @foreach($testimonials as $k => $t)
                <figure x-show="i === {{ $k }}" @if($k) x-cloak @endif class="fade-up">
                    <blockquote class="font-serif text-3xl italic leading-snug sm:text-4xl">&ldquo;{{ $t->quote }}&rdquo;</blockquote>
                    <figcaption class="mt-8"><span class="font-serif text-xl font-semibold">{{ $t->name }}</span>@if($t->location)<span class="mt-1 block text-sm">{{ $t->location }}</span>@endif</figcaption>
                </figure>
            @endforeach
        </div>
        <div class="mt-6 flex justify-center gap-2" role="group" aria-label="Choose a review">
            @foreach($testimonials as $k => $t)
                <button type="button" class="flex h-6 w-6 items-center justify-center" @click="i = {{ $k }}; clearInterval(timer)" :aria-current="i === {{ $k }} ? 'true' : 'false'" aria-label="Review {{ $k + 1 }}">
                    <span class="h-3 w-3 rounded-full transition" :class="i === {{ $k }} ? 'bg-accent' : 'bg-white/30'"></span></button>
            @endforeach
        </div>
    </div>
</section>
@endif

