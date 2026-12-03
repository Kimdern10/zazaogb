<?php

namespace App\Mail;

use App\Models\Setting;
use App\Models\Subscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;

/**
 * Welcome email sent to a new newsletter subscriber.
 */
class NewsletterWelcome extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array<string, string>  $config  Settings of the "Newsletter Signup" plugin
     */
    public function __construct(public Subscriber $subscriber, public array $config) {}

    public function envelope(): Envelope
    {
        $replyTo = Setting::get('email');

        return new Envelope(
            subject: 'Welcome to '.Setting::get('company_name').' market updates',
            replyTo: $replyTo ? [new Address($replyTo, (string) Setting::get('company_name'))] : [],
        );
    }

    public function headers(): Headers
    {
        return new Headers(text: ['List-Unsubscribe' => '<'.$this->subscriber->unsubscribeUrl().'>']);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.newsletter-welcome');
    }
}
