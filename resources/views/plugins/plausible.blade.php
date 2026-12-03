@php $plausibleDomain = preg_replace('/[^A-Za-z0-9.\-]/', '', (string) ($config['domain'] ?? '')); @endphp
@if ($plausibleDomain)
    <script defer data-domain="{{ $plausibleDomain }}" src="https://plausible.io/js/script.js"></script>
@endif
