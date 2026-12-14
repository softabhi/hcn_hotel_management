<?php

namespace Modules\BulkEmailMarketing\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BulkMarketingCampaignMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $renderedSubject,
        public readonly string $renderedHeadline,
        public readonly string $renderedBodyHtml,
        public readonly ?string $offerBadge = null,
        public readonly ?string $couponCode = null,
        public readonly ?string $ctaLabel = null,
        public readonly ?string $ctaUrl = null,
        public readonly ?string $recipientName = null
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->renderedSubject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'bulk-email::emails.campaign',
            with: [
                'mailTitle' => $this->renderedSubject,
                'eyebrow' => 'Privileged Sanctuary Invitation',
                'heading' => $this->renderedHeadline,
                'badgeText' => $this->offerBadge,
                'couponCode' => $this->couponCode,
                'ctaLabel' => $this->ctaLabel,
                'ctaUrl' => $this->ctaUrl,
                'renderedBodyHtml' => $this->renderedBodyHtml,
                'recipientName' => $this->recipientName,
            ],
        );
    }
}
