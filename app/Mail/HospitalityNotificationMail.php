<?php

namespace App\Mail;

use App\Models\Booking;
use App\Models\Property;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class HospitalityNotificationMail extends Mailable
{
    use SerializesModels;

    public function __construct(
        public readonly string $mailSubject,
        public readonly string $messageBody,
        public readonly string $eventKey = 'booking.update',
        public readonly ?Booking $booking = null,
        public readonly ?Property $property = null,
        public readonly ?string $senderEmail = null,
        public readonly ?string $senderName = null,
        public readonly ?string $replyToEmail = null,
    ) {}

    public function envelope(): Envelope
    {
        $configuredFrom = config('mail.from.address');
        $fromAddress = $configuredFrom ?: $this->senderEmail;
        $from = $fromAddress
            ? new Address($fromAddress, $this->senderName ?: ($this->property?->name ?? config('mail.from.name')))
            : null;

        $replyTo = $this->replyToEmail && filter_var($this->replyToEmail, FILTER_VALIDATE_EMAIL)
            ? [new Address($this->replyToEmail, $this->property?->name ?? config('mail.from.name'))]
            : [];

        return new Envelope(
            from: $from,
            replyTo: $replyTo,
            subject: $this->mailSubject,
        );
    }

    public function content(): Content
    {
        $this->booking?->loadMissing('property', 'guest', 'items.roomType', 'items.room', 'items.bed');

        $eyebrow = match (true) {
            str_contains($this->eventKey, 'confirmed') => 'Reservation Confirmed',
            str_contains($this->eventKey, 'enquiry') => 'Concierge Enquiry Logged',
            str_contains($this->eventKey, 'payment') => 'Folio Payment Received',
            str_contains($this->eventKey, 'checked_in') => 'Welcome Check-In',
            str_contains($this->eventKey, 'checked_out') => 'Check-Out & Folio Summary',
            str_contains($this->eventKey, 'cancelled') => 'Reservation Cancellation Update',
            default => 'HCN Hospitality Concierge',
        };

        $ctaUrl = $this->booking?->public_token
            ? url('/booking-confirmation/'.$this->booking->public_token)
            : url('/account');

        $secondaryUrl = $this->booking?->property
            ? $this->booking->property->whatsappClickToChatUrl("Hello {$this->booking->property->name}, regarding booking {$this->booking->booking_number}.")
            : null;

        return new Content(
            view: 'emails.booking-lifecycle',
            with: [
                'mailTitle' => $this->mailSubject,
                'badgeText' => $this->booking?->status?->label() ?? 'Guest Alert',
                'eyebrow' => $eyebrow,
                'heading' => $this->mailSubject,
                'subheading' => $this->property?->name ?? 'HCN Hospitality Kolkata Collection',
                'greeting' => $this->booking?->guest?->full_name
                    ? 'Namaskar '.$this->booking->guest->full_name.','
                    : 'Namaskar,',
                'ctaLabel' => $this->booking ? 'View Live Reservation & Pay / Invoice' : 'Open Guest Portal',
                'ctaUrl' => $ctaUrl,
                'secondaryLabel' => $secondaryUrl ? 'Chat with Property Desk on WhatsApp' : null,
                'secondaryUrl' => $secondaryUrl,
            ],
        );
    }
}
