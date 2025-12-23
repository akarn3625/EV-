<?php

namespace App\Filament\Resources\LiveChatResource\Pages;

use App\Filament\Resources\LiveChatResource; // ✅ Import from Resources
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLiveChats extends ListRecords
{
    protected static string $resource = LiveChatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}