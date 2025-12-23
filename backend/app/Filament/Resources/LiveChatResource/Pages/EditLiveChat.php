<?php

namespace App\Filament\Resources\LiveChatResource\Pages;

use App\Filament\Resources\LiveChatResource; // ✅ Import from Resources
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditLiveChat extends EditRecord
{
    protected static string $resource = LiveChatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}