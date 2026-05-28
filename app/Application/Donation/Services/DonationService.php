<?php

namespace App\Application\Donation\Services;

use App\Domain\Donation\Enums\DonationStatus;
use App\Infrastructure\Models\Donation;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class DonationService
{
    public function record(array $data): Donation
    {
        return Donation::create($data);
    }

    public function markCompleted(Donation $donation): void
    {
        $donation->update(['status' => DonationStatus::Completed]);
    }

    public function getMonthlyTotals(int $months = 12): Collection
    {
        return collect(range($months - 1, 0))->map(function (int $i) {
            $month = Carbon::now()->subMonths($i);
            return [
                'month'  => $month->format('M Y'),
                'total'  => Donation::where('status', DonationStatus::Completed)
                    ->whereYear('donation_date', $month->year)
                    ->whereMonth('donation_date', $month->month)
                    ->sum('amount'),
            ];
        });
    }

    public function getSummaryStats(): array
    {
        $now       = Carbon::now();
        $thisMonth = Donation::where('status', DonationStatus::Completed)
            ->whereYear('donation_date', $now->year)
            ->whereMonth('donation_date', $now->month)
            ->sum('amount');

        $lastMonth = Donation::where('status', DonationStatus::Completed)
            ->whereYear('donation_date', $now->subMonth()->year)
            ->whereMonth('donation_date', $now->subMonth()->month)
            ->sum('amount');

        return [
            'total_raised' => Donation::where('status', DonationStatus::Completed)->sum('amount'),
            'this_month'   => $thisMonth,
            'last_month'   => $lastMonth,
            'trend'        => $lastMonth > 0
                ? round((($thisMonth - $lastMonth) / $lastMonth) * 100, 1)
                : 0,
        ];
    }
}