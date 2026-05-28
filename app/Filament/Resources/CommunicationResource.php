<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CommunicationResource\Pages;
use App\Infrastructure\Models\Communication;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CommunicationResource extends Resource
{
    protected static ?string $model = Communication::class;
    public static function getNavigationIcon(): string|null { return "heroicon-o-chat-bubble-left-right"; }
    public static function getNavigationGroup(): string|null { return "Engagement"; }
    public static function getNavigationSort(): ?int { return 1; }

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
                    Forms\Components\Select::make('type')
                        ->options([
                            'email'       => 'Email',
                            'sms'         => 'SMS',
                            'phone'       => 'Phone',
                            'letter'      => 'Letter',
                            'meeting'     => 'Meeting',
                            'event_invite'=> 'Event Invite',
                        ])->required()->default('email'),
                    Forms\Components\Select::make('direction')
                        ->options(['outbound'=>'Outbound','inbound'=>'Inbound'])
                        ->default('outbound'),
                    Forms\Components\Select::make('status')
                        ->options([
                            'draft'     => 'Draft',
                            'scheduled' => 'Scheduled',
                            'sent'      => 'Sent',
                            'delivered' => 'Delivered',
                            'failed'    => 'Failed',
                            'opened'    => 'Opened',
                        ])->default('draft'),
                    Forms\Components\DateTimePicker::make('scheduled_at')
                        ->label('Schedule At'),
                    Forms\Components\TextInput::make('subject')->columnSpanFull(),
                    Forms\Components\Textarea::make('message')
                        ->required()->rows(5)->columnSpanFull(),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('donor.full_name')
                    ->label('Donor')->searchable(),
                Tables\Columns\TextColumn::make('type')->badge()
                    ->color(fn ($state) => match ($state) {
                        'email'   => 'primary',
                        'sms'     => 'success',
                        'phone'   => 'warning',
                        default   => 'gray',
                    }),
                Tables\Columns\TextColumn::make('direction')->badge()
                    ->color(fn ($state) => $state === 'outbound' ? 'info' : 'warning'),
                Tables\Columns\TextColumn::make('subject')->limit(40),
                Tables\Columns\TextColumn::make('status')->badge()
                    ->color(fn ($state) => match ($state) {
                        'draft'     => 'gray',
                        'scheduled' => 'info',
                        'sent'      => 'success',
                        'delivered' => 'primary',
                        'failed'    => 'danger',
                        default     => 'gray',
                    }),
                Tables\Columns\TextColumn::make('sent_at')->dateTime()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options(['email'=>'Email','sms'=>'SMS','phone'=>'Phone']),
                Tables\Filters\SelectFilter::make('status')
                    ->options(['draft'=>'Draft','sent'=>'Sent','delivered'=>'Delivered']),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListCommunications::route('/'),
            'create' => Pages\CreateCommunication::route('/create'),
            'edit'   => Pages\EditCommunication::route('/{record}/edit'),
        ];
    }
}