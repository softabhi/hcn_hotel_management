<?php

namespace App\Enums;

enum PropertyType: string
{
    case Hotel = 'hotel';
    case GuestHouse = 'guest_house';
    case Hostel = 'hostel';
    case ServicedApartment = 'serviced_apartment';
    case Lodge = 'lodge';

    public function label(): string
    {
        return match ($this) {
            self::Hotel => 'Boutique Hotel',
            self::GuestHouse => 'Guest House',
            self::Hostel => 'Backpacker Hostel',
            self::ServicedApartment => 'Serviced Apartment',
            self::Lodge => 'Executive Lodge',
        };
    }
}
