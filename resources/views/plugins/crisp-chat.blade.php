@php $crispId = preg_replace('/[^A-Za-z0-9-]/', '', (string) ($config['website_id'] ?? '')); @endphp
@if ($crispId)
    <script data-navigate-once>
        window.$crisp = window.$crisp || [];
        window.CRISP_WEBSITE_ID = @js($crispId);
        (function () { if (document.getElementById('crisp-loader')) return; var s = document.createElement('script'); s.id = 'crisp-loader'; s.src = 'https://client.crisp.chat/l.js'; s.async = 1; document.head.appendChild(s); })();
    </script>
@endif
