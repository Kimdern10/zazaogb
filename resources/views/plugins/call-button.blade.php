{{-- Floating click-to-call button on phones and tablets. --}}
@php
    $callNumber = preg_replace('/[^\d+]/', '', (string) ($config['phone'] ?? ''));
    $callSide = ($config['position'] ?? 'left') === 'right' ? 'right-5' : 'left-5';
@endphp
@if ($callNumber)
    <a href="tel:{{ $callNumber }}" class="zz-call fixed bottom-5 {{ $callSide }} z-50 flex size-14 items-center justify-center rounded-full bg-brand-400 text-ink shadow-xl shadow-black/25 transition hover:scale-105 lg:hidden" aria-label="Call us">
        <x-svg-icon name="phone" class="size-6" />
    </a>
    {{-- On product pages the quote bar sits bottom-left on phones: hide the call button while it shows. --}}
    <style>@media (max-width:639px){.zz-call{width:48px;height:48px}}.zz-call{transition:transform .35s cubic-bezier(.2,.8,.2,1),opacity .25s}body:has(.zz-quote-bar.is-on) .zz-call{transform:translateY(140%);opacity:0;pointer-events:none}</style>
@endif
