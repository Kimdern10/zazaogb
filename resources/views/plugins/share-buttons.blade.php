{{-- Floating share bar. Uses the current page address, so it updates after Livewire page changes. --}}
@php $shareSide = ($config['position'] ?? 'left') === 'right' ? 'right-0' : 'left-0'; @endphp
<div class="zz-share fixed {{ $shareSide }} top-1/2 z-40 hidden -translate-y-1/2 flex-col" x-data
     aria-label="Share this page">
    @foreach ([
        ['WhatsApp', 'https://wa.me/?text=', 'bg-[#25D366] text-white'],
        ['LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url=', 'bg-ink text-white'],
        ['Facebook', 'https://www.facebook.com/sharer/sharer.php?u=', 'bg-ink text-white'],
        ['X', 'https://twitter.com/intent/tweet?url=', 'bg-ink text-white'],
    ] as [$network, $shareBase, $shareColors])
        <a :href="'{{ $shareBase }}' + encodeURIComponent(location.href)" target="_blank" rel="noopener" data-no-navigate
           class="flex size-11 items-center justify-center {{ $shareColors }} transition hover:bg-brand-400 hover:text-ink" title="Share on {{ $network }}">
            <x-social-icon :name="$network" class="size-[18px]" />
        </a>
    @endforeach
    <a :href="'mailto:?subject=' + encodeURIComponent(document.title) + '&body=' + encodeURIComponent(location.href)" data-no-navigate
       class="flex size-11 items-center justify-center bg-ink text-white transition hover:bg-brand-400 hover:text-ink" title="Share by email">
        <x-svg-icon name="mail" class="size-[18px]" />
    </a>
</div>
{{-- Only on wide screens, where there is empty space beside the page; on smaller screens it would cover text. --}}
<style>@media (min-width: 1400px) { .zz-share { display: flex; } }</style>
