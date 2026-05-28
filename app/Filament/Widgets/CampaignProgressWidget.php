<?php

namespace App\Filament\Widgets;

use App\Application\Campaign\Services\CampaignService;
use Filament\Widgets\ChartWidget;

class CampaignProgressWidget extends ChartWidget
{
    protected ?string $heading = 'Campaign Progress';
    protected static ?int    $sort    = 3;

    protected function getData(): array
    {
        $campaigns = app(CampaignService::class)->getActiveCampaigns()->take(6);

        return [
            'datasets' => [
                [
                    'label'           => 'Raised ($)',
                    'data'            => $campaigns->pluck('raised_amount')->toArray(),
                    'backgroundColor' => ['#3B82F6','#10B981','#F59E0B','#EF4444','#8B5CF6','#06B6D4'],
                ],
                [
                    'label'           => 'Goal ($)',
                    'data'            => $campaigns->pluck('goal_amount')->toArray(),
                    'backgroundColor' => ['rgba(59,130,246,0.2)','rgba(16,185,129,0.2)','rgba(245,158,11,0.2)','rgba(239,68,68,0.2)','rgba(139,92,246,0.2)','rgba(6,182,212,0.2)'],
                ],
            ],
            'labels' => $campaigns->pluck('name')->toArray(),
        ];
    }

    protected function getType(): string { return 'bar'; }
}