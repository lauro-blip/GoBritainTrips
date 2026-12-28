{{-- Quote popup. Open with a [data-enquiry] button (optional data-topic / data-package prefill the form; see app.js).
     Look: same navy header band as the hero quiz, reassurance lines under the form. --}}
@php
    $mAssure = array_values(array_filter([
        trim((string) setting('quiz_assure_1')) ?: 'Your Data Stays Private',
        trim((string) setting('quiz_assure_2')) ?: 'Free. No Obligation',
        trim((string) setting('quiz_assure_3')) ?: 'Support All the Way',
    ]));
@endphp
<div x-data="{ open: false, topic: '', packageId: '' }" @open-enquiry.window="open = true; topic = $event.detail?.topic || ''; packageId = $event.detail?.packageId || ''" @keydown.escape.window="open = false">
    <div x-show="open" x-cloak x-transition.opacity.duration.200ms class="fixed inset-0 z-50 flex overflow-y-auto bg-brand-dark/80 p-3 backdrop-blur-sm sm:p-4"
         role="dialog" aria-modal="true" aria-labelledby="modal-title" @click.self="open = false">
        <div class="relative m-auto w-full max-w-2xl overflow-hidden bg-white shadow-card" x-trap.noscroll="open"
             x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="translate-y-3 opacity-0" x-transition:enter-end="translate-y-0 opacity-100">
            {{-- Navy header band --}}
            <div class="on-dark relative border-b-4 border-accent bg-brand px-6 pb-5 pt-6 text-center text-white max-[360px]:pt-12 sm:px-8">
                <button type="button" class="absolute right-2 top-2 inline-flex h-11 w-11 items-center justify-center text-white/80 transition hover:bg-white/10 hover:text-white" @click="open = false" aria-label="Close">
                    <x-icon name="close" />
                </button>
                <p class="inline-flex items-center gap-2 rounded-full border border-white/30 bg-white/10 px-3 py-1.5 text-xs sm:text-sm">
                    <span class="flex text-highlight" role="img" aria-label="5 stars">@for($i = 0; $i < 5; $i++)<x-icon name="star-fill" class="h-3.5 w-3.5" />@endfor</span>
                    <span><strong>{{ setting('rating_score', '4.9/5') }}</strong> Traveler Rating</span>
                </p>
                <h2 id="modal-title" class="mt-4 !font-serif !text-[clamp(.875rem,3.9vw,1.75rem)] !leading-tight !text-white">{{ setting('modal_heading') }}</h2>
                <p class="mt-2 text-sm text-white/85">Takes less than a minute. No obligation.</p>
                {{-- When opened from a package card: which package the quote is for --}}
                <p x-show="packageId" x-cloak class="mx-auto mt-4 flex max-w-md items-start gap-2 border border-accent/60 bg-white/10 px-3 py-2 text-left text-sm">
                    <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-accent" />
                    <span><span class="font-semibold text-accent">Quote for:</span> <span x-text="topic.replace(/^I would like a quote for:\s*/, '')"></span></span>
                </p>
            </div>

            <div class="p-5 sm:p-8">
                <template x-if="open">
                    <div x-init="if (topic) $nextTick(() => { const t = $el.querySelector('textarea[name=message]'); if (t && !t.value) t.value = topic; })">
                        <x-enquiry-form form-name="header_modal" uid="modal" :extras="true" :compact="true" :bind-package="true" submit="Get my free quote" />
                    </div>
                </template>
                @if($mAssure)
                    <ul class="mt-5 flex flex-wrap items-center justify-center gap-x-5 gap-y-1 border-t border-brand-soft/15 pt-4 text-xs font-medium text-brand">
                        @foreach($mAssure as $line)
                            <li class="inline-flex items-center gap-1.5"><x-icon name="check" class="h-3.5 w-3.5 text-success" />{{ $line }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</div>
