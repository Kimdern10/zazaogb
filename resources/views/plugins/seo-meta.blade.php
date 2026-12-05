@php
    $seoDescription = ($pageDescription ?? null) ?: ($config['meta_description'] ?? '');
    $seoTitle = ($pageFullTitle ?? null) ?: (($pageTitle ?? null) ? $pageTitle.' | '.\App\Models\Setting::get('company_name') : \App\Models\Setting::get('company_name'));
    $seoImage = ($pageImage ?? null) ?: ($config['share_image'] ?? '');
    // Size of the share picture (WhatsApp and Facebook show the picture on the first share only when they know its size).
    $seoImageSize = null;
    if ($seoImage && ! str_starts_with($seoImage, 'http')) {
        $seoImageFile = public_path(ltrim((string) parse_url($seoImage, PHP_URL_PATH), '/'));
        $seoImageSize = is_file($seoImageFile) ? @getimagesize($seoImageFile) : null;
        $seoImage = url($seoImage);
    }
@endphp
@if (empty($pageDescription) && $seoDescription)
    <meta name="description" content="{{ $seoDescription }}">
@endif
@if (filled($config['keywords'] ?? ''))
    <meta name="keywords" content="{{ $config['keywords'] }}">
@endif
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:type" content="{{ request()->routeIs('news.show') ? 'article' : 'website' }}">
<meta property="og:site_name" content="{{ \App\Models\Setting::get('company_name') }}">
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDescription }}">
<meta property="og:url" content="{{ url()->current() }}">
@if ($seoImage)
    <meta property="og:image" content="{{ $seoImage }}">
    <meta property="og:image:secure_url" content="{{ $seoImage }}">
    @if ($seoImageSize)
        <meta property="og:image:width" content="{{ $seoImageSize[0] }}">
        <meta property="og:image:height" content="{{ $seoImageSize[1] }}">
        <meta property="og:image:type" content="{{ $seoImageSize['mime'] }}">
    @endif
    <meta property="og:image:alt" content="{{ \App\Models\Setting::get('company_name') }}">
    <meta name="twitter:image" content="{{ $seoImage }}">
@endif
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDescription }}">
