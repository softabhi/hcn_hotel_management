<?php

namespace App\Livewire\PublicSite;

use App\Mail\ConciergeEnquiryAckMail;
use App\Mail\HospitalityNotificationMail;
use App\Models\ContactEnquiry;
use App\Models\Organization;
use App\Models\Property;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.public')]
#[Title('Concierge & Contact | HCN Hospitality Kolkata')]
class ContactPage extends Component
{
    public ?int $propertyId = null;

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $subject = 'Corporate / Group Stay Enquiry';

    public string $message = '';

    public bool $submitted = false;

    public function submitEnquiry(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'min:7', 'max:32'],
            'email' => ['nullable', 'email'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        $org = Organization::query()->first();
        $orgId = $org?->id;
        $property = $this->propertyId ? Property::query()->find($this->propertyId) : null;
        $enquiry = ContactEnquiry::query()->create([
            'organization_id' => $orgId,
            'property_id' => $this->propertyId,
            'name' => $this->name,
            'email' => $this->email ?: null,
            'phone' => $this->phone,
            'subject' => $this->subject,
            'message' => $this->message,
            'status' => 'new',
        ]);

        try {
            if ($enquiry->email) {
                Mail::to($enquiry->email)->send(new ConciergeEnquiryAckMail($enquiry));
            }

            $adminEmail = trim((string) ($org?->primary_email ?: config('mail.from.address') ?: 'contact@bookinghai.com'));
            if ($adminEmail !== '' && filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
                $body = "New Contact / Concierge Enquiry received:\n\n"
                    ."Name: {$enquiry->name}\n"
                    ."Phone: {$enquiry->phone}\n"
                    ."Email: ".($enquiry->email ?: 'N/A')."\n"
                    ."Property: ".($property?->name ?? 'General / All Properties')."\n"
                    ."Subject: {$enquiry->subject}\n\n"
                    ."Message:\n{$enquiry->message}";

                Mail::to($adminEmail)->send(new HospitalityNotificationMail(
                    mailSubject: "[BookingHai Enquiry] {$enquiry->subject} — {$enquiry->name}",
                    messageBody: $body,
                    eventKey: 'booking.enquiry_created',
                    booking: null,
                    property: $property,
                    senderEmail: config('mail.from.address') ?: $adminEmail,
                    senderName: config('mail.from.name') ?: 'BookingHai Concierge',
                    replyToEmail: $enquiry->email ?: null,
                ));
            }
        } catch (\Throwable) {
            // Fault-isolated email delivery
        }

        $this->reset(['name', 'email', 'phone', 'message']);
        $this->submitted = true;
        $this->dispatch('hcn-toast', type: 'success', title: 'Enquiry Received', message: 'Thank you! Our concierge desk has received your enquiry.');
    }

    public function render()
    {
        return view('livewire.public-site.contact-page', [
            'properties' => Property::query()->active()->orderBy('name')->get(),
            'organization' => Organization::query()->first(),
        ]);
    }
}
