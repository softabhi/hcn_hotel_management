<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Cash = 'cash';
    case Upi = 'upi';
    case BankTransfer = 'bank_transfer';
    case CardTerminal = 'card_terminal';
    case PaymentGateway = 'payment_gateway';
    case CorporateCredit = 'corporate_credit';

    public function label(): string
    {
        return match ($this) {
            self::Cash => 'Cash',
            self::Upi => 'UPI',
            self::BankTransfer => 'Bank Transfer / NEFT',
            self::CardTerminal => 'Card Terminal (POS)',
            self::PaymentGateway => 'Online Payment Gateway',
            self::CorporateCredit => 'Corporate Credit',
        };
    }
}
