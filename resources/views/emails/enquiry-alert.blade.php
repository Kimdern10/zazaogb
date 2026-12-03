<x-mail-frame title="New enquiry" :heading="($isTest ? 'Test alert: ' : 'New enquiry from ').\Illuminate\Support\Str::before($enquiry->name, ' ')" :preheader="($enquiry->product ? $enquiry->product.' · ' : '').$enquiry->name.', '.$enquiry->company">
    <p style="margin:0 0 22px;font-size:16px;line-height:26px;color:#4b5058;"><strong style="color:#0e0f12;">{{ $enquiry->name }}</strong> from {{ $enquiry->company }}{{ $enquiry->country ? ' ('.$enquiry->country.')' : '' }} sent an enquiry on your website.</p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f7f6f2;border-radius:12px;font-size:14px;line-height:22px;text-align:left;">
        @foreach ([
            'Product' => $enquiry->product ?: 'Not specified',
            'Email' => $enquiry->email,
            'Phone' => $enquiry->phone,
            'Received' => ($enquiry->created_at ?? now())->format('j M Y, g:i a'),
        ] as $label => $value)
            @if (filled($value))
                <tr><td style="padding:{{ $loop->first ? '16px' : '6px' }} 18px 6px;color:#8a8f98;width:90px;">{{ $label }}</td><td style="padding:{{ $loop->first ? '16px' : '6px' }} 18px 6px;color:#0e0f12;font-weight:bold;">{{ $value }}</td></tr>
            @endif
        @endforeach
        <tr><td colspan="2" style="padding:12px 18px 16px;color:#3d4148;border-top:1px solid #ebe9e3;">{!! nl2br(e($enquiry->message)) !!}</td></tr>
    </table>

    <div style="margin-top:28px;">
        <a href="{{ route('admin.enquiries.show', $enquiry->id ?: 0) }}" style="display:inline-block;padding:15px 32px;font-size:15px;font-weight:bold;color:#ffffff;background:#0e0f12;text-decoration:none;border-radius:999px;">Open in dashboard</a>
        <a href="mailto:{{ $enquiry->email }}" style="display:inline-block;margin-left:8px;padding:14px 26px;font-size:15px;font-weight:bold;color:#0e0f12;border:1px solid #d6d4cd;text-decoration:none;border-radius:999px;">Reply</a>
    </div>

    <p style="margin:22px 0 0;font-size:13px;line-height:20px;color:#8a8f98;">Tip: pressing Reply in your email app answers {{ \Illuminate\Support\Str::before($enquiry->name, ' ') }} directly.</p>
</x-mail-frame>
