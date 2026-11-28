<?php

namespace App\Filament\Resources\Enquiries\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class EnquiriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Received')
                    ->dateTime('M d, Y H:i')
                    ->sortable(),
                TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'trial' => 'warning',
                        'consultation' => 'info',
                        default => 'gray',
                    }),
                TextColumn::make('name')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('phone')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('program')
                    ->searchable()
                    ->placeholder('General Interest'),
                TextColumn::make('preferred_date')
                    ->date('M d, Y')
                    ->placeholder('Flexible'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'new' => 'danger',
                        'contacted' => 'warning',
                        'scheduled' => 'info',
                        'completed' => 'success',
                        default => 'gray',
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('type')
                    ->options([
                        'trial' => 'Trial Request',
                        'contact' => 'General Contact',
                        'consultation' => 'Consultation',
                    ]),
                SelectFilter::make('status')
                    ->options([
                        'new' => 'New',
                        'contacted' => 'Contacted',
                        'scheduled' => 'Scheduled',
                        'completed' => 'Completed',
                        'archived' => 'Archived',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
