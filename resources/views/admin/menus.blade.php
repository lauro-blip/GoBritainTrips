@extends('layouts.admin')
@section('title', 'Menus')

@php $sm = 'rounded border border-line bg-white px-2 py-1 text-sm disabled:opacity-30'; @endphp

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <h1 class="!text-3xl">Menus &amp; footer</h1>
    <a class="btn btn-outline" href="{{ route('home') }}" target="_blank" rel="noopener">View site &nearr;</a>
</div>

<form method="POST" action="{{ route('admin.menus.update') }}" @submit="dirty = false"
      x-data="{
        h: @js($header), f: @js($footer), choices: @js($choices), headerLabels: @js($headerLabels), footerLabels: @js($footerLabels), mega: @js($mega), dirty: false,
        json(v) { return JSON.stringify(v); },
        move(list, i, d) { const j = i + d; if (j < 0 || j >= list.length) return; [list[i], list[j]] = [list[j], list[i]]; },
        remove(list, i) { list.splice(i, 1); },
        pick(o, url) { const c = this.choices.find(x => x.url === url); if (c) { o.url = c.url; if (! o.label) o.label = c.label; } },
        addHeaderLink() { if (this.h.items.length < 12) this.h.items.push({ key: 'link', label: '', url: '', hidden: false }); },
        addFooterColumn() { if (this.f.columns.length < 8) this.f.columns.push({ key: 'links', title: '', hidden: false, links: [] }); },
        addColumnLink(c) { if (c.links.length < 10) c.links.push({ label: '', url: '' }); },
        addBottomLink() { if (this.f.bottom_links.length < 12) this.f.bottom_links.push({ label: '', url: '' }); },
      }"
      @input="dirty = true" @change="dirty = true"
      class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_300px]">
    @csrf @method('PUT')
    <input type="hidden" name="header_json" :value="json(h)">
    <input type="hidden" name="footer_json" :value="json(f)">

    <div class="min-w-0 space-y-6">
        {{-- ============ HEADER ============ --}}
        <section class="card p-5 sm:p-6">
            <h2 class="!text-2xl">Header menu</h2>
            <p class="mb-4 text-sm text-ink/80">Rename, reorder or hide the menu items. Items with a dropdown keep it (its content comes from <a class="link" href="{{ route('admin.content-pages.index') }}">Inner pages</a>). Add your own links below.</p>
            <ol class="space-y-2">
                <template x-for="(it, i) in h.items" :key="i">
                    <li class="flex flex-wrap items-center gap-2 rounded-lg border p-3" :class="it.hidden ? 'border-dashed border-line bg-surface-alt/50 opacity-70' : 'border-line bg-white'">
                        <span class="grid size-7 shrink-0 place-items-center rounded-full bg-brand text-xs font-semibold text-white" x-text="i + 1"></span>
                        <div class="min-w-48 flex-1">
                            <input type="text" x-model="it.label" maxlength="40" class="field-input" :aria-label="'Menu label ' + (i + 1)" placeholder="Label">
                            <p class="mt-1 text-xs text-ink/70" x-show="it.key !== 'link'"><span x-text="'Built-in: ' + headerLabels[it.key]"></span><span x-show="mega.includes(it.key)"> (with dropdown)</span><span x-show="it.hidden"> &middot; hidden</span></p>
                            <div x-show="it.key === 'link'" class="mt-2 flex flex-wrap gap-2">
                                <select class="field-input max-w-56 text-sm" @change="pick(it, $event.target.value); $event.target.value = ''"><option value="">Pick a page…</option><template x-for="c in choices" :key="c.url"><option :value="c.url" x-text="c.label"></option></template></select>
                                <input type="text" x-model="it.url" maxlength="300" placeholder="/page or https://…" class="field-input min-w-48 flex-1 text-sm" aria-label="Link address">
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-1">
                            <button type="button" class="{{ $sm }}" @click="move(h.items, i, -1)" :disabled="i === 0" aria-label="Move up">&uarr;</button>
                            <button type="button" class="{{ $sm }}" @click="move(h.items, i, 1)" :disabled="i === h.items.length - 1" aria-label="Move down">&darr;</button>
                            <button type="button" class="{{ $sm }}" @click="it.hidden = ! it.hidden" x-text="it.hidden ? 'Show' : 'Hide'"></button>
                            <button type="button" class="{{ $sm }} border-red-300 text-red-800" x-show="it.key === 'link'" @click="remove(h.items, i)">Remove</button>
                        </div>
                    </li>
                </template>
            </ol>
            <button type="button" class="btn btn-outline mt-3 !min-h-9 !py-1.5 disabled:opacity-40" @click="addHeaderLink()" :disabled="h.items.length >= 12">+ Add a link</button>
            <p class="mt-2 text-xs text-ink/70">Tip: 6 or 7 items fit on one line on laptop screens. Phones show the same items in the slide-down menu.</p>

            <div class="mt-6 grid gap-4 border-t border-line pt-5 sm:grid-cols-2">
                <div><label class="field-label" for="cta-l">Top bar button label</label><input id="cta-l" type="text" x-model="h.cta_label" maxlength="40" class="field-input" placeholder="Start Your Adventure"></div>
                <div><label class="field-label" for="cta-u">Top bar button link</label>
                    <input id="cta-u" type="text" x-model="h.cta_url" maxlength="300" class="field-input" placeholder="Empty opens the quote form">
                    <p class="mt-1 text-xs text-ink/70">Leave empty to open the quote form (best for Google Ads leads). The top bar is shown on tablets and computers.</p></div>
            </div>
        </section>

        {{-- ============ FOOTER ============ --}}
        <section class="card p-5 sm:p-6">
            <h2 class="!text-2xl">Footer columns</h2>
            <p class="mb-4 text-sm text-ink/80">Reorder, rename or hide the footer columns, or add a column of your own links. The logo text is in <a class="link" href="{{ route('admin.settings.edit') }}">Site settings</a> (Footer text); contact details are in <a class="link" href="{{ route('admin.trust.edit') }}">Trust &amp; tracking</a>.</p>
            <ol class="space-y-3">
                <template x-for="(c, i) in f.columns" :key="i">
                    <li class="rounded-lg border p-3" :class="c.hidden ? 'border-dashed border-line bg-surface-alt/50 opacity-70' : 'border-line bg-white'">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="grid size-7 shrink-0 place-items-center rounded-full bg-brand text-xs font-semibold text-white" x-text="i + 1"></span>
                            <div class="min-w-48 flex-1">
                                <input type="text" x-model="c.title" maxlength="40" class="field-input" :aria-label="'Column title ' + (i + 1)" placeholder="Column title" :disabled="c.key === 'brand'">
                                <p class="mt-1 text-xs text-ink/70"><span x-text="c.key === 'links' ? 'Your own links' : 'Built-in: ' + footerLabels[c.key]"></span><span x-show="c.hidden"> &middot; hidden</span></p>
                            </div>
                            <div class="flex flex-wrap gap-1">
                                <button type="button" class="{{ $sm }}" @click="move(f.columns, i, -1)" :disabled="i === 0" aria-label="Move up">&uarr;</button>
                                <button type="button" class="{{ $sm }}" @click="move(f.columns, i, 1)" :disabled="i === f.columns.length - 1" aria-label="Move down">&darr;</button>
                                <button type="button" class="{{ $sm }}" @click="c.hidden = ! c.hidden" x-text="c.hidden ? 'Show' : 'Hide'"></button>
                                <button type="button" class="{{ $sm }} border-red-300 text-red-800" x-show="c.key === 'links'" @click="remove(f.columns, i)">Remove</button>
                            </div>
                        </div>
                        <div x-show="c.key === 'links'" class="mt-3 space-y-2 border-t border-line pt-3">
                            <template x-for="(l, j) in c.links" :key="j">
                                <div class="flex flex-wrap items-center gap-2">
                                    <input type="text" x-model="l.label" maxlength="60" class="field-input min-w-40 flex-1 text-sm" placeholder="Link text" :aria-label="'Link text ' + (j + 1)">
                                    <select class="field-input max-w-48 text-sm" @change="pick(l, $event.target.value); $event.target.value = ''" aria-label="Pick a page"><option value="">Pick a page…</option><template x-for="o in choices" :key="o.url"><option :value="o.url" x-text="o.label"></option></template></select>
                                    <input type="text" x-model="l.url" maxlength="300" class="field-input min-w-40 flex-1 text-sm" placeholder="/page or https://…" :aria-label="'Link address ' + (j + 1)">
                                    <button type="button" class="{{ $sm }} border-red-300 text-red-800" @click="remove(c.links, j)">Remove</button>
                                </div>
                            </template>
                            <button type="button" class="btn btn-outline !min-h-9 !py-1.5 disabled:opacity-40" @click="addColumnLink(c)" :disabled="c.links.length >= 10">+ Add a link</button>
                        </div>
                    </li>
                </template>
            </ol>
            <button type="button" class="btn btn-outline mt-3 !min-h-9 !py-1.5 disabled:opacity-40" @click="addFooterColumn()" :disabled="f.columns.length >= 8">+ Add a column of links</button>
        </section>

        <section class="card p-5 sm:p-6">
            <h2 class="!text-2xl">Footer bottom bar</h2>
            <div class="mt-4"><label class="field-label" for="copy">Copyright line</label>
                <input id="copy" type="text" x-model="f.copyright" maxlength="160" class="field-input">
                <p class="mt-1 text-xs text-ink/70">{brand} becomes the brand name and {year} the current year.</p></div>
            <h3 class="mt-6 !text-xl">Bottom links</h3>
            <div class="mt-3 space-y-2">
                <template x-for="(l, j) in f.bottom_links" :key="j">
                    <div class="flex flex-wrap items-center gap-2">
                        <input type="text" x-model="l.label" maxlength="60" class="field-input min-w-40 flex-1 text-sm" placeholder="Link text" :aria-label="'Bottom link text ' + (j + 1)">
                        <select class="field-input max-w-48 text-sm" @change="pick(l, $event.target.value); $event.target.value = ''" aria-label="Pick a page"><option value="">Pick a page…</option><template x-for="o in choices" :key="o.url"><option :value="o.url" x-text="o.label"></option></template></select>
                        <input type="text" x-model="l.url" maxlength="300" class="field-input min-w-40 flex-1 text-sm" placeholder="/page or https://…" :aria-label="'Bottom link address ' + (j + 1)">
                        <button type="button" class="{{ $sm }}" @click="move(f.bottom_links, j, -1)" :disabled="j === 0" aria-label="Move up">&uarr;</button>
                        <button type="button" class="{{ $sm }}" @click="move(f.bottom_links, j, 1)" :disabled="j === f.bottom_links.length - 1" aria-label="Move down">&darr;</button>
                        <button type="button" class="{{ $sm }} border-red-300 text-red-800" @click="remove(f.bottom_links, j)">Remove</button>
                    </div>
                </template>
            </div>
            <button type="button" class="btn btn-outline mt-3 !min-h-9 !py-1.5 disabled:opacity-40" @click="addBottomLink()" :disabled="f.bottom_links.length >= 12">+ Add a link</button>
        </section>
    </div>

    <aside class="space-y-6 xl:sticky xl:top-6 xl:self-start">
        <section class="card space-y-3 p-5 sm:p-6">
            <p x-show="dirty" x-cloak class="text-sm text-amber-800">You have unsaved changes.</p>
            <button class="btn btn-dark w-full">Save menus</button>
            <button type="submit" form="menus-reset" class="w-full rounded border border-red-300 px-3 py-2 text-sm text-red-800">Reset to the original menus</button>
        </section>
    </aside>
</form>
<form id="menus-reset" method="POST" action="{{ route('admin.menus.reset') }}" onsubmit="return confirm('Reset the header menu, top bar button and footer to the original?')">@csrf</form>
@endsection
