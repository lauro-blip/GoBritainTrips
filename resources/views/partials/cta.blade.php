{{-- Final call to action (same on every page, as on the live site) --}}
<section class="cv-auto relative isolate overflow-hidden bg-cream py-20 text-center sm:py-28" aria-labelledby="cta-title">
    <x-picture src="img/gbt-cta-bg.webp" alt="" class="pointer-events-none absolute bottom-0 right-0 -z-10 h-full w-auto max-w-none object-cover object-right opacity-25" sizes="60vw" />
    <div class="container-x max-w-3xl">
        <p class="eyebrow">{{ setting('brand_name') }}</p>
        <h2 id="cta-title">{{ \App\Models\Page::byKey('home')->text('cta_title', 'Ready For Your Own British Adventure?') }}</h2>
        <p class="mt-5 font-serif text-3xl italic text-accent">{{ \App\Models\Page::byKey('home')->text('cta_text', "Let's make it remarkable.") }}</p>
        <p class="mt-9"><button type="button" class="btn btn-primary btn-lg" data-enquiry>Start Planning</button></p>
    </div>
</section>
