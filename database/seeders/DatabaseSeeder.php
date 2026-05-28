<?php

namespace Database\Seeders;

use App\Domain\Campaign\Enums\CampaignStatus;
use App\Domain\Campaign\Enums\CampaignType;
use App\Domain\Donation\Enums\DonationStatus;
use App\Domain\Donation\Enums\DonationType;
use App\Domain\Donation\Enums\PaymentMethod;
use App\Domain\Donation\Enums\PledgeStatus;
use App\Domain\Donor\Enums\DonorCategory;
use App\Domain\Donor\Enums\DonorStatus;
use App\Domain\Donor\Enums\DonorType;
use App\Models\Campaign;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\Pledge;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::firstOrCreate(
            ['email' => 'admin@donor.com'],
            [
                'name'               => 'Admin User',
                'password'           => Hash::make('password'),
                'email_verified_at'  => now(),
            ]
        );

        // Campaigns
        $campaignData = [
            ['name' => 'Clean Water Initiative',  'type' => CampaignType::Fundraising, 'goal_amount' => 50000,  'raised_amount' => 32500, 'months_ago' => 2, 'months_ahead' => 4],
            ['name' => 'Education for All',        'type' => CampaignType::Fundraising, 'goal_amount' => 100000, 'raised_amount' => 67800, 'months_ago' => 1, 'months_ahead' => 6],
            ['name' => 'Emergency Relief Fund',    'type' => CampaignType::Emergency,   'goal_amount' => 25000,  'raised_amount' => 18200, 'months_ago' => 0, 'months_ahead' => 1],
            ['name' => 'Annual Gala 2026',         'type' => CampaignType::Event,        'goal_amount' => 75000,  'raised_amount' => 12000, 'months_ago' => 0, 'months_ahead' => 3],
        ];

        foreach ($campaignData as $d) {
            Campaign::firstOrCreate(['name' => $d['name']], [
                'slug'          => Str::slug($d['name']),
                'type'          => $d['type'],
                'status'        => CampaignStatus::Active,
                'goal_amount'   => $d['goal_amount'],
                'raised_amount' => $d['raised_amount'],
                'start_date'    => now()->subMonths($d['months_ago']),
                'end_date'      => now()->addMonths($d['months_ahead']),
            ]);
        }

        // Donors
        $donorData = [
            ['first_name'=>'John',    'last_name'=>'Smith',      'email'=>'john.smith@example.com',  'type'=>DonorType::Individual, 'category'=>DonorCategory::Major,     'status'=>DonorStatus::Active,   'city'=>'New York',      'country'=>'USA'],
            ['first_name'=>'Sarah',   'last_name'=>'Johnson',    'email'=>'sarah.j@example.com',     'type'=>DonorType::Individual, 'category'=>DonorCategory::Recurring, 'status'=>DonorStatus::Active,   'city'=>'Los Angeles',   'country'=>'USA'],
            ['first_name'=>'TechCorp','last_name'=>'Inc',        'email'=>'giving@techcorp.com',     'type'=>DonorType::Corporate,  'category'=>DonorCategory::Vip,       'status'=>DonorStatus::Active,   'city'=>'San Francisco', 'country'=>'USA', 'organization'=>'TechCorp Inc'],
            ['first_name'=>'Michael', 'last_name'=>'Brown',      'email'=>'mbrown@example.com',      'type'=>DonorType::Individual, 'category'=>DonorCategory::Regular,   'status'=>DonorStatus::Active,   'city'=>'Chicago',       'country'=>'USA'],
            ['first_name'=>'Green',   'last_name'=>'Foundation', 'email'=>'grants@greenfound.org',   'type'=>DonorType::Foundation, 'category'=>DonorCategory::Major,     'status'=>DonorStatus::Active,   'city'=>'Boston',        'country'=>'USA', 'organization'=>'Green Foundation'],
            ['first_name'=>'Emily',   'last_name'=>'Davis',      'email'=>'emily.d@example.com',     'type'=>DonorType::Individual, 'category'=>DonorCategory::Recurring, 'status'=>DonorStatus::Active,   'city'=>'Seattle',       'country'=>'USA'],
            ['first_name'=>'Robert',  'last_name'=>'Wilson',     'email'=>'rwilson@example.com',     'type'=>DonorType::Individual, 'category'=>DonorCategory::Regular,   'status'=>DonorStatus::Inactive, 'city'=>'Miami',         'country'=>'USA'],
            ['first_name'=>'Global',  'last_name'=>'Giving Corp','email'=>'csr@globalgiving.com',    'type'=>DonorType::Corporate,  'category'=>DonorCategory::Vip,       'status'=>DonorStatus::Active,   'city'=>'Houston',       'country'=>'USA', 'organization'=>'Global Giving Corp'],
        ];

        $donorIds = [];
        foreach ($donorData as $d) {
            $donor = Donor::firstOrCreate(['email' => $d['email']], $d);
            $donorIds[] = $donor->id;
        }

        $campaignIds = Campaign::pluck('id')->toArray();

        // Donations
        $donations = [
            ['amount'=>5000,  'type'=>DonationType::OneTime,   'status'=>DonationStatus::Completed, 'method'=>PaymentMethod::BankTransfer],
            ['amount'=>250,   'type'=>DonationType::Recurring, 'status'=>DonationStatus::Completed, 'method'=>PaymentMethod::CreditCard],
            ['amount'=>10000, 'type'=>DonationType::OneTime,   'status'=>DonationStatus::Completed, 'method'=>PaymentMethod::BankTransfer],
            ['amount'=>100,   'type'=>DonationType::Recurring, 'status'=>DonationStatus::Completed, 'method'=>PaymentMethod::MobileMoney],
            ['amount'=>15000, 'type'=>DonationType::OneTime,   'status'=>DonationStatus::Completed, 'method'=>PaymentMethod::Cheque],
            ['amount'=>500,   'type'=>DonationType::OneTime,   'status'=>DonationStatus::Completed, 'method'=>PaymentMethod::Cash],
            ['amount'=>2500,  'type'=>DonationType::OneTime,   'status'=>DonationStatus::Pending,   'method'=>PaymentMethod::BankTransfer],
            ['amount'=>750,   'type'=>DonationType::Recurring, 'status'=>DonationStatus::Completed, 'method'=>PaymentMethod::CreditCard],
        ];

        foreach ($donations as $i => $d) {
            Donation::create([
                'donor_id'       => $donorIds[$i % count($donorIds)],
                'campaign_id'    => $campaignIds[$i % count($campaignIds)],
                'amount'         => $d['amount'],
                'currency'       => 'USD',
                'type'           => $d['type'],
                'status'         => $d['status'],
                'payment_method' => $d['method'],
                'donation_date'  => now()->subDays(rand(1, 90)),
            ]);
        }

        // Pledges
        Pledge::create([
            'donor_id'    => $donorIds[0],
            'campaign_id' => $campaignIds[0],
            'amount'      => 20000,
            'amount_paid' => 5000,
            'frequency'   => 'quarterly',
            'status'      => PledgeStatus::Active,
            'pledge_date' => now()->subMonths(3),
            'due_date'    => now()->addMonth(),
        ]);

        Pledge::create([
            'donor_id'    => $donorIds[2],
            'campaign_id' => $campaignIds[1],
            'amount'      => 50000,
            'amount_paid' => 0,
            'frequency'   => 'annually',
            'status'      => PledgeStatus::Pending,
            'pledge_date' => now()->subWeek(),
            'due_date'    => now()->addMonths(2),
        ]);

        // Recalculate donor totals
        foreach (Donor::all() as $donor) {
            $donor->recalculateTotals();
        }

        $this->command->info('Seeded successfully!');
        $this->command->info('Login: admin@donor.com / password');
    }
}