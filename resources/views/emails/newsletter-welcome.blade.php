<x-mail-frame title="Welcome" heading="You're subscribed" preheader="Thanks for signing up to our market updates.">
    <p style="margin:0 0 14px;font-size:16px;line-height:26px;color:#4b5058;">Thank you for signing up to market updates from <strong style="color:#0e0f12;">{{ \App\Models\Setting::get('company_name') }}</strong>.</p>
    <p style="margin:0 0 14px;font-size:16px;line-height:26px;color:#4b5058;">{{ $config['text'] ?: 'We will send occasional news on metals, minerals and supply opportunities. No spam.' }}</p>

    <table role="presentation" cellpadding="0" cellspacing="0" style="margin:22px auto 6px;">
        <tr><td style="border-radius:999px;background:#0e0f12;">
            <a href="{{ route('metals.index') }}" style="display:inline-block;padding:13px 26px;font-size:15px;font-weight:bold;color:#ffffff;text-decoration:none;border-radius:999px;">See our metals &amp; minerals</a>
        </td></tr>
    </table>

    <p style="margin:26px 0 0;font-size:15px;line-height:24px;color:#4b5058;">Kind regards,<br><strong style="color:#0e0f12;">{{ \App\Models\Setting::get('company_name') }}</strong></p>
    <p style="margin:24px 0 0;font-size:12px;line-height:19px;color:#8a8f98;">You received this because {{ $subscriber->email }} was entered on our website. Not you, or changed your mind? <a href="{{ $subscriber->unsubscribeUrl() }}" style="color:#8a8f98;text-decoration:underline;">Unsubscribe</a>.</p>
</x-mail-frame>
