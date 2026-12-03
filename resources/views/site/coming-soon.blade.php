<!DOCTYPE html>
<html lang="en" style="{{ \App\Support\Theme::cssVariables() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ \App\Models\Setting::get('company_name') }} | Coming soon</title>
    <link rel="icon" href="{{ asset('images/zazaogb-icon.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @fonts
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center bg-paper px-5 font-body text-slate-600 antialiased">
    <div class="max-w-xl text-center">
        <img src="{{ asset('images/zazaogb-logo-full-light.svg') }}" alt="{{ \App\Models\Setting::get('company_name') }}" class="mx-auto w-full max-w-sm">
        <h1 class="mt-14 text-4xl font-semibold tracking-tight text-ink">{{ $config['heading'] }}</h1>
        <p class="mt-4 text-lg leading-relaxed">{{ $config['message'] }}</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            @foreach (['phone_ng', 'phone_us'] as $phoneKey)
                @if ($phone = \App\Models\Setting::get($phoneKey))
                    <a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}" class="btn-light">{{ $phone }}</a>
                @endif
            @endforeach
        </div>
    </div>
</body>
</html>
