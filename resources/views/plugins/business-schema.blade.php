{{-- Organization details for Google (schema.org JSON-LD), built from Company & Theme. --}}
@php
    $schemaSocials = array_values(array_filter([
        \App\Models\Setting::get('linkedin_url'), \App\Models\Setting::get('facebook_url'),
        \App\Models\Setting::get('instagram_url'), \App\Models\Setting::get('x_url'),
    ]));
    $schemaPhones = array_values(array_filter([\App\Models\Setting::get('phone_ng'), \App\Models\Setting::get('phone_us')]));
    $schema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => \App\Models\Setting::get('company_name'),
        'slogan' => \App\Models\Setting::get('tagline'),
        'description' => \App\Models\Setting::get('about_intro'),
        'url' => url('/'),
        'logo' => asset('images/zazaogb-logo.png'),
        'email' => \App\Models\Setting::get('email') ?: null,
        'telephone' => $schemaPhones[0] ?? null,
        'address' => array_values(array_map(fn ($a) => ['@type' => 'PostalAddress', 'streetAddress' => $a],
            array_filter([\App\Models\Setting::get('address_ng'), \App\Models\Setting::get('address_us')]))),
        'contactPoint' => array_map(fn ($p) => ['@type' => 'ContactPoint', 'telephone' => $p, 'contactType' => 'sales'], $schemaPhones),
        'sameAs' => $schemaSocials ?: null,
    ]);
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
