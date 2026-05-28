<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EventResource\Pages;
use App\Infrastructure\Models\Event;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;
    public static function getNavigationIcon(): string|null { return "heroicon-o-calendar-days"; }
    public static function getNavigationGroup(): string|null { return "Engagement"; }
    public static function getNavigationSort(): ?int { return 2; }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\Section::make('Event Details')
                ->schema([
                    Forms\Components\FileUpload::make('image')
                        ->image()->columnSpanFull(),
                    Forms\Components\TextInput::make('name')
                        ->required()->maxLength(200),
                    Forms\Components\Select::make('type')
                        ->options([
                            'fundraiser' => 'Fundraiser',
                            'gala'       => 'Gala',
                            'webinar'    => 'Webinar',
                            'community'  => 'Community',
                            'other'      => 'Other',
                        ])->required()->default('fundraiser'),
                    Forms\Components\Select::make('status')
                        ->options([
                            'upcoming'  => 'Upcoming',
                            'ongoing'   => 'Ongoing',
                            'completed' => 'Completed',
                            'cancelled' => 'Cancelled',
                        ])->required()->default('upcoming'),
                    Forms\Components\Select::make('campaign_id')
                        ->relationship('campaign', 'name')
                        ->searchable()->nullable(),
                    Forms\Components\Textarea::make('description')
                        ->rows(3)->columnSpanFull(),
                ])->columns(2),

            Forms\Components\Section::make('Location & Schedule')
                ->schema([
                    Forms\Components\Toggle::make('is_virtual')
                        ->label('Virtual Event')->live(),
                    Forms\Components\TextInput::make('location')
                        ->visible(fn (Forms\Get $get) => ! $get('is_virtual')),
                    Forms\Components\TextInput::make('virtual_link')
                        ->url()
                        ->visible(fn (Forms\Get $get) => $get('is_virtual')),
                    Forms\Components\DateTimePicker::make('start_date')->required(),
                    Forms\Components\DateTimePicker::make('end_date'),
                    Forms\Components\TextInput::make('capacity')->numeric()->nullable(),
                    Forms\Components\TextInput::make('ticket_price')
                        ->numeric()->prefix('$')->default(0),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')->square(),
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('type')->badge()
                    ->color(fn ($state) => match ($state) {
                        'fundraiser' => 'primary',
                        'gala'       => 'warning',
                        'webinar'    => 'info',
                        default      => 'gray',
                    }),
                Tables\Columns\TextColumn::make('status')->badge()
                    ->color(fn ($state) => match ($state) {
                        'upcoming'  => 'info',
                        'ongoing'   => 'success',
                        'completed' => 'gray',
                        'cancelled' => 'danger',
                        default     => 'gray',
                    }),
                Tables\Columns\TextColumn::make('start_date')->dateTime()->sortable(),
                Tables\Columns\TextColumn::make('capacity'),
                Tables\Columns\TextColumn::make('funds_raised')->money('USD'),
                Tables\Columns\IconColumn::make('is_virtual')->boolean()->label('Virtual'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options(['fundraiser'=>'Fundraiser','gala'=>'Gala','webinar'=>'Webinar']),
                Tables\Filters\SelectFilter::make('status')
                    ->options(['upcoming'=>'Upcoming','ongoing'=>'Ongoing','completed'=>'Completed']),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->defaultSort('start_date', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListEvents::route('/'),
            'create' => Pages\CreateEvent::route('/create'),
            'edit'   => Pages\EditEvent::route('/{record}/edit'),
        ];
    }
}