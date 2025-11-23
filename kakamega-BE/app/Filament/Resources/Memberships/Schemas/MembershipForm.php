<?php

namespace App\Filament\Resources\Memberships\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Schema;

class MembershipForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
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
                Repeater::make('benefits')
                    ->schema([
                        TextInput::make('benefit')
                            ->label('Benefit')
                            ->required()
                    ])
                    ->simple(
                        TextInput::make('benefit')
                    )
                    ->required()
                    ->columnSpanFull()
                    ->defaultItems(1),
                Select::make('status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive'
                    ])
                    ->default('active')
                    ->required(),
            ]);
    }
}
