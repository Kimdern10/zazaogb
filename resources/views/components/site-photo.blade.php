{{--
    Website photo. Uses the admin's upload (public/images/site/{name}.jpg|png|webp)
    and falls back to a free stock photo from App\Support\StockPhotos, in several sizes
    so phones download a small file. $sizes = how wide the photo shows (default: full screen).
    $eager = load straight away (for photos at the top of the page).
--}}
@props(['name', 'label' => null, 'fallback' => null, 'eager' => false, 'sizes' => '100vw'])
@php
    $photoName = \App\Support\StockPhotos::resolve($name, 1600) ? $name : $fallback;
    $photoUrl = $photoName ? \App\Support\StockPhotos::resolve($photoName, 1600) : null;
    $photoSrcset = $photoName ? \App\Support\StockPhotos::srcset($photoName) : null;
@endphp
@if ($photoUrl)
    <img src="{{ $photoUrl }}" @if ($photoSrcset) srcset="{{ $photoSrcset }}" sizes="{{ $sizes }}" @endif alt="{{ $label ?? '' }}" decoding="async"
         @if ($eager) fetchpriority="high" @else loading="lazy" @endif {{ $attributes->merge(['class' => 'object-cover bg-[#d6d2c9]']) }}>
@else
    <div role="img" aria-label="{{ $label ?? '' }}" {{ $attributes->merge(['class' => 'bg-[#d6d2c9]']) }}></div>
@endif
