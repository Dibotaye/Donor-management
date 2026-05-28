<?php

namespace App\Domain\Donor\Enums;

enum DonorCategory: string
{
    case Regular   = 'regular';
    case Recurring = 'recurring';
    case Vip       = 'vip';
    case Major     = 'major';

    public function label(): string
    {
        return match($this) {
            self::Regular   => 'Regular',
            self::Recurring => 'Recurring',
            self::Vip       => 'VIP',
            self::Major     => 'Major Donor',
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