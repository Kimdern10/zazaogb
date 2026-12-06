{{-- Google Maps for each office on the Contact page (no API key needed).
     Uses the address + ZIP/postcode typed in the plugin settings, or the Company address when those are empty. --}}
@php
    $mapZoom = min(20, max(1, (int) ($config['zoom'] ?? 14)));
    $mapPlace = function (string $prefix, string $settingKey) use ($config): string {
        $address = trim((string) ($config[$prefix.'_address'] ?? '')) ?: trim((string) \App\Models\Setting::get($settingKey));
        $zip = trim((string) ($config[$prefix.'_zip'] ?? ''));

        return trim($address.($zip !== '' && ! str_contains($address, $zip) ? ' '.$zip : ''));
    };
    $mapOffices = array_filter([
        'Nigeria office' => $mapPlace('ng', 'address_ng'),
        'USA office' => $mapPlace('us', 'address_us'),
    ]);
@endphp
@if ($mapOffices)
    <div class="mx-auto mt-14 grid max-w-7xl gap-8 md:grid-cols-2">
        @foreach ($mapOffices as $mapLabel => $mapAddress)
            <div>
                <p class="kicker">{{ $mapLabel }}</p>
                <iframe src="https://maps.google.com/maps?q={{ urlencode($mapAddress) }}&z={{ $mapZoom }}&output=embed" title="Map: {{ $mapLabel }}"
                        class="mt-4 aspect-[16/10] w-full border border-line" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($mapAddress) }}" target="_blank" rel="noopener"
                   class="mt-3 inline-block text-sm font-semibold text-ink underline decoration-brand-400 decoration-2 underline-offset-4">Open in Google Maps</a>
            </div>
        @endforeach
    </div>
@endif
