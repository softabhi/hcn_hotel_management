<?php

namespace App\Enums;

enum BookingStatus: string
{
    case Enquiry = 'enquiry';
    case Quote = 'quote';
    case Hold = 'hold';
    case PendingConfirmation = 'pending_confirmation';
    case Confirmed = 'confirmed';
    case CheckedIn = 'checked_in';
    case CheckedOut = 'checked_out';
    case Cancelled = 'cancelled';
    case Expired = 'expired';
    case NoShow = 'no_show';
    case Rejected = 'rejected';
    case Refunded = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::Enquiry => 'Enquiry Only',
            self::Quote => 'Price Quote',
            self::Hold => 'Temporary Hold',
            self::PendingConfirmation => 'Pending Confirmation',
            self::Confirmed => 'Confirmed',
            self::CheckedIn => 'Checked In',
            self::CheckedOut => 'Checked Out',
            self::Cancelled => 'Cancelled',
            self::Expired => 'Expired',
            self::NoShow => 'No Show',
            self::Rejected => 'Rejected',
            self::Refunded => 'Refunded',
        };
    }

    public function badgeTone(): string
    {
        return match ($this) {
            self::Confirmed, self::CheckedIn => 'emerald',
            self::Hold, self::PendingConfirmation, self::Quote => 'amber',
            self::Enquiry => 'sky',
            self::CheckedOut => 'stone',
            self::Cancelled, self::Expired, self::NoShow, self::Rejected, self::Refunded => 'rose',
        };
    }

    public function locksInventory(): bool
    {
        return in_array($this, [
            self::Hold,
            self::PendingConfirmation,
            self::Confirmed,
            self::CheckedIn,
        ], true);
    }

    public function countsAsActiveRevenue(): bool
    {
        return in_array($this, [
            self::Confirmed,
            self::CheckedIn,
            self::CheckedOut,
        ], true);
    }
}
