@if (preg_match('/^G-[A-Z0-9]+$/i', $config['measurement_id'] ?? ''))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $config['measurement_id'] }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', @json($config['measurement_id']));
    </script>
@endif
