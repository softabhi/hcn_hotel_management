<?php

namespace App\Mail;

use App\Models\ContactEnquiry;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ConciergeEnquiryAckMail extends Mailable
{
    use SerializesModels;

    public function __construct(
        public readonly ContactEnquiry $enquiry,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'HCN Concierge Received Your Enquiry · '.$this->enquiry->subject,
        );
    }

    public function content(): Content
    {
        $this->enquiry->loadMissing('property');

        return new Content(
            view: 'emails.concierge-ack',
            with: [
                'mailTitle' => 'Concierge Enquiry Received',
                'badgeText' => '24x7 Concierge',
                'eyebrow' => 'Kolkata Reservations Desk',
                'heading' => 'Your Enquiry Is With Our Team',
                'subheading' => 'We typically respond within 15 minutes for medical, corporate, and group stays.',
                'ctaLabel' => 'Browse Properties & Live Availability',
                'ctaUrl' => url('/properties'),
            ],
        );
    }
}
