<x-filament-panels::page>
    <style>
        .chat-container {
            display: flex;
            flex-direction: column;
            height: 600px;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .chat-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            color: white;
        }

        .chat-header h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
        }

        .chat-header p {
            margin: 5px 0 0 0;
            font-size: 14px;
            opacity: 0.9;
        }

        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            background: #f8f9fa;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .message {
            display: flex;
            gap: 12px;
            max-width: 75%;
            animation: messageSlideIn 0.3s ease;
        }

        @keyframes messageSlideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message.user-message {
            align-self: flex-start;
        }

        .message.admin-message {
            align-self: flex-end;
            flex-direction: row-reverse;
        }

        .message-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-weight: 600;
            font-size: 14px;
            color: white;
        }

        .user-message .message-avatar {
            background: linear-gradient(135deg, #667eea, #764ba2);
        }

        .admin-message .message-avatar {
            background: linear-gradient(135deg, #f093fb, #f5576c);
        }

        .message-content {
            flex: 1;
        }

        .message-bubble {
            padding: 12px 16px;
            border-radius: 18px;
            word-wrap: break-word;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .user-message .message-bubble {
            background: white;
            color: #333;
            border-bottom-left-radius: 4px;
        }

        .admin-message .message-bubble {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-bottom-right-radius: 4px;
            text-align: right;
        }

        .message-time {
            font-size: 11px;
            color: #999;
            margin-top: 4px;
            padding: 0 4px;
        }

        .admin-message .message-time {
            text-align: right;
            color: rgba(255, 255, 255, 0.8);
        }

        .chat-input-container {
            padding: 20px;
            background: white;
            border-top: 1px solid #e5e7eb;
        }

        .chat-input-form {
            display: flex;
            gap: 12px;
            align-items: flex-end;
        }

        .chat-input {
            flex: 1;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 24px;
            font-size: 14px;
            resize: none;
            max-height: 120px;
            font-family: inherit;
            color: #333; /* Add this line - dark text color */
            background-color: #ffffff; /* Ensure white background */
        }

        .chat-input:focus {
            outline: none;
            border-color: #667eea;
        }

        .chat-input::placeholder {
            color: #9ca3af; /* Optional: lighter color for placeholder */
        }

        .send-button {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.2s;
            flex-shrink: 0;
        }

        .send-button:hover {
            transform: scale(1.05);
        }

        .send-button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .send-button svg {
            width: 20px;
            height: 20px;
        }

        .chat-status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 8px;
        }

        .chat-status-badge.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .chat-status-badge.closed {
            background: rgba(255, 0, 0, 0.2);
            color: white;
        }

        .no-messages {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        .no-messages svg {
            width: 64px;
            height: 64px;
            margin-bottom: 16px;
            opacity: 0.3;
        }
    </style>

    {{-- Chat Session Info --}}
    {{ $this->infolist }}

    {{-- Chat Interface --}}
    <div class="chat-container" style="margin-top: 24px;" wire:poll.3s>
        {{-- Chat Header --}}
        <div class="chat-header">
            <h3>💬 Chat with {{ $this->record->user_name }}</h3>
            <p>{{ $this->record->user_email ?? 'No email provided' }}</p>
            <span class="chat-status-badge {{ $this->record->status }}">
                {{ $this->record->status === 'active' ? '🟢 Active' : '🔴 Closed' }}
            </span>
        </div>

        {{-- Chat Messages --}}
        <div class="chat-messages" 
            id="chatMessages" 
            x-data="{ 
                messageCount: {{ $this->record->messages()->count() }},
                scrollToBottom() { 
                    this.$nextTick(() => {
                        this.$el.scrollTop = this.$el.scrollHeight;
                    });
                } 
            }" 
            x-init="scrollToBottom(); 
                    setInterval(() => { 
                        let currentCount = document.querySelectorAll('.message').length;
                        if (currentCount !== this.messageCount) {
                            this.messageCount = currentCount;
                            scrollToBottom();
                        }
                    }, 1000);"
            wire:poll.3s>
            @forelse($this->record->messages()->orderBy('created_at', 'asc')->get() as $message)
                <div class="message {{ $message->sender }}-message">
                    <div class="message-avatar">
                        {{ $message->sender === 'user' ? strtoupper(substr($this->record->user_name, 0, 1)) : 'A' }}
                    </div>
                    <div class="message-content">
                        <div class="message-bubble">
                            {{ $message->message }}
                        </div>
                        <div class="message-time">
                            {{ $message->created_at->format('g:i A') }}
                        </div>
                    </div>
                </div>
            @empty
                <div class="no-messages">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                    <p>No messages yet. Start the conversation!</p>
                </div>
            @endforelse
        </div>

        {{-- Chat Input --}}
        @if($this->record->status === 'active')
            <div class="chat-input-container">
                <form wire:submit.prevent="sendMessage" class="chat-input-form">
                    <textarea 
                        wire:model="messageText"
                        class="chat-input" 
                        placeholder="Type your message..."
                        rows="1"
                        x-data
                        @keydown.enter.prevent="if(!$event.shiftKey) { $wire.sendMessage(); $event.target.value = ''; }"
                    ></textarea>
                    <button type="submit" class="send-button" wire:loading.attr="disabled">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                    </button>
                </form>
            </div>
        @else
            <div class="chat-input-container" style="text-align: center; color: #999;">
                <p>This chat has been closed. Reopen it to send messages.</p>
            </div>
        @endif
    </div>

    @script
    <script>
        // Auto-scroll function
        function scrollChatToBottom() {
            const chatMessages = document.getElementById('chatMessages');
            if (chatMessages) {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
        }

        // Auto-scroll on message sent
        $wire.on('message-sent', () => {
            setTimeout(scrollChatToBottom, 150);
        });

        // Monitor for DOM changes (new messages)
        const chatMessages = document.getElementById('chatMessages');
        if (chatMessages) {
            const observer = new MutationObserver(() => {
                setTimeout(scrollChatToBottom, 100);
            });
            
            observer.observe(chatMessages, {
                childList: true,
                subtree: true
            });
        }
    </script>
    @endscript
</x-filament-panels::page>