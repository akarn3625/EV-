<?php

namespace App\Filament\Resources\LiveChats\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class LiveChatInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('session_id'),
                TextEntry::make('user_name')
                    ->placeholder('-'),
                TextEntry::make('user_email')
                    ->placeholder('-'),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('started_at')
                    ->dateTime(),
                TextEntry::make('last_message_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
