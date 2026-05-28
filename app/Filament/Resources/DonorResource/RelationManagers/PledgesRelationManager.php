<?php

namespace App\Filament\Resources\DonorResource\RelationManagers;

use App\Domain\Donation\Enums\PledgeStatus;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class PledgesRelationManager extends RelationManager
{
    protected static string $relationship = 'pledges';

    public function form(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('amount')->numeric()->required()->prefix('$'),
            Forms\Components\Select::make('frequency')
                ->options(['one_time'=>'One-Time','weekly'=>'Weekly','monthly'=>'Monthly','quarterly'=>'Quarterly','annually'=>'Annually'])
                ->default('one_time'),
            Forms\Components\Select::make('status')
                ->options(PledgeStatus::options())->default(PledgeStatus::Pending->value),
            Forms\Components\DatePicker::make('pledge_date')->required()->default(now()),
            Forms\Components\DatePicker::make('due_date'),
            Forms\Components\Textarea::make('notes')->columnSpanFull(),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reference'),
                Tables\Columns\TextColumn::make('amount')->money('USD'),
                Tables\Columns\TextColumn::make('amount_paid')->money('USD'),
                Tables\Columns\TextColumn::make('status')->badge()
                    ->color(fn ($state) => match ($state instanceof PledgeStatus ? $state->value : $state) {
                        'pending'   => 'warning',
                        'fulfilled' => 'success',
                        'overdue'   => 'danger',
                        default     => 'gray',
                    }),
                Tables\Columns\TextColumn::make('due_date')->date(),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }
}