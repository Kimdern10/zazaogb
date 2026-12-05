{{-- Google AdSense (plugin). In <head>: the AdSense script (auto ads). In each ad space: an ad unit, or a grey box in Test mode. --}}
@php
    $adsPublisher = preg_match('/^(?:ca-)?(pub-\d{10,20})$/', trim($config['publisher_id'] ?? ''), $adsMatch) ? 'ca-'.$adsMatch[1] : null;
    $adsMode = $config['mode'] ?? 'test';
@endphp
@if ($pluginSlot === 'head')
    @if ($adsPublisher && $adsMode !== 'test')
        @if (($config['consent'] ?? 'always') === 'after')
            <script>
                (function () {
                    function loadAds() {
                        if (window.zzAdsLoaded) return;
                        window.zzAdsLoaded = true;
                        var script = document.createElement('script');
                        script.async = true;
                        script.crossOrigin = 'anonymous';
                        script.src = 'https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' + @json($adsPublisher);
                        document.head.appendChild(script);
                    }
                    var accepted = false;
                    try { accepted = localStorage.getItem('zazaogb_cookies') === 'yes'; } catch (e) {}
                    if (accepted) { loadAds(); return; }
                    document.addEventListener('click', function (event) {
                        if (event.target.closest && event.target.closest('#cookie-consent-accept')) { loadAds(); }
                    });
                })();
            </script>
        @else
            <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ $adsPublisher }}" crossorigin="anonymous"></script>
        @endif
    @endif
@else
    @php
        $adsUnit = trim((string) ($config[['ad-home' => 'slot_home', 'ad-article' => 'slot_article', 'ad-product' => 'slot_product', 'ad-footer' => 'slot_footer'][$pluginSlot] ?? ''] ?? ''));
    @endphp
    @if ($adsMode === 'test')
        <x-ad-frame :place="$pluginSlot" :label="$config['label'] ?? 'Advertisement'">
            <div class="zz-ad__test">
                <strong>Google ad space</strong>
                <span>Test mode: a real Google ad will show here once your AdSense account is approved.</span>
            </div>
        </x-ad-frame>
    @elseif ($adsPublisher && in_array($adsMode, ['units', 'both'], true) && preg_match('/^\d{5,20}$/', $adsUnit))
        <x-ad-frame :place="$pluginSlot" :label="$config['label'] ?? 'Advertisement'">
            <ins class="adsbygoogle" style="display:block" data-ad-client="{{ $adsPublisher }}" data-ad-slot="{{ $adsUnit }}" data-ad-format="auto" data-full-width-responsive="true"></ins>
            <script>(window.adsbygoogle = window.adsbygoogle || []).push({});</script>
        </x-ad-frame>
    @endif
@endif
