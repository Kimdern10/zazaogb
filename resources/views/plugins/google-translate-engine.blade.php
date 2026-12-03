@php
    $languageNames = [
        'en' => ['English', 'GB'], 'fr' => ['Français', 'FR'], 'ar' => ['العربية', 'SA'], 'zh-CN' => ['中文', 'CN'],
        'es' => ['Español', 'ES'], 'pt' => ['Português', 'PT'], 'de' => ['Deutsch', 'DE'], 'hi' => ['हिन्दी', 'IN'],
        'it' => ['Italiano', 'IT'], 'ru' => ['Русский', 'RU'], 'tr' => ['Türkçe', 'TR'], 'ja' => ['日本語', 'JP'],
        'ko' => ['한국어', 'KR'], 'nl' => ['Nederlands', 'NL'], 'sw' => ['Kiswahili', 'KE'], 'ha' => ['Hausa', 'NG'],
        'yo' => ['Yorùbá', 'NG'], 'ig' => ['Igbo', 'NG'], 'id' => ['Bahasa Indonesia', 'ID'], 'vi' => ['Tiếng Việt', 'VN'],
        'pl' => ['Polski', 'PL'], 'uk' => ['Українська', 'UA'], 'fa' => ['فارسی', 'IR'], 'ur' => ['اردو', 'PK'],
    ];
    $codes = array_values(array_unique(array_filter(array_map('trim', explode(',', 'en,'.($config['languages'] ?? ''))))));
    $languages = collect($codes)->mapWithKeys(fn ($code) => [$code => [
        'name' => $languageNames[$code][0] ?? strtoupper($code),
        'flag' => $languageNames[$code][1] ?? null,
    ]])->all();
    // Google needs the codes with no spaces ("en,fr,ar"), otherwise it offers no languages.
    $includedLanguages = str_replace(' ', '', implode(',', array_keys($languages)));
@endphp

{{-- Hidden Google engine. The language picker (google-translate.blade.php) drives it. --}}
<div id="google_translate_element" aria-hidden="true"></div>
<style>
    /* Hide Google's own bar, tooltips and highlights: our picker is the only control. */
    #google_translate_element { position: absolute !important; left: -9999px !important; top: 0; width: 1px; height: 1px; overflow: hidden; }
    .goog-te-banner-frame, iframe.skiptranslate, .skiptranslate > iframe, #goog-gt-tt, .goog-te-balloon-frame, .goog-tooltip, .VIpgJd-ZVi9od-ORHb-OEVmcd, .VIpgJd-ZVi9od-aZ2wEe-wOHMyf, .VIpgJd-yAWNEb-L7lbkb { display: none !important; visibility: hidden !important; }
    html, body { top: 0 !important; }
    .goog-text-highlight, font[style*="background-color"] { background: none !important; box-shadow: none !important; }
</style>
<script>
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'en',
            // Google needs the codes with no spaces ("en,fr,ar"), otherwise it offers no languages.
            includedLanguages: @json($includedLanguages),
            autoDisplay: false
        }, 'google_translate_element');
    }
</script>
<script>
    // Speed: Google's translator (about 150 KB) is only downloaded when a visitor opens the language menu,
    // or straight away if they already chose a language earlier.
    window.zzLoadTranslate = window.zzLoadTranslate || function () {
        // Already loaded on an earlier page (pages change without a full reload): just rebuild the hidden menu.
        if (window.google && window.google.translate && window.google.translate.TranslateElement) {
            if (!document.querySelector('.goog-te-combo')) googleTranslateElementInit();
            return;
        }
        if (window.zzTranslateLoading) return;
        window.zzTranslateLoading = true;
        var s = document.createElement('script');
        s.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
        s.async = true;
        document.head.appendChild(s);
    };
    if (/(?:^|;\s*)googtrans=\/[^/]+\/[^;]+/.test(document.cookie)) window.zzLoadTranslate();
</script>
