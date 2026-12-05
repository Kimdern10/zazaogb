{{-- Banner Ads (plugin): one of your banners for this place on the page, picked at random when there are several. --}}
@php
    $adPlace = ['ad-home' => 'home', 'ad-article' => 'article', 'ad-product' => 'product', 'ad-footer' => 'footer'][$pluginSlot] ?? '';
    $adToday = now()->toDateString();
    $adBanner = collect(\App\Support\PluginRegistry::rows($config, 'banners'))
        ->filter(fn (array $banner) => ($banner['placement'] ?? 'footer') === $adPlace
            && trim($banner['image'] ?? '') !== ''
            && (($banner['starts'] ?? '') === '' || $banner['starts'] <= $adToday)
            && (($banner['ends'] ?? '') === '' || $banner['ends'] >= $adToday))
        ->shuffle()
        ->first();
@endphp
@if ($adBanner)
    @php
        $adImage = trim($adBanner['image']);
        $adImageUrl = preg_match('~^https?://~i', $adImage) ? $adImage : asset(ltrim($adImage, '/'));
        $adLink = trim($adBanner['link'] ?? '');
        $adLink = preg_match('~^(https?://|/[^/])~i', $adLink) ? $adLink : (str_contains($adLink, '.') && ! str_contains($adLink, ' ') ? 'https://'.$adLink : '');
        $adNewTab = ($config['new_tab'] ?? 'on') === 'on';
    @endphp
    <x-ad-frame :place="$pluginSlot" :label="$config['label'] ?? ''">
        @if ($adLink !== '')
            <a href="{{ $adLink }}" class="zz-ad__link" rel="sponsored noopener" @if ($adNewTab) target="_blank" @endif>
                <img src="{{ $adImageUrl }}" alt="{{ $adBanner['title'] ?? 'Advertisement' }}" loading="lazy" decoding="async">
            </a>
        @else
            <img src="{{ $adImageUrl }}" alt="{{ $adBanner['title'] ?? 'Advertisement' }}" loading="lazy" decoding="async">
        @endif
    </x-ad-frame>
@endif
