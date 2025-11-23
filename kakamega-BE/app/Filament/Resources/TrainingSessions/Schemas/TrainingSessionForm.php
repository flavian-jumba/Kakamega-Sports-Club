<?php

namespace App\Filament\Resources\TrainingSessions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\KeyValue;
use Filament\Schemas\Schema;

class TrainingSessionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('sport_type')
                    ->required()
                    ->maxLength(255),
                Select::make('trainer_id')
                    ->relationship('trainer', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('$')
                    ->minValue(0),
                TextInput::make('duration')
                    ->required()
                    ->numeric()
                    ->suffix('minutes')
                    ->minValue(1),
                KeyValue::make('schedule')
                    ->columnSpanFull(),
                Select::make('status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                        'full' => 'Full'
                    ])
                    ->default('active')
                    ->required(),
            ]);
    }
}
