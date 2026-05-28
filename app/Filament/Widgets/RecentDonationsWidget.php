<?php

namespace App\Filament\Widgets;

use App\Infrastructure\Models\Donation;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentDonationsWidget extends BaseWidget
{
    protected static ?string $heading = 'Recent Donations';
    protected static ?int    $sort    = 4;
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Donation::with(['donor','campaign'])
                    ->latest('donation_date')
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('reference'),
                Tables\Columns\TextColumn::make('donor.full_name')->label('Donor'),
                Tables\Columns\TextColumn::make('campaign.name')->label('Campaign')->default('—'),
                Tables\Columns\TextColumn::make('amount')->money('USD'),
                Tables\Columns\TextColumn::make('type')->badge(),
                Tables\Columns\TextColumn::make('status')->badge()
                    ->color(fn ($state) => match (is_object($state) ? $state->value : $state) {
                        'pending'   => 'warning',
                        'completed' => 'success',
                        'failed'    => 'danger',
                        default     => 'gray',
                    }),
                Tables\Columns\TextColumn::make('donation_date')->date(),
            ]);
    }
}