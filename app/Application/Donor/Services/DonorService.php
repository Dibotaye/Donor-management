<?php

namespace App\Application\Donor\Services;

use App\Domain\Donor\Enums\DonorStatus;
use App\Infrastructure\Models\Donor;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class DonorService
{
    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return Donor::latest()->paginate($perPage);
    }

    public function create(array $data): Donor
    {
        return Donor::create($data);
    }

    public function update(Donor $donor, array $data): Donor
    {
        $donor->update($data);
        return $donor->fresh();
    }

    public function markActive(Donor $donor): void
    {
        $donor->update(['status' => DonorStatus::Active]);
    }

    public function markInactive(Donor $donor): void
    {
        $donor->update(['status' => DonorStatus::Inactive]);
    }

    public function updateEngagementScore(Donor $donor): void
    {
        $score = 0;
        $score += min(40, $donor->donations()->where('status', 'completed')->count() * 5);
        $score += $donor->communications()->count() > 0 ? 20 : 0;
        $score += $donor->events()->count() > 0 ? 20 : 0;
        $score += $donor->last_donation_date?->diffInDays(now()) < 90 ? 20 : 0;

        $donor->update(['engagement_score' => $score]);
    }

    public function getRetentionStats(): array
    {
        $total    = Donor::count();
        $active   = Donor::where('status', DonorStatus::Active)->count();
        $lapsed   = Donor::where('status', DonorStatus::Lapsed)->count();
        $new      = Donor::where('status', DonorStatus::New)->count();

        return [
            'total'          => $total,
            'active'         => $active,
            'lapsed'         => $lapsed,
            'new'            => $new,
            'retention_rate' => $total > 0 ? round(($active / $total) * 100, 1) : 0,
        ];
    }
}