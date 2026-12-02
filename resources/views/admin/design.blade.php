@extends('layouts.admin')
@section('title', 'Design')

@php
    $fontsH = collect(\App\Support\Design::FONTS_HEADING)->map(fn ($f) => $f[1]);
    $fontsB = collect(\App\Support\Design::FONTS_BODY)->map(fn ($f) => $f[1]);
@endphp

@section('content')
<style>
    @font-face { font-family: "Inter Variable"; font-style: normal; font-display: swap; font-weight: 100 900; src: url("/fonts/inter-latin-wght-normal.woff2") format("woff2"); }
    @font-face { font-family: "Playfair Display Variable"; font-style: normal; font-display: swap; font-weight: 400 900; src: url("/fonts/playfair-display-latin-wght-normal.woff2") format("woff2"); }
    @font-face { font-family: "Playfair Display Variable"; font-style: italic; font-display: swap; font-weight: 400 900; src: url("/fonts/playfair-display-latin-wght-italic.woff2") format("woff2"); }
</style>

<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <h1 class="!text-3xl">Design</h1>
    <a class="btn btn-outline" href="{{ route('home') }}" target="_blank" rel="noopener">View site &nearr;</a>
</div>

<form method="POST" action="{{ route('admin.design.update') }}" id="design-form"
      x-data="{
        d: @js($design), presets: @js($presets), defaults: @js($defaults), fh: @js($fontsH), fb: @js($fontsB), dirty: false,
        apply(p) { Object.keys(this.presets[p]).filter(k => k !== 'label').forEach(k => this.d[k] = this.presets[p][k]); this.dirty = true; },
        lum(h) { const c = [1, 3, 5].map(i => parseInt(h.slice(i, i + 2), 16) / 255).map(v => v <= 0.03928 ? v / 12.92 : ((v + 0.055) / 1.055) ** 2.4); return 0.2126 * c[0] + 0.7152 * c[1] + 0.0722 * c[2]; },
        ratio(a, b) { if (! /^#[0-9a-f]{6}$/i.test(a) || ! /^#[0-9a-f]{6}$/i.test(b)) return 0; const [x, y] = [this.lum(a), this.lum(b)]; return Math.round((Math.max(x, y) + 0.05) / (Math.min(x, y) + 0.05) * 100) / 100; },
        get checks() { return [
            ['Body text on the page background', this.ratio(this.d.ink, this.d.surface), 4.5],
            ['Headings on the page background', this.ratio(this.d.brand, this.d.surface), 4.5],
            ['White text on buttons', this.ratio('#ffffff', this.d.cta), 4.5],
            ['Small gold text on the page background', this.ratio(this.d.accent_ink, this.d.surface), 4.5],
            ['White text on dark sections', this.ratio('#ffffff', this.d.brand_dark), 4.5],
        ]; },
        get radius() { return { square: '0', soft: '6px', pill: '999px' }[this.d.buttons]; },
      }"
      @input="dirty = true" @change="dirty = true" @submit="dirty = false"
      class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_minmax(0,460px)]">
    @csrf @method('PUT')

    <div class="min-w-0 space-y-6">
        <section class="card p-5 sm:p-6">
            <h2 class="!text-2xl">Colour palettes</h2>
            <p class="mb-4 text-sm text-ink/80">Start from a ready-made palette (each one keeps text and buttons readable), then fine-tune below.</p>
            <div class="grid gap-3 sm:grid-cols-2 2xl:grid-cols-3">
                <template x-for="[key, p] in Object.entries(presets)" :key="key">
                    <button type="button" class="flex items-center gap-3 rounded-lg border border-line p-3 text-left hover:border-brand" @click="apply(key)">
                        <span class="flex shrink-0 overflow-hidden rounded-md border border-line">
                            <template x-for="c in [p.brand, p.brand_dark, p.cta, p.accent, p.surface]"><span class="block h-9 w-5" :style="'background:' + c"></span></template>
                        </span>
                        <span class="text-sm font-semibold text-brand" x-text="p.label"></span>
                    </button>
                </template>
            </div>
        </section>

        <section class="card p-5 sm:p-6">
            <h2 class="mb-4 !text-2xl">Colours</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach(\App\Support\Design::COLORS as $key => [$label, $help])
                    <div>
                        <label class="field-label" for="c-{{ $key }}">{{ $label }}</label>
                        <div class="flex items-center gap-2">
                            <input type="color" x-model="d.{{ $key }}" class="h-11 w-14 shrink-0 cursor-pointer rounded border border-line bg-white p-1" aria-label="{{ $label }} picker">
                            <input id="c-{{ $key }}" name="{{ $key }}" x-model="d.{{ $key }}" pattern="#[0-9a-fA-F]{6}" maxlength="7" class="field-input font-mono uppercase" required>
                            <button type="button" class="shrink-0 text-xs underline" x-show="d.{{ $key }} !== defaults.{{ $key }}" @click="d.{{ $key }} = defaults.{{ $key }}; dirty = true" title="Back to the brand colour">Reset</button>
                        </div>
                        @if($help)<p class="mt-1 text-xs text-ink/70">{{ $help }}</p>@endif
                        @error($key)<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                @endforeach
            </div>
        </section>

        <section class="card p-5 sm:p-6">
            <h2 class="mb-4 !text-2xl">Fonts and buttons</h2>
            <div class="grid gap-5 sm:grid-cols-2">
                <div><label class="field-label" for="fh">Heading font</label>
                    <select id="fh" name="font_heading" x-model="d.font_heading" class="field-input">@foreach(\App\Support\Design::FONTS_HEADING as $k => [$l])<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></div>
                <div><label class="field-label" for="fb">Body font</label>
                    <select id="fb" name="font_body" x-model="d.font_body" class="field-input">@foreach(\App\Support\Design::FONTS_BODY as $k => [$l])<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></div>
                <fieldset class="sm:col-span-2"><legend class="field-label">Button shape</legend>
                    <div class="flex flex-wrap gap-3">
                        @foreach(\App\Support\Design::BUTTONS as $k => $l)
                            <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-line px-4 py-3 has-[:checked]:border-brand has-[:checked]:bg-surface-alt">
                                <input type="radio" name="buttons" value="{{ $k }}" x-model="d.buttons" class="accent-brand">
                                <span class="inline-block px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-white" :style="'background:' + d.cta + ';border-radius:' + ({square: '0', soft: '6px', pill: '999px'}['{{ $k }}'])">Quote</span>
                                <span class="text-sm">{{ $l }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            </div>
            <p class="mt-4 text-xs text-ink/70">Only fonts already on the site (or built into visitors' devices) are offered, so pages stay fast for Google Ads.</p>
        </section>
    </div>

    <aside class="space-y-6 xl:sticky xl:top-6 xl:self-start">
        <section class="card overflow-hidden">
            <p class="border-b border-line px-5 py-3 text-sm font-semibold">Live preview</p>
            <div :style="`background:${d.surface};color:${d.ink};font-family:${fb[d.font_body]}`">
                <div class="flex items-center justify-between px-5 py-3" :style="`background:${d.brand_dark};color:#fff`">
                    <span :style="`font-family:${fh[d.font_heading]};font-size:19px`">Go Britain Trips</span>
                    <span class="px-3 py-1.5 text-[10px] font-bold uppercase tracking-widest text-white" :style="`background:${d.cta};border-radius:${radius}`">Start your adventure</span>
                </div>
                <div class="space-y-3 px-5 py-6">
                    <p class="text-[11px] font-semibold uppercase tracking-[.2em]" :style="`color:${d.success}`">Signature journeys</p>
                    <h3 class="text-[28px] leading-tight" :style="`font-family:${fh[d.font_heading]};color:${d.brand};font-weight:400`">Journeys worth <em :style="`color:${d.highlight}`">the crossing</em></h3>
                    <p class="text-[15px] leading-relaxed">Thoughtfully planned journeys through England and Wales, shaped around your dates by a personal travel specialist.</p>
                    <div class="flex flex-wrap items-center gap-4 pt-1">
                        <span class="inline-flex px-5 py-3 text-xs font-bold uppercase tracking-wider text-white" :style="`background:${d.cta};border-radius:${radius}`">Get a quote</span>
                        <span class="border-b-2 pb-0.5 text-xs font-bold uppercase tracking-wider" :style="`color:${d.brand};border-color:${d.accent}`">More info</span>
                    </div>
                </div>
                <div class="px-5 py-5" :style="`background:${d.surface_alt}`">
                    <p class="text-[11px] uppercase tracking-widest" :style="`color:${d.accent_ink}`">Days: 7 &nbsp; Nights: 6</p>
                    <p class="mt-1 text-lg" :style="`font-family:${fh[d.font_heading]};color:${d.brand}`">From Stonehenge to St Ives</p>
                    <p class="mt-1 text-2xl" :style="`font-family:${fh[d.font_heading]};color:${d.brand}`">$1,099</p>
                </div>
                <div class="px-5 py-4 text-sm text-white" :style="`background:${d.brand_soft}`">Navy cards use this colour.</div>
                <div class="px-5 py-5 text-sm" :style="`background:${d.brand};color:rgba(255,255,255,.85)`">Footer and navy sections.</div>
            </div>
        </section>

        <section class="card space-y-3 p-5 sm:p-6">
            <h2 class="!text-xl">Readability</h2>
            <ul class="space-y-1.5 text-sm">
                <template x-for="[label, r, min] in checks" :key="label">
                    <li class="flex items-center justify-between gap-3">
                        <span x-text="label"></span>
                        <span class="shrink-0 rounded-full px-2 py-0.5 text-xs font-semibold" :class="r >= min ? 'bg-green-100 text-green-900' : 'bg-red-100 text-red-900'" x-text="(r >= min ? 'OK ' : 'Too low ') + r + ':1'"></span>
                    </li>
                </template>
            </ul>
            <p class="text-xs text-ink/70">Text needs at least 4.5:1 to be comfortable to read (WCAG AA). Low contrast also hurts Lighthouse scores.</p>
        </section>

        <section class="card space-y-3 p-5 sm:p-6">
            <p x-show="dirty" x-cloak class="text-sm text-amber-800">You have unsaved changes.</p>
            <button class="btn btn-dark w-full">Save design</button>
            <button type="submit" formaction="{{ route('admin.design.preview') }}" formmethod="POST" formtarget="_blank" class="btn btn-outline w-full">Preview on the site</button>
            <p class="text-xs text-ink/70">The preview opens the home page in a new tab with these settings, visible only to you, until you save.</p>
            <button type="submit" form="design-reset" class="w-full rounded border border-red-300 px-3 py-2 text-sm text-red-800">Reset to the Go Britain Trips brand</button>
        </section>
    </aside>
</form>
<form id="design-reset" method="POST" action="{{ route('admin.design.reset') }}" onsubmit="return confirm('Reset all colours, fonts and buttons to the brand design?')">@csrf</form>
@endsection
