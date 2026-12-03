@php $gtmId = strtoupper(preg_replace('/[^A-Za-z0-9-]/', '', (string) ($config['container_id'] ?? ''))); @endphp
@if (str_starts_with($gtmId, 'GTM-'))
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtmId }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
@endif
