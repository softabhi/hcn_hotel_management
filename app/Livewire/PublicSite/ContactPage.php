<?php

namespace App\Livewire\PublicSite;

use App\Mail\ConciergeEnquiryAckMail;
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

        $orgId = Organization::query()->value('id');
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
