<?php

namespace App\Filament\Resources\GymSettings\Schemas;

use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class GymSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Gym Identity & Story')
                    ->columns(2)
                    ->schema([
                        TextInput::make('business_name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('tagline')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('story')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                Section::make('Contact & Location Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('address')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('location_url')
                            ->label('Google Maps Location URL')
                            ->maxLength(255),
                        TextInput::make('phone')
                            ->required()
                            ->tel()
                            ->maxLength(50),
                        TextInput::make('whatsapp')
                            ->required()
                            ->tel()
                            ->maxLength(50),
                        TextInput::make('email')
                            ->required()
                            ->email()
                            ->maxLength(255),
                    ]),

                Section::make('Operating Hours')
                    ->schema([
                        KeyValue::make('hours')
                            ->keyLabel('Days / Schedule')
                            ->valueLabel('Opening Hours'),
                    ]),

                Section::make('Hero Section & Primary CTA')
                    ->columns(2)
                    ->schema([
                        TextInput::make('hero_title')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('hero_cta_text')
                            ->required()
                            ->default('Request a Free Trial'),
                        Textarea::make('hero_subtitle')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Feature & Section Toggles')
                    ->columns(3)
                    ->schema([
                        Toggle::make('show_class_schedule')
                            ->label('Enable Class Schedule Page')
                            ->helperText('Only show if genuine timetable is available'),
                        Toggle::make('show_testimonials')
                            ->label('Show Member Testimonials')
                            ->default(true),
                        Toggle::make('show_pricing')
                            ->label('Display Public Pricing')
                            ->default(true),
                    ]),

                Section::make('Search Engine Optimization (SEO)')
                    ->columns(1)
                    ->schema([
                        TextInput::make('meta_title')
                            ->maxLength(255),
                        Textarea::make('meta_description')
                            ->rows(2)
                            ->maxLength(255),
                    ]),
            ]);
    }
}
