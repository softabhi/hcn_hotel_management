<?php

namespace App\Mail;

use App\Models\Booking;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentReceiptAndInvoiceMail extends Mailable
{
    use SerializesModels;

    public function __construct(
        public readonly Booking $booking,
        public readonly Invoice $invoice,
        public readonly ?Payment $payment = null,
    ) {}

    public function envelope(): Envelope
    {
        $prefix = $this->payment
            ? 'Payment Receipt & GST Tax Invoice '.$this->invoice->invoice_number
            : 'GST Tax Invoice '.$this->invoice->invoice_number;

        return new Envelope(
            subject: $prefix.' · Booking '.$this->booking->booking_number,
        );
    }

    public function content(): Content
    {
        $this->booking->loadMissing('property', 'guest');
        $this->invoice->loadMissing('lines');
        $this->payment?->loadMissing('receipt');

        $invoiceUrl = url('/documents/invoices/'.$this->invoice->public_token);
        $bookingUrl = url('/booking-confirmation/'.$this->booking->public_token);

        return new Content(
            view: 'emails.payment-invoice',
            with: [
                'mailTitle' => 'GST Tax Invoice '.$this->invoice->invoice_number,
                'badgeText' => $this->booking->balance_due <= 0.01 ? 'Paid in Full' : 'Payment & Invoice',
                'eyebrow' => 'SAC 996311 · GST Tax Document',
                'heading' => $this->payment
                    ? 'Payment Confirmed & Tax Invoice Issued'
                    : 'Your Official GST Tax Invoice',
                'subheading' => ($this->booking->property?->name ?? 'HCN Hospitality').' · Booking '.$this->booking->booking_number,
                'ctaLabel' => 'View & Print GST Tax Invoice',
                'ctaUrl' => $invoiceUrl,
                'secondaryLabel' => 'Manage Reservation & Pay Remaining Balance',
                'secondaryUrl' => $bookingUrl,
            ],
        );
    }
}
