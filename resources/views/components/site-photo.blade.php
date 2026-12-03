{{--
    Website photo. Uses the admin's upload (public/images/site/{name}.jpg|png|webp)
    and falls back to a free stock photo from App\Support\StockPhotos.
--}}
@props(['name', 'label' => null, 'fallback' => null, 'eager' => false])
@php
    $photoUrl = \App\Support\StockPhotos::resolve($name, 1600) ?? ($fallback ? \App\Support\StockPhotos::resolve($fallback, 1600) : null);
@endphp
@if ($photoUrl)
    <img src="{{ $photoUrl }}" alt="{{ $label ?? '' }}" decoding="async" @unless ($eager) loading="lazy" @endunless {{ $attributes->merge(['class' => 'object-cover bg-[#d6d2c9]']) }}>
@else
    <div role="img" aria-label="{{ $label ?? '' }}" {{ $attributes->merge(['class' => 'bg-[#d6d2c9]']) }}></div>
@endif
