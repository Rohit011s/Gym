<?php

namespace App\Filament\Resources\GalleryImages\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class GalleryImageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->maxLength(255),
                Select::make('category')
                    ->options([
                        'Strength Zone' => 'Strength Zone',
                        'Conditioning' => 'Conditioning',
                        'Recovery Suite' => 'Recovery Suite',
                        'Coaching' => 'Coaching',
                    ])
                    ->required(),
                TextInput::make('alt_text')
                    ->required()
                    ->maxLength(255),
                TextInput::make('consent_note')
                    ->label('Photo Rights & Member Consent Note')
                    ->placeholder('e.g. Photo rights confirmed, member consent filed')
                    ->maxLength(255),
                FileUpload::make('image_path')
                    ->label('Photograph (JPEG, PNG, WebP)')
                    ->image()
                    ->disk('public')
                    ->directory('gallery')
                    ->required()
                    ->columnSpanFull(),
                Toggle::make('is_approved')
                    ->label('Approved for Public Display')
                    ->default(true),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0),
            ]);
    }
}
