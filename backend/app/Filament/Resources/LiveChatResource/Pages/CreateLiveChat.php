<?php

namespace App\Filament\Resources\LiveChatResource\Pages;

use App\Filament\Resources\LiveChatResource; // ✅ Import from Resources, NOT from LiveChatResource\LiveChatResource
use Filament\Resources\Pages\CreateRecord;

class CreateLiveChat extends CreateRecord
{
    protected static string $resource = LiveChatResource::class;
}