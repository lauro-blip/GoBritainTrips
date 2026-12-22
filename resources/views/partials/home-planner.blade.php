{{-- "Meet your planner": shown only when the name AND bio are filled in (Admin > Trust & tracking). --}}
@php
    $clean = fn ($v) => ($v = trim((string) $v)) !== '' && ! str_contains($v, '[CONFIRM') ? $v : '';
    $pName = $clean(setting('planner_name')); $pBio = $clean(setting('planner_bio'));
    $pRole = $clean(setting('planner_role')); $pPhoto = $clean(setting('planner_photo'));
@endphp
@if($pName !== '' && $pBio !== '')
<section class="section bg-cream cv-auto" aria-labelledby="planner-title">
    <div class="container-x grid items-center gap-10 lg:grid-cols-[0.8fr_1.2fr] lg:gap-16">
        @if($pPhoto !== '')<x-picture :src="$pPhoto" :alt="$pName" sizes="(min-width:1024px) 40vw, 100vw" class="mx-auto aspect-[4/5] w-full max-w-sm object-cover" />@endif
        <div class="{{ $pPhoto === '' ? 'lg:col-span-2 mx-auto max-w-3xl text-center' : '' }}">
            <p class="eyebrow">Meet your planner</p>
            <h2 id="planner-title">{{ $pName }}</h2>
            @if($pRole !== '')<p class="mt-2 font-display text-xs font-semibold uppercase tracking-[0.2em] text-accent-ink">{{ $pRole }}</p>@endif
            <div class="mt-5 space-y-4 text-lg leading-relaxed">
                @foreach(preg_split('/\R{2,}/', $pBio) as $para)<p>{{ trim($para) }}</p>@endforeach
            </div>
            <p class="mt-8"><button type="button" class="btn btn-primary btn-lg" data-enquiry>Plan my journey with {{ \Illuminate\Support\Str::before($pName, ' ') }}</button></p>
        </div>
    </div>
</section>
@endif
