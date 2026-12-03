{{-- Social network icon. name: LinkedIn, Facebook, Instagram, X, WhatsApp --}}
@props(['name'])
@php
    // Use the default size only when the caller did not give one, so size-4, size-6 etc. always win.
    $iconClass = (string) $attributes->get('class', '');
    $iconSize = preg_match('/(^|\s)(size-|w-|h-)/', $iconClass) ? '' : 'size-5 ';
@endphp
@switch($name)
    @case('LinkedIn')
        <svg {{ $attributes->merge(['class' => trim($iconSize.'shrink-0')]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
        @break
    @case('Facebook')
        <svg {{ $attributes->merge(['class' => trim($iconSize.'shrink-0')]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
        @break
    @case('Instagram')
        <svg {{ $attributes->merge(['class' => trim($iconSize.'shrink-0')]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
        @break
    @case('X')
        <svg {{ $attributes->merge(['class' => trim($iconSize.'shrink-0')]) }} viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
        @break
    @case('WhatsApp')
        <svg {{ $attributes->merge(['class' => trim($iconSize.'shrink-0')]) }} viewBox="0 0 32 32" fill="currentColor" aria-hidden="true"><path d="M16.04 3C8.86 3 3.03 8.82 3.03 16c0 2.29.6 4.53 1.74 6.5L3 29l6.68-1.75A12.94 12.94 0 0 0 16.04 29C23.2 29 29 23.18 29 16S23.2 3 16.04 3Zm0 23.8c-1.98 0-3.92-.53-5.62-1.54l-.4-.24-3.96 1.04 1.06-3.86-.26-.4A10.75 10.75 0 0 1 5.24 16c0-5.96 4.84-10.8 10.8-10.8S26.8 10.04 26.8 16s-4.8 10.8-10.76 10.8Zm5.86-8.1c-.32-.16-1.9-.94-2.2-1.04-.29-.11-.5-.16-.72.16-.21.32-.82 1.04-1.01 1.25-.19.22-.37.24-.69.08-.32-.16-1.36-.5-2.59-1.6-.96-.85-1.6-1.9-1.79-2.22-.19-.32-.02-.5.14-.65.14-.15.32-.38.48-.56.16-.19.21-.32.32-.54.1-.21.05-.4-.03-.56-.08-.16-.72-1.73-.98-2.37-.26-.62-.52-.54-.72-.55h-.61c-.21 0-.56.08-.85.4-.29.32-1.12 1.1-1.12 2.67 0 1.57 1.15 3.1 1.31 3.3.16.22 2.26 3.45 5.47 4.84 3.21 1.39 3.21.93 3.79.87.58-.05 1.9-.78 2.17-1.53.27-.75.27-1.4.19-1.53-.08-.13-.29-.21-.61-.37Z"/></svg>
        @break
@endswitch
