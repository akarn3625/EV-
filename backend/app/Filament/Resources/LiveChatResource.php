<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LiveChatResource\Pages;
use App\Models\LiveChat;
use BackedEnum;
use Filament\Forms;
use Filament\Infolists;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class LiveChatResource extends Resource
{
    protected static ?string $model = LiveChat::class;

    protected static BackedEnum|string|null $navigationIcon =
        'heroicon-o-chat-bubble-left-right';

    protected static ?string $navigationLabel = 'Live Chats';

    protected static ?string $recordTitleAttribute = 'user_name';

    protected static ?int $navigationSort = 1;

    /* ---------------- NAVIGATION BADGE ---------------- */

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::where('status', 'active')
            ->whereHas('messages', function ($query) {
                $query->where('sender', 'user')->where('is_read', false);
            })
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    /* ---------------- FORM ---------------- */

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Forms\Components\TextInput::make('user_name')
                ->label('User Name')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('user_email')
                ->label('Email')
                ->email()
                ->maxLength(255),

            Forms\Components\Select::make('status')
                ->options([
                    'active' => 'Active',
                    'closed' => 'Closed',
                ])
                ->default('active')
                ->required(),
        ]);
    }

    /* ---------------- TABLE ---------------- */

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('user_photo')
                    ->label('Photo')
                    ->circular()
                    ->defaultImageUrl(url('/assets/images/white bg (1).svg'))
                    ->size(40),

                Tables\Columns\TextColumn::make('user_name')
                    ->label('User')
                    ->searchable()
                    ->sortable()
                    ->description(fn ($record) => $record->user_email ?? 'No email'),

                Tables\Columns\TextColumn::make('user_location')
                    ->label('Location')
                    ->icon('heroicon-m-map-pin')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('browser_info')
                    ->label('Device')
                    ->icon('heroicon-m-computer-desktop')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'active' => 'success',
                        'closed' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('messages_count')
                    ->label('Messages')
                    ->counts('messages')
                    ->badge(),

                Tables\Columns\TextColumn::make('started_at')
                    ->label('Started')
                    ->dateTime('M j, Y - g:i A')
                    ->sortable(),

                Tables\Columns\TextColumn::make('last_message_at')
                    ->label('Last Message')
                    ->dateTime('M j, Y - g:i A')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'closed' => 'Closed',
                    ]),
            ])
            ->recordUrl(fn (LiveChat $record): string => Pages\ViewLiveChat::getUrl(['record' => $record]))
            ->defaultSort('last_message_at', 'desc');
    }

    /* ---------------- INFOLIST ---------------- */

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Chat Session Info')
                ->columns(2)
                ->schema([
                    Infolists\Components\TextEntry::make('user_name')
                        ->label('User Name'),

                    Infolists\Components\TextEntry::make('user_email')
                        ->label('Email')
                        ->copyable(),

                    Infolists\Components\TextEntry::make('session_id')
                        ->label('Session ID')
                        ->copyable(),

                    Infolists\Components\TextEntry::make('status')
                        ->badge()
                        ->color(fn ($state) => $state === 'active' ? 'success' : 'danger'),

                    Infolists\Components\TextEntry::make('started_at')
                        ->label('Started At')
                        ->dateTime('M j, Y - g:i A'),

                    Infolists\Components\TextEntry::make('last_message_at')
                        ->label('Last Message')
                        ->dateTime('M j, Y - g:i A'),
                ]),
        ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListLiveChats::route('/'),
            'create' => Pages\CreateLiveChat::route('/create'),
            'view'   => Pages\ViewLiveChat::route('/{record}'),
            'edit'   => Pages\EditLiveChat::route('/{record}/edit'),
        ];
    }
}