<?php

namespace App\Enums;

enum BookingChannel: string
{
    case PublicWebsite = 'public_website';
    case PropertyMicrosite = 'property_microsite';
    case WhatsAppEnquiry = 'whatsapp_enquiry';
    case Phone = 'phone';
    case WalkIn = 'walk_in';
    case StaffDesk = 'staff_desk';
    case Corporate = 'corporate';
    case Ota = 'ota';

    public function label(): string
    {
        return match ($this) {
            self::PublicWebsite => 'Public Website',
            self::PropertyMicrosite => 'Property Microsite',
            self::WhatsAppEnquiry => 'WhatsApp Enquiry',
            self::Phone => 'Phone Desk',
            self::WalkIn => 'Walk-In',
            self::StaffDesk => 'Central Booking Desk',
            self::Corporate => 'Corporate / Group',
            self::Ota => 'OTA Channel',
        };
    }
}
