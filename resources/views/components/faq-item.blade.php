@props(['question'])
{{-- Native <details>: accessible, no JavaScript, answer stays in the HTML for crawlers. --}}
<details class="group border-b border-brand/15 py-4">
    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-lg font-semibold text-brand [&::-webkit-details-marker]:hidden">
        <span>{{ $question }}</span>
        <x-icon name="chevron-down" class="h-5 w-5 shrink-0 transition-transform group-open:rotate-180" />
    </summary>
    <div class="mt-3 text-base leading-relaxed">{{ $slot }}</div>
</details>
