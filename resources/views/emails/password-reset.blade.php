<x-mail-frame heading="Reset your password" preheader="Use this link within {{ $minutes }} minutes to choose a new password.">
    <p style="margin:0 0 26px;font-size:16px;line-height:26px;color:#4b5058;">
        Hi {{ \Illuminate\Support\Str::before($name, ' ') }}, we received a request to reset the password for your {{ \App\Models\Setting::get('company_name') }} admin account. Click the button below to choose a new one.
    </p>

    <a href="{{ $url }}" style="display:inline-block;padding:15px 32px;font-size:15px;font-weight:bold;color:#ffffff;background:#0e0f12;text-decoration:none;border-radius:999px;">Choose a new password</a>

    <p style="margin:26px 0 0;font-size:13px;line-height:21px;color:#8a8f98;">
        This link expires in <strong style="color:#3d4148;">{{ $minutes }} minutes</strong>.<br>
        Didn't ask for this? Ignore this email and your password stays the same.
    </p>

    <p style="margin:26px 0 0;padding-top:18px;border-top:1px solid #efede7;font-size:12px;line-height:19px;color:#9aa0a6;word-break:break-all;">
        Button not working? Copy this link into your browser:<br>
        <a href="{{ $url }}" style="color:#9a7210;">{{ $url }}</a>
    </p>
</x-mail-frame>
