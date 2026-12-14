<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VerifyGuestAccountMail extends Mailable
{
    use SerializesModels;

    public function __construct(
        public readonly User $user,
        public readonly string $otpCode,
        public readonly string $verificationUrl,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Verify Your HCN Hospitality Account · Code '.$this->otpCode,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.verify-account',
            with: [
                'mailTitle' => 'Verify Your HCN Hospitality Account',
                'badgeText' => 'Account Security',
                'eyebrow' => 'Mandatory Email Confirmation',
                'heading' => 'Confirm Your Sanctuary Account',
                'subheading' => 'One quick step to unlock your reservations, GST invoices & seamless check-in.',
                'ctaLabel' => 'Verify Email Address Now',
                'ctaUrl' => $this->verificationUrl,
            ],
        );
    }
}
