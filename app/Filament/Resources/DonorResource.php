<?php

namespace App\Filament\Resources;

use App\Domain\Donor\Enums\DonorCategory;
use App\Domain\Donor\Enums\DonorStatus;
use App\Domain\Donor\Enums\DonorType;
use App\Filament\Resources\DonorResource\Pages;
use App\Filament\Resources\DonorResource\RelationManagers;
use App\Infrastructure\Models\Donor;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Infolists;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DonorResource extends Resource
{
    protected static ?string $model = Donor::class;
    protected static ?string $recordTitleAttribute = 'full_name';

    // ── Form ─────────────────────────────────────────────────────────────────
    public static function getNavigationIcon(): string|null { return "heroicon-o-users"; }
    public static function getNavigationGroup(): string|null { return "Donor Management"; }
    public static function getNavigationSort(): ?int { return 1; }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\Section::make('Personal Information')
                ->schema([
                    Forms\Components\FileUpload::make('avatar')
                        ->image()->avatar()->columnSpanFull(),
                    Forms\Components\TextInput::make('first_name')
                        ->required()->maxLength(100),
                    Forms\Components\TextInput::make('last_name')
                        ->required()->maxLength(100),
                    Forms\Components\TextInput::make('email')
                        ->email()->unique(ignoreRecord: true),
                    Forms\Components\TextInput::make('phone')->tel(),
                    Forms\Components\TextInput::make('organization')
                        ->label('Organization / Company'),
                    Forms\Components\TextInput::make('tax_id')
                        ->label('Tax ID'),
                ])->columns(2),

            Forms\Components\Section::make('Classification')
                ->schema([
                    Forms\Components\Select::make('type')
                        ->options(DonorType::options())
                        ->required()->default(DonorType::Individual->value),
                    Forms\Components\Select::make('category')
                        ->options(DonorCategory::options())
                        ->required()->default(DonorCategory::Regular->value),
                    Forms\Components\Select::make('status')
                        ->options(DonorStatus::options())
                        ->required()->default(DonorStatus::New->value),
                    Forms\Components\Select::make('preferred_channel')
                        ->options(['email' => 'Email', 'sms' => 'SMS', 'both' => 'Both'])
                        ->default('email'),
                    Forms\Components\Toggle::make('gift_aid_eligible')
                        ->label('Gift Aid Eligible'),
                ])->columns(2),

            Forms\Components\Section::make('Address')
                ->schema([
                    Forms\Components\Textarea::make('address')
                        ->rows(2)->columnSpanFull(),
                    Forms\Components\TextInput::make('city'),
                    Forms\Components\TextInput::make('country'),
                ])->columns(2),

            Forms\Components\Section::make('Interests & Notes')
                ->schema([
                    Forms\Components\CheckboxList::make('interests')
                        ->options([
                            'education'      => 'Education',
                            'health'         => 'Health',
                            'environment'    => 'Environment',
                            'poverty'        => 'Poverty Alleviation',
                            'disaster_relief'=> 'Disaster Relief',
                            'community'      => 'Community Development',
                        ])->columns(3)->columnSpanFull(),
                    Forms\Components\Textarea::make('notes')
                        ->rows(3)->columnSpanFull(),
                ]),
        ]);
    }

    // ── Table ────────────────────────────────────────────────────────────────

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('avatar')
                    ->circular()
                    ->defaultImageUrl(fn ($r) =>
                        'https://ui-avatars.com/api/?name=' . urlencode($r->full_name) .
                        '&color=7F9CF5&background=EBF4FF'),
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Name')
                    ->searchable(['first_name','last_name'])
                    ->sortable('first_name'),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()->copyable(),
                Tables\Columns\TextColumn::make('phone')->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn ($state) => match ($state instanceof DonorType ? $state->value : $state) {
                        'individual' => 'primary',
                        'corporate'  => 'warning',
                        'foundation' => 'success',
                        default      => 'gray',
                    }),
                Tables\Columns\TextColumn::make('category')
                    ->badge()
                    ->color(fn ($state) => match ($state instanceof DonorCategory ? $state->value : $state) {
                        'regular'   => 'gray',
                        'recurring' => 'info',
                        'vip'       => 'warning',
                        'major'     => 'danger',
                        default     => 'gray',
                    }),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn ($state) => match ($state instanceof DonorStatus ? $state->value : $state) {
                        'new'      => 'info',
                        'active'   => 'success',
                        'inactive' => 'gray',
                        'lapsed'   => 'danger',
                        default    => 'gray',
                    }),
                Tables\Columns\TextColumn::make('total_donated')
                    ->money('USD')->sortable(),
                Tables\Columns\TextColumn::make('engagement_score')
                    ->sortable()->badge(),
                Tables\Columns\TextColumn::make('last_donation_date')
                    ->date()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options(DonorType::options()),
                Tables\Filters\SelectFilter::make('category')
                    ->options(DonorCategory::options()),
                Tables\Filters\SelectFilter::make('status')
                    ->options(DonorStatus::options()),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    // ── Infolist ─────────────────────────────────────────────────────────────

    public static function infolist(Schema $schema): Schema
    {
        return $schema->schema([
            Infolists\Components\Section::make('Donor Profile')
                ->schema([
                    Infolists\Components\ImageEntry::make('avatar')->circular(),
                    Infolists\Components\TextEntry::make('full_name')->label('Name'),
                    Infolists\Components\TextEntry::make('email'),
                    Infolists\Components\TextEntry::make('phone'),
                    Infolists\Components\TextEntry::make('organization'),
                    Infolists\Components\TextEntry::make('type')->badge(),
                    Infolists\Components\TextEntry::make('category')->badge(),
                    Infolists\Components\TextEntry::make('status')->badge(),
                ])->columns(3),

            Infolists\Components\Section::make('Donation Summary')
                ->schema([
                    Infolists\Components\TextEntry::make('total_donated')->money('USD'),
                    Infolists\Components\TextEntry::make('first_donation_date')->date(),
                    Infolists\Components\TextEntry::make('last_donation_date')->date(),
                    Infolists\Components\TextEntry::make('engagement_score'),
                ])->columns(4),
        ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\DonationsRelationManager::class,
            RelationManagers\PledgesRelationManager::class,
            RelationManagers\CommunicationsRelationManager::class,
            RelationManagers\NotesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListDonors::route('/'),
            'create' => Pages\CreateDonor::route('/create'),
            'view'   => Pages\ViewDonor::route('/{record}'),
            'edit'   => Pages\EditDonor::route('/{record}/edit'),
        ];
    }
}