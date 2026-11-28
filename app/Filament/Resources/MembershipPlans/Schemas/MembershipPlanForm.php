<?php

namespace App\Filament\Resources\MembershipPlans\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MembershipPlanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->maxLength(255),
                TextInput::make('duration')
                    ->required()
                    ->placeholder('e.g. 1 Month, 3 Months, 12 Months')
                    ->maxLength(255),
                TextInput::make('price')
                    ->numeric()
                    ->prefix('₹')
                    ->helperText('Leave empty for "Contact for Price" per blueprint rules.')
                    ->nullable(),
                TextInput::make('billing_period')
                    ->placeholder('e.g. / month, / year')
                    ->maxLength(255),
                Toggle::make('is_featured')
                    ->label('Highlight as Popular / Best Value')
                    ->default(false),
                Repeater::make('features')
                    ->simple(TextInput::make('feature')->required())
                    ->columnSpanFull(),
                Textarea::make('terms')
                    ->rows(2)
                    ->columnSpanFull(),
                Toggle::make('is_visible')
                    ->default(true),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0),
            ]);
    }
}
