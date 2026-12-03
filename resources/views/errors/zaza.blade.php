{{-- Simple branded error page. Works even when the database or build files are unavailable (no layout, inline styles). --}}
@php
    try {
        $errCompany = \App\Models\Setting::get('company_name') ?: config('app.name');
        $errEmail = \App\Models\Setting::get('email');
        $errPhone = \App\Models\Setting::get('phone_ng');
    } catch (\Throwable) {
        $errCompany = config('app.name');
        $errEmail = $errPhone = null;
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $title }} | {{ $errCompany }}</title>
    <link rel="icon" href="{{ asset('images/zazaogb-icon.png') }}" type="image/png">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem 1.25rem; background: #f7f6f2; color: #475569; font: 16px/1.6 Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; -webkit-font-smoothing: antialiased; }
        .card { position: relative; overflow: hidden; width: 100%; max-width: 34rem; background: #fff; border: 1px solid #e7e5df; }
        .band { height: 6px; background: #e2b230; }
        .inner { padding: 2.75rem 2.25rem 2.5rem; }
        .logo { height: 40px; width: auto; }
        .code { margin: 2.5rem 0 0; font-size: .75rem; font-weight: 600; letter-spacing: .2em; text-transform: uppercase; color: #a17a12; }
        h1 { margin: .75rem 0 0; font-size: 1.875rem; line-height: 1.15; letter-spacing: -.02em; font-weight: 600; color: #0e0f12; }
        p.text { margin: 1rem 0 0; font-size: 1.0625rem; }
        .actions { margin-top: 2rem; display: flex; flex-wrap: wrap; gap: .75rem; }
        .btn { display: inline-flex; align-items: center; gap: .5rem; padding: .8rem 1.35rem; font-weight: 600; font-size: .9375rem; text-decoration: none; border: 1px solid #0e0f12; color: #0e0f12; background: #fff; }
        .btn--primary { background: #e2b230; border-color: #e2b230; }
        .btn:hover { background: #0e0f12; border-color: #0e0f12; color: #fff; }
        .contact { margin-top: 2.25rem; padding-top: 1.5rem; border-top: 1px solid #e7e5df; font-size: .875rem; }
        .contact a { color: #0e0f12; font-weight: 600; }
        .big { position: absolute; right: -1rem; bottom: -3.5rem; font-size: 11rem; font-weight: 700; line-height: 1; letter-spacing: -.05em; color: rgba(14, 15, 18, .035); pointer-events: none; user-select: none; }
    </style>
</head>
<body>
    <main class="card">
        <div class="band"></div>
        <div class="inner">
            <a href="{{ url('/') }}"><img class="logo" src="{{ asset('images/zazaogb-logo-header-light.svg') }}" alt="{{ $errCompany }}"></a>
            <p class="code">Error {{ $code }}</p>
            <h1>{{ $title }}</h1>
            <p class="text">{{ $text }}</p>
            <div class="actions">
                @if ($code === 419)
                    <a href="javascript:history.back()" class="btn btn--primary">Go back and try again</a>
                @elseif ($code !== 503)
                    <a href="{{ url('/') }}" class="btn btn--primary">Back to the home page</a>
                @endif
                @if ($code === 503 || $code === 500)
                    <a href="javascript:location.reload()" class="btn">Try again</a>
                @endif
            </div>
            @if ($errEmail || $errPhone)
                <p class="contact">Need help now?
                    @if ($errPhone) Call <a href="tel:{{ preg_replace('/[^\d+]/', '', $errPhone) }}">{{ $errPhone }}</a>@endif
                    @if ($errPhone && $errEmail) or email @elseif ($errEmail) Email @endif
                    @if ($errEmail)<a href="mailto:{{ $errEmail }}">{{ $errEmail }}</a>@endif
                </p>
            @endif
        </div>
        <div class="big" aria-hidden="true">{{ $code }}</div>
    </main>
</body>
</html>
