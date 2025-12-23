<?php

namespace App\Filament\Resources\LiveChatResource\Pages;

use App\Filament\Resources\LiveChatResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use App\Models\ChatMessage;
use Filament\Notifications\Notification;

class ViewLiveChat extends ViewRecord
{
    protected static string $resource = LiveChatResource::class;

    protected string $view = 'filament.resources.live-chat-resource.pages.view-live-chat';

    public string $messageText = '';

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('close_chat')
                ->label('Close Chat')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->action(fn () => $this->record->update(['status' => 'closed']))
                ->requiresConfirmation()
                ->visible(fn () => $this->record->status === 'active'),

            Actions\Action::make('reopen_chat')
                ->label('Reopen Chat')
                ->icon('heroicon-o-arrow-path')
                ->color('success')
                ->action(fn () => $this->record->update(['status' => 'active']))
                ->requiresConfirmation()
                ->visible(fn () => $this->record->status === 'closed'),

            Actions\EditAction::make(),
        ];
    }

    public function sendMessage(): void
    {
        if (trim($this->messageText) === '') {
            return;
        }

        ChatMessage::create([
            'live_chat_id' => $this->record->id,
            'sender' => 'admin',
            'message' => $this->messageText,
            'is_read' => false,
        ]);

        $this->record->update(['last_message_at' => now()]);

        // Mark user messages as read
        $this->record->messages()
            ->where('sender', 'user')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        // Clear the input
        $this->messageText = '';

        // Dispatch event for auto-scroll
        $this->dispatch('message-sent');

        Notification::make()
            ->title('Message sent!')
            ->success()
            ->send();
    }
}