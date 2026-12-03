<?php

namespace App\Mail;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Sent to a new team member (or when an administrator resets their password):
 * their username, password, role and the login link.
 */
class TeamInvitation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $member,
        public string $plainPassword,
        public ?string $invitedBy = null,
        public bool $isReset = false,
    ) {}

    public function envelope(): Envelope
    {
        $company = Setting::get('company_name') ?: config('app.name');

        return new Envelope(
            subject: $this->isReset
                ? "Your new password for the {$company} admin"
                : "You have been added to the {$company} admin team",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.team-invitation');
    }
}
