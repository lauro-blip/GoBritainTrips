@props(['src', 'alt' => '', 'sizes' => '100vw', 'eager' => false, 'class' => ''])
@php $info = picture_info($src); @endphp
@if($info)
    <img src="{{ asset_img($src) }}" srcset="{{ $info['srcset'] }}" sizes="{{ $sizes }}"
         width="{{ $info['w'] }}" height="{{ $info['h'] }}" alt="{{ $alt }}"
         @if($eager) fetchpriority="high" decoding="async" @else loading="lazy" decoding="async" @endif
         {{ $attributes->merge(['class' => $class]) }}>
@else
    {{-- Missing image: visible, labelled placeholder (see docs/reference/IMAGE_CREDITS.md) --}}
    <div role="img" aria-label="{{ $alt }}" {{ $attributes->merge(['class' => 'flex items-center justify-center bg-surface-alt text-sm text-ink '.$class]) }} style="aspect-ratio:3/2">[Image placeholder]</div>
@endif
