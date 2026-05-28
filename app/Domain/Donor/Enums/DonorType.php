<?php

namespace App\Domain\Donor\Enums;

enum DonorType: string
{
    case Individual = 'individual';
    case Corporate  = 'corporate';
    case Foundation = 'foundation';

    public function label(): string
    {
        return match($this) {
            self::Individual => 'Individual',
            self::Corporate  => 'Corporate',
            self::Foundation => 'Foundation',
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