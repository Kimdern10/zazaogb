<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="robots" content="noindex, nofollow" />

<title>
    {{ filled($title ?? null) ? $title.' · ZazaOGB Admin' : 'ZazaOGB Admin' }}
</title>

<link rel="icon" href="{{ asset('images/zazaogb-icon.png') }}" type="image/png">
<link rel="apple-touch-icon" href="{{ asset('images/zazaogb-icon.png') }}">

<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
@fonts

@vite(['resources/css/app.css', 'resources/js/app.js'])
