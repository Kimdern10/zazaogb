<x-mail-frame :heading="$isReset ? 'Your new password' : 'Welcome to the team'" :preheader="$isReset ? 'Your admin password has been reset.' : 'Your login details for the admin dashboard.'">
    <p style="margin:0 0 24px;font-size:16px;line-height:26px;color:#4b5058;">
        @if ($isReset)
            Hi {{ \Illuminate\Support\Str::before($member->name, ' ') }}, {{ $invitedBy ?: 'an administrator' }} set a new password for your {{ \App\Models\Setting::get('company_name') }} admin account.
        @else
            Hi {{ \Illuminate\Support\Str::before($member->name, ' ') }}, {{ $invitedBy ?: 'an administrator' }} has added you to the {{ \App\Models\Setting::get('company_name') }} admin dashboard. Here are your login details.
        @endif
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f7f6f2;border-radius:12px;font-size:14px;line-height:22px;text-align:left;">
        <tr><td style="padding:16px 18px 6px;color:#8a8f98;width:100px;">Username</td><td style="padding:16px 18px 6px;color:#0e0f12;font-weight:bold;">{{ $member->email }}</td></tr>
        <tr><td style="padding:6px 18px;color:#8a8f98;">Password</td><td style="padding:6px 18px;"><span style="display:inline-block;padding:4px 10px;background:#ffffff;border:1px solid #e7e5df;border-radius:6px;font-family:Consolas,Menlo,monospace;font-size:15px;font-weight:bold;color:#0e0f12;">{{ $plainPassword }}</span></td></tr>
        <tr><td style="padding:6px 18px 16px;color:#8a8f98;vertical-align:top;">Role</td><td style="padding:6px 18px 16px;color:#0e0f12;"><strong>{{ $member->roleLabel() }}</strong><br><span style="font-size:13px;color:#8a8f98;">{{ \App\Models\User::ROLES[$member->roleKey()]['description'] }}</span></td></tr>
    </table>

    <div style="margin-top:28px;"><a href="{{ route('login') }}" style="display:inline-block;padding:15px 32px;font-size:15px;font-weight:bold;color:#ffffff;background:#0e0f12;text-decoration:none;border-radius:999px;">Sign in to the dashboard</a></div>

    <p style="margin:26px 0 0;font-size:13px;line-height:21px;color:#8a8f98;">For your security, change this password after you sign in (My account &rarr; Security). Never share your login with anyone.</p>
</x-mail-frame>
