<?php

namespace App\Filament\Resources\PartnershipRequests;

use App\Filament\Resources\PartnershipRequests\Pages\CreatePartnershipRequest;
use App\Filament\Resources\PartnershipRequests\Pages\EditPartnershipRequest;
use App\Filament\Resources\PartnershipRequests\Pages\ListPartnershipRequests;
use App\Filament\Resources\PartnershipRequests\Pages\ViewPartnershipRequest;
use App\Filament\Resources\PartnershipRequests\Schemas\PartnershipRequestForm;
use App\Filament\Resources\PartnershipRequests\Schemas\PartnershipRequestInfolist;
use App\Filament\Resources\PartnershipRequests\Tables\PartnershipRequestsTable;
use App\Models\PartnershipRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PartnershipRequestResource extends Resource
{
    protected static ?string $model = PartnershipRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'full_name';

    public static function form(Schema $schema): Schema
    {
        return PartnershipRequestForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PartnershipRequestInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PartnershipRequestsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPartnershipRequests::route('/'),
            'create' => CreatePartnershipRequest::route('/create'),
            'view' => ViewPartnershipRequest::route('/{record}'),
            'edit' => EditPartnershipRequest::route('/{record}/edit'),
        ];
    }
}
