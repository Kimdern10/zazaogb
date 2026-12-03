{{-- Calendly "Book a meeting" floating button. --}}
@php $calendlyUrl = (string) ($config['url'] ?? ''); @endphp
@if (str_starts_with($calendlyUrl, 'https://calendly.com/'))
    <link href="https://assets.calendly.com/assets/external/widget.css" rel="stylesheet">
    <script src="https://assets.calendly.com/assets/external/widget.js" async data-navigate-once></script>
    <button type="button" class="fixed bottom-24 right-5 z-40 inline-flex items-center gap-2 bg-ink px-4 py-3 text-sm font-semibold text-white shadow-xl transition hover:bg-brand-400 hover:text-ink"
            onclick="window.Calendly ? Calendly.initPopupWidget({ url: {{ \Illuminate\Support\Js::from($calendlyUrl) }} }) : window.open({{ \Illuminate\Support\Js::from($calendlyUrl) }}, '_blank')">
        <x-svg-icon name="clock" class="size-4" /> {{ $config['text'] ?: 'Book a meeting' }}
    </button>
@endif
