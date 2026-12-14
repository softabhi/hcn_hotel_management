<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeConfirmedAccountMail extends Mailable
{
    use SerializesModels;

    public function __construct(
        public readonly User $user,
        public readonly string $portalUrl,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Welcome to HCN Hospitality — Account Confirmed & Direct Privilege Inside',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.welcome-confirmed',
            with: [
                'mailTitle' => 'Welcome to HCN Hospitality',
                'badgeText' => 'Verified Member',
                'eyebrow' => 'Account Confirmed',
                'heading' => 'Namaskar & Welcome Home to Kolkata',
                'subheading' => 'Your HCN account is active across our Kolkata Properties web portal and mobile app.',
                'ctaLabel' => 'Open My Stays & Bills Portal',
                'ctaUrl' => $this->portalUrl,
            ],
        );
    }
}