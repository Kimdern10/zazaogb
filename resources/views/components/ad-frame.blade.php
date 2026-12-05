{{-- A labelled space for one advert (Google AdSense or Banner Ads plugins).
     Wide places (home page, above the footer) get their own white band; the others sit inside the page. --}}
@props(['place', 'label' => ''])
@php($adWide = in_array($place, ['ad-home', 'ad-footer'], true))
@once
    <style>
        .zz-ad-band { background: #fff; border-top: 1px solid rgb(0 0 0 / .08); padding: 2.5rem 0; }
        .zz-ad { width: 100%; }
        .zz-ad + .zz-ad, .zz-ad-band + .zz-ad-band { margin-top: 1.5rem; }
        .zz-ad--ad-article { margin-top: 3rem; }
        .zz-ad__label { margin: 0 0 .5rem; font-size: 10px; font-weight: 600; letter-spacing: .2em; text-transform: uppercase; color: #94a3b8; }
        .zz-ad img { display: block; width: 100%; height: auto; }
        .zz-ad__link { display: block; transition: opacity .2s; }
        .zz-ad__link:hover { opacity: .9; }
        .zz-ad__test { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .25rem; min-height: 120px; padding: 1.25rem; border: 2px dashed #cbd5e1; background: #f8fafc; color: #64748b; font-size: 14px; text-align: center; }
        .zz-ad__test strong { color: #0f172a; font-size: 15px; }
        .zz-ad--ad-product .zz-ad__test { min-height: 250px; }
    </style>
@endonce
@if ($adWide)
    <section class="zz-ad-band" aria-label="{{ $label ?: 'Advertisement' }}">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
@endif
            <div class="zz-ad zz-ad--{{ $place }}">
                @if (filled($label))
                    <p class="zz-ad__label">{{ $label }}</p>
                @endif
                {{ $slot }}
            </div>
@if ($adWide)
        </div>
    </section>
@endif
