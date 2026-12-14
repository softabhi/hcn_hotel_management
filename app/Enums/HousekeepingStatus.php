<?php

namespace App\Enums;

enum HousekeepingStatus: string
{
    case Clean = 'clean';
    case Inspected = 'inspected';
    case Dirty = 'dirty';
    case Cleaning = 'cleaning';

    public function label(): string
    {
        return match ($this) {
            self::Clean => 'Clean',
            self::Inspected => 'Inspected',
            self::Dirty => 'Dirty',
            self::Cleaning => 'Cleaning in Progress',
        };
    }

    public function isReadyForCheckIn(): bool
    {
        return in_array($this, [self::Clean, self::Inspected], true);
    }
}
