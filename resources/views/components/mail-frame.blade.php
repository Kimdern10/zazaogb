{{-- Shared email layout ("gold banner"): gold header with the logo and the email's heading,
     white body with centred text, black pill button, simple footer.
     Inline styles only, so it looks the same in Gmail, Outlook and phone mail apps.
     Props: title (browser tab), heading (big line in the gold banner), preheader (inbox preview line). --}}
@props(['title' => null, 'heading' => null, 'preheader' => null])
@php
    $mailCompany = \App\Models\Setting::get('company_name') ?: config('app.name');
    $mailSite = preg_replace('#^https?://#', '', rtrim(url('/'), '/'));
    $logoPath = public_path('images/zazaogb-logo-email-color.png');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>{{ $title ?? $heading ?? $mailCompany }}</title>
</head>
<body style="margin:0;padding:0;background:#efede7;-webkit-text-size-adjust:100%;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;color:#1c1e22;">
@if ($preheader)
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent;">{{ $preheader }}&#8203;&nbsp;&#8203;&nbsp;&#8203;&nbsp;&#8203;&nbsp;&#8203;&nbsp;</div>
@endif
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#efede7;">
    <tr><td align="center" style="padding:36px 14px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:580px;background:#ffffff;border-radius:16px;overflow:hidden;">

            {{-- Logo on white (the full-colour logo needs a light background) --}}
            <tr><td align="center" style="background:#ffffff;padding:30px 32px 24px;border-radius:16px 16px 0 0;">
                <a href="{{ url('/') }}" style="text-decoration:none;">
                    <img src="{{ isset($message) && is_file($logoPath) ? $message->embed($logoPath) : asset('images/zazaogb-logo-email-color.png') }}" alt="{{ $mailCompany }}" width="240" style="display:block;width:240px;max-width:100%;height:auto;border:0;">
                </a>
            </td></tr>

            {{-- Gold banner with the email's heading --}}
            @if ($heading)
                <tr><td align="center" style="background:#e2b230;padding:26px 32px 28px;">
                    <h1 style="margin:0;font-size:28px;line-height:34px;font-weight:bold;letter-spacing:-0.4px;color:#0e0f12;">{{ $heading }}</h1>
                </td></tr>
            @else
                <tr><td style="background:#e2b230;height:6px;font-size:0;line-height:0;">&nbsp;</td></tr>
            @endif

            {{-- Body --}}
            <tr><td align="center" style="padding:36px 40px 34px;text-align:center;">
                {{ $slot }}
            </td></tr>

            {{-- Footer --}}
            <tr><td align="center" style="padding:22px 32px 26px;border-top:1px solid #efede7;text-align:center;font-size:12px;line-height:20px;color:#8a8f98;">
                <strong style="color:#3d4148;">{{ $mailCompany }}</strong>@if ($mailTagline = \App\Models\Setting::get('tagline')) &nbsp;·&nbsp; {{ $mailTagline }}@endif<br>
                @if ($phoneNg = \App\Models\Setting::get('phone_ng'))Nigeria {{ $phoneNg }}@endif
                @if ($phoneUs = \App\Models\Setting::get('phone_us')) &nbsp;·&nbsp; USA {{ $phoneUs }}@endif
                @if ($siteEmail = \App\Models\Setting::get('email'))<br><a href="mailto:{{ $siteEmail }}" style="color:#8a8f98;">{{ $siteEmail }}</a>@endif
                <br><a href="{{ url('/') }}" style="color:#9a7210;font-weight:bold;text-decoration:none;">{{ $mailSite }}</a>
            </td></tr>
        </table>
    </td></tr>
</table>
</body>
</html>
