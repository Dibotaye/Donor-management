<?php

namespace App\Domain\Donor\Enums;

enum DonorStatus: string
{
    case New      = 'new';
    case Active   = 'active';
    case Inactive = 'inactive';
    case Lapsed   = 'lapsed';

    public function label(): string
    {
        return match($this) {
            self::New      => 'New',
            self::Active   => 'Active',
            self::Inactive => 'Inactive',
            self::Lapsed   => 'Lapsed',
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