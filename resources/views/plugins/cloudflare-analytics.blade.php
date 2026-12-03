@php $cfToken = preg_replace('/[^A-Za-z0-9]/', '', (string) ($config['token'] ?? '')); @endphp
@if ($cfToken)
    <script defer src="https://static.cloudflareinsights.com/beacon.min.js" data-cf-beacon='{"token": "{{ $cfToken }}"}' data-navigate-once></script>
@endif
