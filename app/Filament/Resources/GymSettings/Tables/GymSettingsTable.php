<?php

namespace App\Filament\Resources\GymSettings\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GymSettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('business_name')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('phone'),
                TextColumn::make('email'),
                IconColumn::make('show_class_schedule')
                    ->label('Schedule Active')
                    ->boolean(),
                IconColumn::make('show_pricing')
                    ->label('Pricing Active')
                    ->boolean(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
