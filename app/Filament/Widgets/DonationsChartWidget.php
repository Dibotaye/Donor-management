<?php

namespace App\Filament\Widgets;

use App\Application\Donation\Services\DonationService;
use Filament\Widgets\ChartWidget;

class DonationsChartWidget extends ChartWidget
{
    protected ?string $heading = 'Monthly Donations (Last 12 Months)';
    protected static ?int    $sort    = 2;
    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $monthly = app(DonationService::class)->getMonthlyTotals(12);

        return [
            'datasets' => [[
                'label'           => 'Donations ($)',
                'data'            => $monthly->pluck('total')->toArray(),
                'backgroundColor' => 'rgba(59,130,246,0.1)',
                'borderColor'     => 'rgb(59,130,246)',
                'fill'            => true,
                'tension'         => 0.4,
            ]],
            'labels' => $monthly->pluck('month')->toArray(),
        ];
    }

    protected function getType(): string { return 'line'; }
}