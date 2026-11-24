@php
    $brand = setting('brand_name', config('app.name'));
    $img = $seo->imageUrl();
    $org = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'TravelAgency',
        'name' => $brand,
        'legalName' => company_name(),
        'url' => url('/'),
        'logo' => setting('logo') ? asset_img(setting('logo')) : null,
        'image' => $img,
        'email' => setting('email'),
        'telephone' => setting('phone_tel') ?: null,
        'address' => setting('address') ? ['@type' => 'PostalAddress', 'streetAddress' => setting('address')] : null,
        'sameAs' => array_values(array_filter([setting('social_facebook'), setting('social_instagram'), setting('social_youtube')])) ?: null,
    ]);
    $crumbs = $seo->breadcrumbs ? [
        '@context' => 'https://schema.org', '@type' => 'BreadcrumbList',
        'itemListElement' => collect($seo->breadcrumbs)->values()->map(fn ($c, $i) => [
            '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c['name'], 'item' => $c['url'],
        ])->all(),
    ] : null;
    $flags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP;
@endphp
<title>{{ $seo->fullTitle() }}</title>
<meta name="description" content="{{ $seo->description }}">
<link rel="canonical" href="{{ $seo->canonicalUrl() }}">
@if($seo->noindex)<meta name="robots" content="noindex, follow">@else<meta name="robots" content="index, follow, max-image-preview:large">@endif
<meta property="og:type" content="{{ $seo->type }}">
<meta property="og:site_name" content="{{ $brand }}">
<meta property="og:title" content="{{ $seo->title }}">
<meta property="og:description" content="{{ $seo->description }}">
<meta property="og:url" content="{{ $seo->canonicalUrl() }}">
@if($img)<meta property="og:image" content="{{ $img }}">@endif
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seo->title }}">
<meta name="twitter:description" content="{{ $seo->description }}">
@if($img)<meta name="twitter:image" content="{{ $img }}">@endif
<meta name="theme-color" content="#1B2C44">
<script type="application/ld+json">{!! json_encode($org, $flags) !!}</script>
@if($crumbs)<script type="application/ld+json">{!! json_encode($crumbs, $flags) !!}</script>@endif
@foreach($seo->schemas as $schema)
    <script type="application/ld+json">{!! json_encode($schema, $flags) !!}</script>
@endforeach
