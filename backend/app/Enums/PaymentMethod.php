<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case CreditCard    = 'credit_card';
    case DebitCard     = 'debit_card';
    case PayPal        = 'paypal';
    case BankTransfer  = 'bank_transfer';
    case Cash          = 'cash';
    case Online        = 'online';
    case Chapa         = 'chapa';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    // Methods that are immediately confirmed (no async flow)
    public function isInstant(): bool
    {
        return in_array($this, [self::Cash, self::Online]);
    }

    // Methods that require admin confirmation
    public function requiresAdminConfirmation(): bool
    {
        return in_array($this, [self::BankTransfer, self::Cash]);
    }
}
