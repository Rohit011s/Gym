<?php

namespace App\Filament\Resources\Trainers\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TrainerForm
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
                TextInput::make('job_title')
                    ->required()
                    ->maxLength(255),
                TextInput::make('experience_years')
                    ->numeric()
                    ->default(5)
                    ->suffix('years'),
                Textarea::make('bio')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),
                Repeater::make('credentials')
                    ->label('Verified Certifications')
                    ->simple(TextInput::make('credential')->required())
                    ->columnSpanFull(),
                Repeater::make('specializations')
                    ->label('Specializations')
                    ->simple(TextInput::make('specialization')->required())
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->image()
                    ->disk('public')
                    ->directory('trainers')
                    ->columnSpanFull(),
                Toggle::make('is_visible')
                    ->default(true),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0),
            ]);
    }
}
