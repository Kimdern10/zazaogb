<?php

namespace App\Mail;

use App\Models\Enquiry;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Thank-you email sent to the visitor right after they submit an enquiry.
 */
class EnquiryReceived extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array<string, string>  $config  Settings of the "Enquiry Emails" plugin
     */
    public function __construct(public Enquiry $enquiry, public array $config) {}

    public function envelope(): Envelope
    {
        $replyTo = Setting::get('email') ?: ($this->config['notify_email'] ?? null);

        return new Envelope(
            subject: $this->config['reply_subject'] ?: 'We received your enquiry',
            replyTo: $replyTo ? [new Address($replyTo, (string) Setting::get('company_name'))] : [],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.enquiry-received');
    }
}
