<?php

namespace App\Filament\Resources;

use App\Domain\Donation\Enums\DonationStatus;
use App\Domain\Donation\Enums\DonationType;
use App\Domain\Donation\Enums\PaymentMethod;
use App\Filament\Resources\DonationResource\Pages;
use App\Infrastructure\Models\Donation;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DonationResource extends Resource
{
    protected static ?string $model = Donation::class;
    public static function getNavigationIcon(): string|null { return "heroicon-o-banknotes"; }
    public static function getNavigationGroup(): string|null { return "Fundraising"; }
    public static function getNavigationSort(): ?int { return 2; }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\Section::make('Donation Details')
                ->schema([
                    Forms\Components\Select::make('donor_id')
                        ->label('Donor')
                        ->relationship('donor', 'first_name')
                        ->getOptionLabelFromRecordUsing(fn ($r) => $r->full_name . ' (' . $r->email . ')')
                        ->searchable(['first_name','last_name','email'])
                        ->required(),
                    Forms\Components\Select::make('campaign_id')
                        ->label('Campaign')
                        ->relationship('campaign', 'name')
                        ->searchable()->nullable(),
                    Forms\Components\TextInput::make('amount')
                        ->numeric()->required()->prefix('$')->minValue(0.01),
                    Forms\Components\Select::make('currency')
                        ->options(['USD'=>'USD','EUR'=>'EUR','GBP'=>'GBP','ETB'=>'ETB'])
                        ->default('USD'),
                    Forms\Components\Select::make('type')
                        ->options(DonationType::options())
                        ->required()->default(DonationType::OneTime->value),
                    Forms\Components\Select::make('status')
                        ->options(DonationStatus::options())
                        ->required()->default(DonationStatus::Pending->value),
                    Forms\Components\Select::make('payment_method')
                        ->options(PaymentMethod::options())
                        ->required()->default(PaymentMethod::Cash->value),
                    Forms\Components\DatePicker::make('donation_date')
                        ->required()->default(now()),
                    Forms\Components\TextInput::make('transaction_id')
                        ->label('Transaction ID'),
                    Forms\Components\Toggle::make('is_anonymous')
                        ->label('Anonymous Donation'),
                    Forms\Components\Toggle::make('gift_aid')
                        ->label('Gift Aid'),
                    Forms\Components\Textarea::make('notes')->columnSpanFull(),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reference')
                    ->searchable()->copyable(),
                Tables\Columns\TextColumn::make('donor.full_name')
                    ->label('Donor')
                    ->searchable(['donors.first_name','donors.last_name'])
                    ->sortable(),
                Tables\Columns\TextColumn::make('campaign.name')
                    ->label('Campaign')->limit(25),
                Tables\Columns\TextColumn::make('amount')->money('USD')->sortable(),
                Tables\Columns\TextColumn::make('type')->badge()
                    ->color(fn ($state) => match ($state instanceof DonationType ? $state->value : $state) {
                        'one_time'  => 'primary',
                        'recurring' => 'success',
                        'in_kind'   => 'warning',
                        default     => 'gray',
                    }),
                Tables\Columns\TextColumn::make('status')->badge()
                    ->color(fn ($state) => match ($state instanceof DonationStatus ? $state->value : $state) {
                        'pending'   => 'warning',
                        'completed' => 'success',
                        'failed'    => 'danger',
                        'refunded'  => 'gray',
                        default     => 'gray',
                    }),
                Tables\Columns\TextColumn::make('payment_method')->label('Method'),
                Tables\Columns\IconColumn::make('gift_aid')->boolean()->label('Gift Aid'),
                Tables\Columns\TextColumn::make('donation_date')->date()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')->options(DonationType::options()),
                Tables\Filters\SelectFilter::make('status')->options(DonationStatus::options()),
                Tables\Filters\SelectFilter::make('payment_method')->options(PaymentMethod::options()),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('donation_date', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListDonations::route('/'),
            'create' => Pages\CreateDonation::route('/create'),
            'edit'   => Pages\EditDonation::route('/{record}/edit'),
        ];
    }
}