<?php

namespace App\Filament\Resources;

use App\Domain\Donation\Enums\PledgeStatus;
use App\Filament\Resources\PledgeResource\Pages;
use App\Infrastructure\Models\Pledge;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PledgeResource extends Resource
{
    protected static ?string $model = Pledge::class;
    public static function getNavigationIcon(): string|null { return "heroicon-o-clipboard-document-list"; }
    public static function getNavigationGroup(): string|null { return "Fundraising"; }
    public static function getNavigationSort(): ?int { return 3; }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\Section::make()
                ->schema([
                    Forms\Components\Select::make('donor_id')
                        ->relationship('donor', 'first_name')
                        ->getOptionLabelFromRecordUsing(fn ($r) => $r->full_name)
                        ->searchable(['first_name','last_name'])->required(),
                    Forms\Components\Select::make('campaign_id')
                        ->relationship('campaign', 'name')
                        ->searchable()->nullable(),
                    Forms\Components\TextInput::make('amount')
                        ->numeric()->required()->prefix('$'),
                    Forms\Components\Select::make('currency')
                        ->options(['USD'=>'USD','EUR'=>'EUR','GBP'=>'GBP','ETB'=>'ETB'])
                        ->default('USD'),
                    Forms\Components\TextInput::make('amount_paid')
                        ->numeric()->prefix('$')->default(0),
                    Forms\Components\Select::make('frequency')
                        ->options([
                            'one_time'  => 'One-Time',
                            'weekly'    => 'Weekly',
                            'monthly'   => 'Monthly',
                            'quarterly' => 'Quarterly',
                            'annually'  => 'Annually',
                        ])->required()->default('one_time'),
                    Forms\Components\Select::make('status')
                        ->options(PledgeStatus::options())
                        ->required()->default(PledgeStatus::Pending->value),
                    Forms\Components\DatePicker::make('pledge_date')
                        ->required()->default(now()),
                    Forms\Components\DatePicker::make('due_date'),
                    Forms\Components\Textarea::make('notes')->columnSpanFull(),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reference')->searchable(),
                Tables\Columns\TextColumn::make('donor.full_name')
                    ->label('Donor')->searchable(),
                Tables\Columns\TextColumn::make('campaign.name')
                    ->label('Campaign')->limit(25),
                Tables\Columns\TextColumn::make('amount')->money('USD')->sortable(),
                Tables\Columns\TextColumn::make('amount_paid')->money('USD'),
                Tables\Columns\TextColumn::make('frequency')->badge(),
                Tables\Columns\TextColumn::make('status')->badge()
                    ->color(fn ($state) => match ($state instanceof PledgeStatus ? $state->value : $state) {
                        'pending'       => 'warning',
                        'active'        => 'info',
                        'fulfilled'     => 'success',
                        'overdue'       => 'danger',
                        'cancelled'     => 'gray',
                        default         => 'gray',
                    }),
                Tables\Columns\TextColumn::make('due_date')->date()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options(PledgeStatus::options()),
                Tables\Filters\SelectFilter::make('frequency')->options([
                    'one_time'  => 'One-Time',
                    'monthly'   => 'Monthly',
                    'annually'  => 'Annually',
                ]),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->defaultSort('pledge_date', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPledges::route('/'),
            'create' => Pages\CreatePledge::route('/create'),
            'edit'   => Pages\EditPledge::route('/{record}/edit'),
        ];
    }
}