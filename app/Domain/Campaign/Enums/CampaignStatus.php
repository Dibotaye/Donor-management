<?php

namespace App\Domain\Campaign\Enums;

enum CampaignStatus: string
{
    case Draft     = 'draft';
    case Active    = 'active';
    case Paused    = 'paused';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match($this) {
            self::Draft     => 'Draft',
            self::Active    => 'Active',
            self::Paused    => 'Paused',
            self::Completed => 'Completed',
            self::Cancelled => 'Cancelled',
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