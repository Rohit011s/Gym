<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('author_name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('author_title')
                    ->required()
                    ->placeholder('e.g. Member for 18 Months')
                    ->maxLength(255),
                Textarea::make('quote')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),
                TextInput::make('rating')
                    ->numeric()
                    ->default(5)
                    ->minValue(1)
                    ->maxValue(5),
                Select::make('consent_status')
                    ->options([
                        'verified' => 'Verified Member (Consent on File)',
                        'pending' => 'Pending Consent',
                    ])
                    ->default('verified')
                    ->required(),
                Toggle::make('is_visible')
                    ->default(true),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0),
            ]);
    }
}
