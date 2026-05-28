<?php

namespace App\Filament\Resources\DonorResource\RelationManagers;

use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class CommunicationsRelationManager extends RelationManager
{
    protected static string $relationship = 'communications';

    public function form(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\Select::make('type')
                ->options(['email'=>'Email','sms'=>'SMS','phone'=>'Phone','letter'=>'Letter','meeting'=>'Meeting'])
                ->required(),
            Forms\Components\Select::make('status')
                ->options(['draft'=>'Draft','sent'=>'Sent','delivered'=>'Delivered','failed'=>'Failed'])
                ->default('draft'),
            Forms\Components\TextInput::make('subject')->columnSpanFull(),
            Forms\Components\Textarea::make('message')->required()->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('type')->badge(),
                Tables\Columns\TextColumn::make('subject')->limit(40),
                Tables\Columns\TextColumn::make('status')->badge()
                    ->color(fn ($state) => match ($state) {
                        'draft'     => 'gray',
                        'sent'      => 'success',
                        'delivered' => 'info',
                        default     => 'gray',
                    }),
                Tables\Columns\TextColumn::make('sent_at')->dateTime(),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
            ->defaultSort('created_at', 'desc');
    }
}