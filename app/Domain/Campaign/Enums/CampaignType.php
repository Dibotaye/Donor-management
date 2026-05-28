<?php

namespace App\Domain\Campaign\Enums;

enum CampaignType: string
{
    case Fundraising = 'fundraising';
    case Awareness   = 'awareness';
    case Event       = 'event';
    case Emergency   = 'emergency';

    public function label(): string
    {
        return match($this) {
            self::Fundraising => 'Fundraising',
            self::Awareness   => 'Awareness',
            self::Event       => 'Event',
            self::Emergency   => 'Emergency',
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