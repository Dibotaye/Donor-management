<?php

namespace App\Filament\Resources\DonorResource\RelationManagers;

use App\Domain\Donation\Enums\DonationStatus;
use App\Domain\Donation\Enums\DonationType;
use App\Domain\Donation\Enums\PaymentMethod;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class DonationsRelationManager extends RelationManager
{
    protected static string $relationship = 'donations';

    public function form(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('amount')
                ->numeric()->required()->prefix('$'),
            Forms\Components\Select::make('currency')
                ->options(['USD'=>'USD','EUR'=>'EUR','GBP'=>'GBP','ETB'=>'ETB'])
                ->default('USD'),
            Forms\Components\Select::make('type')
                ->options(DonationType::options())->default(DonationType::OneTime->value),
            Forms\Components\Select::make('status')
                ->options(DonationStatus::options())->default(DonationStatus::Pending->value),
            Forms\Components\Select::make('payment_method')
                ->options(PaymentMethod::options())->default(PaymentMethod::Cash->value),
            Forms\Components\DatePicker::make('donation_date')
                ->required()->default(now()),
            Forms\Components\Toggle::make('gift_aid')->label('Gift Aid'),
            Forms\Components\Textarea::make('notes')->columnSpanFull(),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reference')->searchable(),
                Tables\Columns\TextColumn::make('amount')->money('USD'),
                Tables\Columns\TextColumn::make('type')->badge(),
                Tables\Columns\TextColumn::make('status')->badge()
                    ->color(fn ($state) => match ($state instanceof DonationStatus ? $state->value : $state) {
                        'pending'   => 'warning',
                        'completed' => 'success',
                        'failed'    => 'danger',
                        default     => 'gray',
                    }),
                Tables\Columns\TextColumn::make('payment_method'),
                Tables\Columns\TextColumn::make('donation_date')->date(),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
            ->defaultSort('donation_date', 'desc');
    }
}