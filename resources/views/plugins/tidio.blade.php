@php $tidioKey = preg_replace('/[^A-Za-z0-9]/', '', (string) ($config['public_key'] ?? '')); @endphp
@if ($tidioKey)
    <script src="https://code.tidio.co/{{ $tidioKey }}.js" async ></script>
@endif
