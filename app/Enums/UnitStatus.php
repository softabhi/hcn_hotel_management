<?php

namespace App\Enums;

enum UnitStatus: string
{
    case Available = 'available';
    case Reserved = 'reserved';
    case Occupied = 'occupied';
    case Maintenance = 'maintenance';
    case OutOfOrder = 'out_of_order';
    case Blocked = 'blocked';

    public function label(): string
    {
        return match ($this) {
            self::Available => 'Available',
            self::Reserved => 'Reserved',
            self::Occupied => 'Occupied',
            self::Maintenance => 'Maintenance',
            self::OutOfOrder => 'Out of Order',
            self::Blocked => 'Blocked',
        };
    }

    public function isSellable(): bool
    {
        return in_array($this, [self::Available, self::Reserved, self::Occupied], true);
    }
}
