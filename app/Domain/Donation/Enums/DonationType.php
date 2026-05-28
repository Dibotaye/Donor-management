<?php

namespace App\Domain\Donation\Enums;

enum DonationType: string
{
    case OneTime       = 'one_time';
    case Recurring     = 'recurring';
    case InKind        = 'in_kind';
    case PledgePayment = 'pledge_payment';

    public function label(): string
    {
        return match($this) {
            self::OneTime       => 'One-Time',
            self::Recurring     => 'Recurring',
            self::InKind        => 'In-Kind',
            self::PledgePayment => 'Pledge Payment',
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