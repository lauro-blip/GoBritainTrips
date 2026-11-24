@props(['title', 'eyebrow' => null, 'subtitle' => null, 'align' => 'center', 'tag' => 'h2', 'dark' => false, 'id' => null])
<div {{ $attributes->merge(['class' => 'mb-10 max-w-3xl '.($align === 'center' ? 'mx-auto text-center' : '')]) }}>
    @if($eyebrow)<p class="eyebrow">{{ $eyebrow }}</p>@endif
    <{{ $tag }} @if($id) id="{{ $id }}" @endif class="{{ $dark ? '!text-white' : '' }}">{{ $title }}</{{ $tag }}>
    @if($subtitle)<p class="mt-3 text-lg {{ $dark ? 'text-white/90' : 'text-ink' }}">{{ $subtitle }}</p>@endif
</div>
