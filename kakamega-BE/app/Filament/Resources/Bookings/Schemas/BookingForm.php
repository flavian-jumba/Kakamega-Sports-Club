<?php

namespace App\Filament\Resources\Bookings\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class BookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('training_session_id')
                    ->relationship('trainingSession', 'title')
                    ->searchable()
                    ->preload(),
                Select::make('event_id')
                    ->relationship('event', 'title')
                    ->searchable()
                    ->preload(),
                Select::make('tournament_id')
                    ->relationship('tournament', 'title')
                    ->searchable()
                    ->preload(),
                DatePicker::make('date')
                    ->required()
                    ->native(false),
                TimePicker::make('time')
                    ->required()
                    ->seconds(false),
                Select::make('payment_status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'failed' => 'Failed'
                    ])
                    ->default('pending')
                    ->required(),
                TextInput::make('payment_reference')
                    ->maxLength(255),
                Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'cancelled' => 'Cancelled'
                    ])
                    ->default('pending')
                    ->required(),
            ]);
    }
}
