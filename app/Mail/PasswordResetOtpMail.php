<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PasswordResetOtpMail extends Mailable
{
    use SerializesModels;

    public function __construct(
        public readonly User $user,
        public readonly string $otpCode,
        public readonly string $resetUrl,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'HCN Hospitality Password Reset Code · '.$this->otpCode,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.password-reset',
            with: [
                'mailTitle' => 'Password Reset Security Code',
                'badgeText' => 'Security Alert',
                'eyebrow' => 'Password Recovery',
                'heading' => 'Reset Your Account Password',
                'subheading' => 'Use the 6-digit security code below to regain access to your HCN Hospitality account.',
                'ctaLabel' => 'Open Password Reset Screen',
                'ctaUrl' => $this->resetUrl,
            ],
        );
    }
}
