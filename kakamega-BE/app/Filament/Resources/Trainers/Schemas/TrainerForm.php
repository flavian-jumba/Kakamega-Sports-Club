<?php

namespace App\Filament\Resources\Trainers\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TrainerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('sport_type')
                    ->required(),
                Textarea::make('bio')
                    ->columnSpanFull(),
                TextInput::make('phone')
                    ->tel()
                    ->required(),
                FileUpload::make('image')
                    ->image(),
                TextInput::make('experience_years')
                    ->required()
                    ->numeric(),
            ]);
    }
}
