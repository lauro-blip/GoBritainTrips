{{-- Cookie consent. Shown by app.js until a choice is saved. Reject is as easy as Accept. Hidden without JS (no tracking loads without JS either). --}}
<div id="cookie-banner" role="region" aria-label="Cookie consent" hidden class="fixed inset-x-3 bottom-3 z-[70] max-h-[85vh] overflow-y-auto rounded-lg border border-line bg-white p-5 text-brand shadow-2xl sm:inset-x-auto sm:bottom-5 sm:left-5 sm:w-[26rem]">
    <p class="font-display text-base font-semibold" data-cc-title tabindex="-1">Your cookie choices</p>
    <p class="mt-2 text-sm leading-relaxed">We use essential cookies to run this site and keep our forms secure. With your permission we also use analytics and advertising cookies to improve the site and measure our ads. You can change your mind at any time. <a href="{{ route('cookies') }}" class="link">Cookie policy</a></p>
    <div data-cc-panel hidden class="mt-4 space-y-3 border-t border-line pt-4 text-sm">
        <label class="flex items-start gap-3"><input type="checkbox" checked disabled class="mt-0.5 h-5 w-5"><span><strong>Essential</strong><br>Needed for the site and forms to work and stay secure. Always on.</span></label>
        <label class="flex items-start gap-3"><input type="checkbox" data-cc-a class="mt-0.5 h-5 w-5"><span><strong>Analytics</strong><br>Helps us see how the site is used (Google Analytics via Tag Manager, Microsoft Clarity).</span></label>
        <label class="flex items-start gap-3"><input type="checkbox" data-cc-m class="mt-0.5 h-5 w-5"><span><strong>Marketing</strong><br>Measures our Google and Meta adverts and remembers which advert brought you here.<span data-cc-gpc hidden class="mt-1 block text-xs">Your browser's Global Privacy Control signal is on, so marketing stays off.</span></span></label>
    </div>
    <div class="mt-4 grid grid-cols-2 gap-2">
        <button type="button" data-cc="reject" class="btn btn-primary !px-3 !text-[12px]">Reject all</button>
        <button type="button" data-cc="accept" class="btn btn-primary !px-3 !text-[12px]">Accept all</button>
        <button type="button" data-cc="custom" class="btn btn-outline col-span-2 !text-[12px]">Choose cookies</button>
        <button type="button" data-cc="save" hidden class="btn btn-outline col-span-2 !text-[12px]">Save my choices</button>
    </div>
</div>
