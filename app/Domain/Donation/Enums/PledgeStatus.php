<?php

namespace App\Domain\Donation\Enums;

enum PledgeStatus: string
{
    case Pending       = 'pending';
    case Active        = 'active';
    case PartiallyPaid = 'partially_paid';
    case Fulfilled     = 'fulfilled';
    case Cancelled     = 'cancelled';
    case Overdue       = 'overdue';

    public function label(): string
    {
        return match($this) {
            self::Pending       => 'Pending',
            self::Active        => 'Active',
            self::PartiallyPaid => 'Partially Paid',
            self::Fulfilled     => 'Fulfilled',
            self::Cancelled     => 'Cancelled',
            self::Overdue       => 'Overdue',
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