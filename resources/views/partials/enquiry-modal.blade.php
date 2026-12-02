{{-- Header "Start Your Adventure" modal. Open with: $dispatch('open-enquiry') (optionally {detail: {package: id}} is not used: package forms are inline) --}}
<div x-data="{ open: false, topic: '', packageId: '' }" @open-enquiry.window="open = true; topic = $event.detail?.topic || ''; packageId = $event.detail?.packageId || ''" @keydown.escape.window="open = false">
    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-brand-dark/70 p-4 sm:items-center"
         role="dialog" aria-modal="true" aria-labelledby="modal-title" @click.self="open = false">
        <div class="relative my-8 w-full max-w-xl bg-white p-6 shadow-card sm:p-8" x-trap.noscroll="open">
            <button type="button" class="absolute right-3 top-3 inline-flex h-11 w-11 items-center justify-center text-brand hover:bg-surface" @click="open = false" aria-label="Close">
                <x-icon name="close" />
            </button>
            <h2 id="modal-title" class="pr-10 text-xl sm:text-3xl">{{ setting('modal_heading') }}</h2>
            <p class="mb-4 mt-1 text-sm">Takes less than a minute. No obligation.</p>
            <template x-if="open">
                <div x-init="if (topic) $nextTick(() => { const t = $el.querySelector('textarea[name=message]'); if (t && !t.value) t.value = topic; })">
                    <x-enquiry-form form-name="header_modal" uid="modal" :extras="true" :compact="true" :bind-package="true" submit="Get my free quote" />
                </div>
            </template>
        </div>
    </div>
</div>
