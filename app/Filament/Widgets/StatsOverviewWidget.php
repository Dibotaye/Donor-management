<?php

namespace App\Filament\Widgets;

use App\Application\Donation\Services\DonationService;
use App\Application\Donor\Services\DonorService;
use App\Infrastructure\Models\Campaign;
use App\Infrastructure\Models\Pledge;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $donationStats = app(DonationService::class)->getSummaryStats();
        $donorStats    = app(DonorService::class)->getRetentionStats();
        $activeCampaigns = Campaign::where('status', 'active')->count();
        $pendingPledges  = Pledge::whereIn('status', ['pending', 'active'])->sum('amount');

        $trend = $donationStats['trend'];

        return [
            Stat::make('Total Funds Raised', '$' . number_format($donationStats['total_raised'], 2))
                ->description('All completed donations')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Active Donors', number_format($donorStats['active']))
                ->description('Retention: ' . $donorStats['retention_rate'] . '%')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),

            Stat::make('Active Campaigns', $activeCampaigns)
                ->description('Running campaigns')
                ->descriptionIcon('heroicon-m-megaphone')
                ->color('warning'),

            Stat::make('This Month', '$' . number_format($donationStats['this_month'], 2))
                ->description(($trend >= 0 ? '+' : '') . $trend . '% vs last month')
                ->descriptionIcon($trend >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($trend >= 0 ? 'success' : 'danger'),

            Stat::make('Pending Pledges', '$' . number_format($pendingPledges, 2))
                ->description('Outstanding pledge amounts')
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('info'),

            Stat::make('Total Donors', number_format($donorStats['total']))
                ->description('All registered donors')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('gray'),
        ];
    }
}