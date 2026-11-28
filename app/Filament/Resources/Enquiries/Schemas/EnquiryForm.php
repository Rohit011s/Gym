<?php

namespace App\Filament\Resources\Enquiries\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EnquiryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->disabled(),
                TextInput::make('phone')
                    ->disabled(),
                TextInput::make('email')
                    ->disabled(),
                TextInput::make('type')
                    ->disabled(),
                TextInput::make('program')
                    ->disabled(),
                DatePicker::make('preferred_date')
                    ->disabled(),
                TextInput::make('preferred_time')
                    ->disabled(),
                Select::make('status')
                    ->options([
                        'new' => 'New Lead',
                        'contacted' => 'Contacted',
                        'scheduled' => 'Trial Scheduled',
                        'completed' => 'Joined / Converted',
                        'archived' => 'Archived / Unreachable',
                    ])
                    ->required(),
                Textarea::make('message')
                    ->disabled()
                    ->columnSpanFull(),
                Textarea::make('notes')
                    ->label('Internal Follow-up Notes')
                    ->placeholder('Add callback notes, scheduled trial slot details, member feedback...')
                    ->columnSpanFull(),
            ]);
    }
}
