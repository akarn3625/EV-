<?php

namespace App\Filament\Resources\LiveChats\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class LiveChatForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('session_id')
                    ->required(),
                TextInput::make('user_name')
                    ->default(null),
                TextInput::make('user_email')
                    ->email()
                    ->default(null),
                Select::make('status')
                    ->options(['active' => 'Active', 'closed' => 'Closed'])
                    ->default('active')
                    ->required(),
                DateTimePicker::make('started_at')
                    ->required(),
                DateTimePicker::make('last_message_at'),
            ]);
    }
}
