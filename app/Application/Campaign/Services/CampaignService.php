<?php

namespace App\Application\Campaign\Services;

use App\Domain\Campaign\Enums\CampaignStatus;
use App\Infrastructure\Models\Campaign;
use Illuminate\Support\Collection;

class CampaignService
{
    public function create(array $data): Campaign
    {
        return Campaign::create($data);
    }

    public function update(Campaign $campaign, array $data): Campaign
    {
        $campaign->update($data);
        return $campaign->fresh();
    }

    public function activate(Campaign $campaign): void
    {
        $campaign->update(['status' => CampaignStatus::Active]);
    }

    public function complete(Campaign $campaign): void
    {
        $campaign->update(['status' => CampaignStatus::Completed]);
    }

    public function getActiveCampaigns(): Collection
    {
        return Campaign::where('status', CampaignStatus::Active)
            ->orderByDesc('raised_amount')
            ->get();
    }

    public function getPerformanceStats(): array
    {
        return Campaign::selectRaw('
            COUNT(*) as total,
            SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as active,
            SUM(goal_amount) as total_goal,
            SUM(raised_amount) as total_raised
        ', [CampaignStatus::Active->value])
        ->first()
        ->toArray();
    }
}