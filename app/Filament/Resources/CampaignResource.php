<?php

namespace App\Filament\Resources;

use App\Domain\Campaign\Enums\CampaignStatus;
use App\Domain\Campaign\Enums\CampaignType;
use App\Filament\Resources\CampaignResource\Pages;
use App\Infrastructure\Models\Campaign;
use Filament\Forms;
use Filament\Infolists;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class CampaignResource extends Resource
{
    protected static ?string $model = Campaign::class;
    protected static ?string $recordTitleAttribute = 'name';
    public static function getNavigationIcon(): string|null { return "heroicon-o-megaphone"; }
    public static function getNavigationGroup(): string|null { return "Fundraising"; }
    public static function getNavigationSort(): ?int { return 1; }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\Section::make('Campaign Details')
                ->schema([
                    Forms\Components\FileUpload::make('image')
                        ->image()->columnSpanFull(),
                    Forms\Components\TextInput::make('name')
                        ->required()->maxLength(200)->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, Forms\Set $set) =>
                            $set('slug', Str::slug($state ?? ''))),
                    Forms\Components\TextInput::make('slug')
                        ->required()->unique(ignoreRecord: true),
                    Forms\Components\Select::make('type')
                        ->options(CampaignType::options())
                        ->required()->default(CampaignType::Fundraising->value),
                    Forms\Components\Select::make('status')
                        ->options(CampaignStatus::options())
                        ->required()->default(CampaignStatus::Draft->value),
                    Forms\Components\Textarea::make('description')
                        ->rows(3)->columnSpanFull(),
                ])->columns(2),

            Forms\Components\Section::make('Financial Goals')
                ->schema([
                    Forms\Components\TextInput::make('goal_amount')
                        ->numeric()->required()->prefix('$')->default(0),
                    Forms\Components\Select::make('currency')
                        ->options(['USD'=>'USD','EUR'=>'EUR','GBP'=>'GBP','ETB'=>'ETB'])
                        ->default('USD'),
                    Forms\Components\DatePicker::make('start_date')
                        ->required()->default(now()),
                    Forms\Components\DatePicker::make('end_date'),
                    Forms\Components\Toggle::make('is_featured')
                        ->label('Featured Campaign'),
                    Forms\Components\Toggle::make('allow_recurring')
                        ->label('Allow Recurring Donations')->default(true),
                ])->columns(2),

            Forms\Components\Section::make('Messaging')
                ->schema([
                    Forms\Components\Textarea::make('thank_you_message')
                        ->rows(3)->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')->square(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()->sortable(),
                Tables\Columns\TextColumn::make('type')->badge()
                    ->color(fn ($state) => match ($state instanceof CampaignType ? $state->value : $state) {
                        'fundraising' => 'primary',
                        'awareness'   => 'warning',
                        'event'       => 'success',
                        'emergency'   => 'danger',
                        default       => 'gray',
                    }),
                Tables\Columns\TextColumn::make('status')->badge()
                    ->color(fn ($state) => match ($state instanceof CampaignStatus ? $state->value : $state) {
                        'draft'     => 'gray',
                        'active'    => 'success',
                        'paused'    => 'warning',
                        'completed' => 'info',
                        'cancelled' => 'danger',
                        default     => 'gray',
                    }),
                Tables\Columns\TextColumn::make('goal_amount')->money('USD')->sortable(),
                Tables\Columns\TextColumn::make('raised_amount')->money('USD')->sortable(),
                Tables\Columns\TextColumn::make('progress_percentage')
                    ->label('Progress')->suffix('%'),
                Tables\Columns\TextColumn::make('start_date')->date()->sortable(),
                Tables\Columns\TextColumn::make('end_date')->date()->sortable(),
                Tables\Columns\IconColumn::make('is_featured')->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')->options(CampaignType::options()),
                Tables\Filters\SelectFilter::make('status')->options(CampaignStatus::options()),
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
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->schema([
            Infolists\Components\Section::make('Campaign Overview')
                ->schema([
                    Infolists\Components\ImageEntry::make('image')->columnSpanFull(),
                    Infolists\Components\TextEntry::make('name'),
                    Infolists\Components\TextEntry::make('type')->badge(),
                    Infolists\Components\TextEntry::make('status')->badge(),
                    Infolists\Components\TextEntry::make('description')->columnSpanFull(),
                ])->columns(3),
            Infolists\Components\Section::make('Financial Progress')
                ->schema([
                    Infolists\Components\TextEntry::make('goal_amount')->money('USD'),
                    Infolists\Components\TextEntry::make('raised_amount')->money('USD'),
                    Infolists\Components\TextEntry::make('progress_percentage')->suffix('%'),
                    Infolists\Components\TextEntry::make('currency'),
                ])->columns(4),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListCampaigns::route('/'),
            'create' => Pages\CreateCampaign::route('/create'),
            'view'   => Pages\ViewCampaign::route('/{record}'),
            'edit'   => Pages\EditCampaign::route('/{record}/edit'),
        ];
    }
}