<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                TextInput::make('type')
                    ->required()
                    ->maxLength(255),
                DatePicker::make('date')
                    ->required()
                    ->native(false)
                    ->minDate(now()),
                TimePicker::make('time')
                    ->required()
                    ->seconds(false),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->image()
                    ->columnSpanFull(),
                TextInput::make('fee')
                    ->required()
                    ->numeric()
                    ->prefix('$')
                    ->default(0)
                    ->minValue(0),
                TextInput::make('capacity')
                    ->required()
                    ->numeric()
                    ->minValue(1),
            ]);
    }
}
