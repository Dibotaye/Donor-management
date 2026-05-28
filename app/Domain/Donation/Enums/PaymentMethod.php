<?php

namespace App\Domain\Donation\Enums;

enum PaymentMethod: string
{
    case Cash         = 'cash';
    case BankTransfer = 'bank_transfer';
    case CreditCard   = 'credit_card';
    case MobileMoney  = 'mobile_money';
    case Cheque       = 'cheque';
    case Online       = 'online';
    case Other        = 'other';

    public function label(): string
    {
        return match($this) {
            self::Cash         => 'Cash',
            self::BankTransfer => 'Bank Transfer',
            self::CreditCard   => 'Credit Card',
            self::MobileMoney  => 'Mobile Money',
            self::Cheque       => 'Cheque',
            self::Online       => 'Online',
            self::Other        => 'Other',
        };
    }

    public static function options(): array
    {
        return array_column(
            array_map(fn($e) => ['value' => $e->value, 'label' => $e->label()], self::cases()),
            'label', 'value'
        );
    }
}