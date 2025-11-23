<?php

namespace App\Filament\Resources\Transactions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class TransactionForm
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
                TextInput::make('amount')
                    ->required()
                    ->numeric()
                    ->prefix('$')
                    ->minValue(0),
                Select::make('method')
                    ->options([
                        'card' => 'Card',
                        'cash' => 'Cash',
                        'mobile_money' => 'Mobile Money',
                        'bank_transfer' => 'Bank Transfer'
                    ])
                    ->required(),
                TextInput::make('reference')
                    ->maxLength(255),
                Select::make('type')
                    ->options([
                        'payment' => 'Payment',
                        'refund' => 'Refund',
                        'subscription' => 'Subscription',
                        'booking' => 'Booking'
                    ])
                    ->required(),
                Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'completed' => 'Completed',
                        'failed' => 'Failed',
                        'cancelled' => 'Cancelled'
                    ])
                    ->default('pending')
                    ->required(),
            ]);
    }
}
