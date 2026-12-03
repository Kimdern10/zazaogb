@php
    $intro = $config['reply_message'] ?: 'Thank you for contacting us. Our team will review your requirements and reply with next steps.';
@endphp
<x-mail-frame :title="$config['reply_subject'] ?? 'We received your enquiry'" :heading="'Thank you, '.\Illuminate\Support\Str::before($enquiry->name, ' ')" preheader="We have received your enquiry and will reply with next steps.">
    <p style="margin:0 0 14px;font-size:16px;line-height:26px;color:#4b5058;">We have received your enquiry{{ $enquiry->product ? ' about '.$enquiry->product : '' }}.</p>
    @foreach (array_filter(array_map('trim', preg_split('/\R\s*\R/', $intro))) as $paragraph)
        <p style="margin:0 0 14px;font-size:16px;line-height:26px;color:#4b5058;">{!! nl2br(e($paragraph)) !!}</p>
    @endforeach

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:14px;background:#f7f6f2;border-radius:12px;font-size:14px;line-height:22px;text-align:left;">
        <tr><td colspan="2" style="padding:16px 18px 4px;font-size:11px;font-weight:bold;letter-spacing:1.2px;text-transform:uppercase;color:#9a7210;">Your enquiry</td></tr>
        @foreach (['Company' => $enquiry->company, 'Product' => $enquiry->product, 'Country' => $enquiry->country] as $label => $value)
            @if (filled($value))
                <tr><td style="padding:6px 18px;color:#8a8f98;width:90px;">{{ $label }}</td><td style="padding:6px 18px;color:#0e0f12;font-weight:bold;">{{ $value }}</td></tr>
            @endif
        @endforeach
        <tr><td colspan="2" style="padding:12px 18px 16px;color:#3d4148;border-top:1px solid #ebe9e3;">{!! nl2br(e($enquiry->message)) !!}</td></tr>
    </table>

    <p style="margin:26px 0 0;font-size:15px;line-height:24px;color:#4b5058;">Need to add something? Just reply to this email.</p>
    <p style="margin:14px 0 0;font-size:15px;line-height:24px;color:#4b5058;">Kind regards,<br><strong style="color:#0e0f12;">{{ \App\Models\Setting::get('company_name') }}</strong></p>
</x-mail-frame>
