<?php

namespace App\Filament\Resources\Programs\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProgramForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->maxLength(255),
                TextInput::make('summary')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->required()
                    ->rows(4)
                    ->columnSpanFull(),
                TextInput::make('target_audience')
                    ->required()
                    ->maxLength(255),
                TextInput::make('session_format')
                    ->required()
                    ->placeholder('e.g. Small Group (Max 8)')
                    ->maxLength(255),
                TextInput::make('duration')
                    ->required()
                    ->placeholder('e.g. 60 Mins')
                    ->maxLength(255),
                Select::make('intensity_level')
                    ->options([
                        'Moderate' => 'Moderate',
                        'High Intensity' => 'High Intensity',
                        'Very High' => 'Very High',
                        'All Levels' => 'All Levels',
                    ])
                    ->default('All Levels')
                    ->required(),
                Repeater::make('benefits')
                    ->simple(TextInput::make('benefit')->required())
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->image()
                    ->disk('public')
                    ->directory('programs')
                    ->columnSpanFull(),
                Toggle::make('is_visible')
                    ->default(true),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0),
            ]);
    }
}
