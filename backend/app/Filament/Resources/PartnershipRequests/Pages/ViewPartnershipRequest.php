<?php

namespace App\Filament\Resources\PartnershipRequests\Pages;

use App\Filament\Resources\PartnershipRequests\PartnershipRequestResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPartnershipRequest extends ViewRecord
{
    protected static string $resource = PartnershipRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
