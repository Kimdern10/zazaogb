@foreach (['google' => 'google-site-verification', 'bing' => 'msvalidate.01', 'yandex' => 'yandex-verification', 'pinterest' => 'p:domain_verify'] as $engine => $metaName)
    @if (filled($config[$engine] ?? null))
        <meta name="{{ $metaName }}" content="{{ trim(preg_replace('/^.*content=["\']?([^"\'>\s]+).*$/s', '$1', $config[$engine])) }}">
    @endif
@endforeach
