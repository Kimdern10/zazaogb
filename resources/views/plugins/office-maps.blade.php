{{-- Google Maps for each office on the Contact page (no API key needed). --}}
@php
    $mapZoom = min(20, max(1, (int) ($config['zoom'] ?? 14)));
    $mapOffices = array_filter([
        'Nigeria office' => \App\Models\Setting::get('address_ng'),
        'USA office' => \App\Models\Setting::get('address_us'),
    ]);
@endphp
@if ($mapOffices)
    <div class="mx-auto mt-14 grid max-w-7xl gap-8 md:grid-cols-2">
        @foreach ($mapOffices as $mapLabel => $mapAddress)
            <div>
                <p class="kicker">{{ $mapLabel }}</p>
                <iframe src="https://maps.google.com/maps?q={{ urlencode($mapAddress) }}&z={{ $mapZoom }}&output=embed" title="Map: {{ $mapLabel }}"
                        class="mt-4 aspect-[16/10] w-full border border-line" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        @endforeach
    </div>
@endif
