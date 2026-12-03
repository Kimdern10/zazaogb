<?php

namespace App\Mail;

use App\Models\Enquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Email to the admin when a new enquiry arrives. "Reply" goes straight to the visitor.
 */
class NewEnquiryAlert extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Enquiry $enquiry, public bool $isTest = false) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: ($this->isTest ? '[Test] ' : '').'New enquiry: '.($this->enquiry->product ?: 'General').' from '.$this->enquiry->company,
            replyTo: [new Address($this->enquiry->email, $this->enquiry->name)],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.enquiry-alert');
    }
}
