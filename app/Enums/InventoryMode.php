<?php

namespace App\Enums;

enum InventoryMode: string
{
    case Room = 'room';
    case Bed = 'bed';
    case Hybrid = 'hybrid';

    public function label(): string
    {
        return match ($this) {
            self::Room => 'Whole Rooms Only',
            self::Bed => 'Hostel Beds / Dormitory',
            self::Hybrid => 'Rooms & Dormitory Beds',
        };
    }
}
