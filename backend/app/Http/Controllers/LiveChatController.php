<?php

namespace App\Http\Controllers;

use App\Models\LiveChat;
use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LiveChatController extends Controller
{
    // Start a new chat session
    public function startChat(Request $request)
    {
        $request->validate([
            'user_name' => 'nullable|string|max:255',
            'user_email' => 'nullable|email|max:255',
            'user_photo' => 'nullable|string',     
            'user_location' => 'nullable|string',   
            'browser_info' => 'nullable|string',    
        ]);
        
        $sessionId = Str::uuid()->toString();
        
        $chat = LiveChat::create([
            'session_id' => $sessionId,
            'user_name' => $request->user_name ?? 'Guest User',
            'user_email' => $request->user_email,
            'user_photo' => $request->user_photo,
            'user_location' => $request->user_location,
            'browser_info' => $request->browser_info,
            'status' => 'active',
            'started_at' => now(),
            'last_message_at' => now(),
        ]);

        // Create welcome message
        ChatMessage::create([
            'live_chat_id' => $chat->id,
            'sender' => 'admin',
            'message' => '✅ Connected to live chat! Our team has been notified and will respond shortly.',
            'is_read' => false,
        ]);
        
        // Send notifications
        $this->sendNewChatNotifications($chat);

        return response()->json([
            'status' => 'success',
            'session_id' => $chat->session_id,
            'chat_id' => $chat->id,
            'message' => 'Chat session started successfully'
        ], 201);
    }

    // Send a message
    public function sendMessage(Request $request)
    {
        try {
            $validated = $request->validate([
                'session_id' => 'required|string',
                'message' => 'required|string',
                'sender' => 'required|in:user,admin',
            ]);

            $chat = LiveChat::where('session_id', $validated['session_id'])->first();

            if (!$chat) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Chat session not found'
                ], 404);
            }

            $chatMessage = ChatMessage::create([
                'live_chat_id' => $chat->id,
                'sender' => $validated['sender'],
                'message' => $validated['message'],
                'is_read' => false,
            ]);

            $chat->update(['last_message_at' => now()]);

            return response()->json([
                'status' => 'success',
                'message' => 'Message sent successfully',
                'data' => [
                    'id' => $chatMessage->id,
                    'message' => $chatMessage->message,
                    'sender' => $chatMessage->sender,
                    'created_at' => $chatMessage->created_at,
                ]
            ], 201);
            
        } catch (\Exception $e) {
            Log::error('Send message error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // Get messages for a chat session
    public function getMessages($sessionId)
    {
        try {
            $chat = LiveChat::where('session_id', $sessionId)
                ->with(['messages' => function($query) {
                    $query->orderBy('created_at', 'asc');
                }])
                ->first();

            if (!$chat) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Chat session not found'
                ], 404);
            }

            // Format messages to ensure all fields are present
            $formattedMessages = $chat->messages->map(function($msg) {
                return [
                    'id' => $msg->id,
                    'message' => $msg->message,
                    'sender' => $msg->sender,
                    'created_at' => $msg->created_at,
                    'is_read' => $msg->is_read,
                ];
            });

            return response()->json([
                'status' => 'success',
                'messages' => $formattedMessages,
                'chat' => [
                    'id' => $chat->id,
                    'session_id' => $chat->session_id,
                    'user_name' => $chat->user_name,
                    'status' => $chat->status,
                ]
            ], 200);
            
        } catch (\Exception $e) {
            Log::error('Get messages error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // Close chat session
    public function closeChat($sessionId)
    {
        try {
            $chat = LiveChat::where('session_id', $sessionId)->first();

            if (!$chat) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Chat session not found'
                ], 404);
            }

            $chat->update(['status' => 'closed']);

            return response()->json([
                'status' => 'success',
                'message' => 'Chat session closed successfully'
            ], 200);
            
        } catch (\Exception $e) {
            Log::error('Close chat error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // Get all active chats (for admin panel)
    public function getActiveChats()
    {
        try {
            $chats = LiveChat::where('status', 'active')
                ->with(['messages' => function($query) {
                    $query->orderBy('created_at', 'desc')->limit(1);
                }])
                ->orderBy('last_message_at', 'desc')
                ->get();

            return response()->json([
                'status' => 'success',
                'chats' => $chats,
                'count' => $chats->count()
            ], 200);
            
        } catch (\Exception $e) {
            Log::error('Get active chats error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Send notifications when new chat starts
     */
    private function sendNewChatNotifications($chat)
    {
        try {
            if (env('TELEGRAM_BOT_TOKEN') && env('TELEGRAM_CHAT_ID')) {
                $this->sendTelegramNotification($chat);
            }
            
            if (env('WHATSAPP_NOTIFICATION_NUMBER') && env('CALLMEBOT_API_KEY')) {
                $this->sendWhatsAppNotification($chat);
            }
            
            if (env('ADMIN_NOTIFICATION_EMAIL')) {
                $this->sendEmailNotification($chat);
            }
        } catch (\Exception $e) {
            Log::error('Notification error: ' . $e->getMessage());
        }
    }

    /**
     * Send Telegram notification
     */
    private function sendTelegramNotification($chat)
    {
        try {
            $token = env('TELEGRAM_BOT_TOKEN');
            $chatId = env('TELEGRAM_CHAT_ID');
            
            $text = "🆕 *New Live Chat Started\\!*\n\n";
            $text .= "👤 User: " . $this->escapeMarkdownV2($chat->user_name) . "\n";
            
            if ($chat->user_email) {
                $text .= "📧 Email: " . $this->escapeMarkdownV2($chat->user_email) . "\n";
            }
            
            if ($chat->user_location) {
                $text .= "📍 Location: " . $this->escapeMarkdownV2($chat->user_location) . "\n";
            }
            
            if ($chat->browser_info) {
                $text .= "💻 Browser: " . $this->escapeMarkdownV2($chat->browser_info) . "\n";
            }
            
            $text .= "\n🔗 Check admin panel to respond\\!";
            
            Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => 'MarkdownV2'
            ]);
            
            Log::info('Telegram notification sent successfully');
        } catch (\Exception $e) {
            Log::error('Telegram notification failed: ' . $e->getMessage());
        }
    }

    /**
     * Helper to escape MarkdownV2 special characters
     */
    private function escapeMarkdownV2($text)
    {
        $specialChars = ['_', '*', '[', ']', '(', ')', '~', '`', '>', '#', '+', '-', '=', '|', '{', '}', '.', '!'];
        $escaped = ['\_', '\*', '\[', '\]', '\(', '\)', '\~', '\`', '\>', '\#', '\+', '\-', '\=', '\|', '\{', '\}', '\.', '\!'];
        return str_replace($specialChars, $escaped, $text);
    }

    /**
     * Send WhatsApp notification
     */
    private function sendWhatsAppNotification($chat)
    {
        try {
            $phone = env('WHATSAPP_NOTIFICATION_NUMBER');
            $apiKey = env('CALLMEBOT_API_KEY');
            
            $text = "🆕 New Chat: {$chat->user_name}";
            if ($chat->user_email) {
                $text .= "\n📧 {$chat->user_email}";
            }
            if ($chat->user_location) {
                $text .= "\n📍 {$chat->user_location}";
            }
            
            Http::get("https://api.callmebot.com/whatsapp.php", [
                'phone' => $phone,
                'text' => $text,
                'apikey' => $apiKey
            ]);
            
            Log::info('WhatsApp notification sent successfully');
        } catch (\Exception $e) {
            Log::error('WhatsApp notification failed: ' . $e->getMessage());
        }
    }

    /**
     * Send Email notification
     */
    private function sendEmailNotification($chat)
    {
        try {
            $emailsString = env('ADMIN_NOTIFICATION_EMAIL', 'karnnischal339@gmail.com');
            $emails = array_map('trim', explode(',', $emailsString));
            
            Log::info('Attempting to send email to: ' . implode(', ', $emails));
            
            $message = "🎉 New Live Chat Started!\n\n";
            $message .= "━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
            $message .= "👤 User: {$chat->user_name}\n";
            
            if ($chat->user_email) {
                $message .= "📧 Email: {$chat->user_email}\n";
            }
            if ($chat->user_location) {
                $message .= "📍 Location: {$chat->user_location}\n";
            }
            if ($chat->browser_info) {
                $message .= "💻 Browser: {$chat->browser_info}\n";
            }
            
            $message .= "🕐 Time: " . $chat->started_at->format('M j, Y g:i A') . "\n\n";
            $message .= "━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
            $message .= "🔗 Admin Panel: " . env('APP_URL') . "/admin/live-chats/{$chat->id}\n\n";
            $message .= "Please check your admin panel to respond.";
            
            Mail::raw($message, function ($m) use ($emails, $chat) {
                $m->to($emails)
                  ->subject("🆕 New Chat: {$chat->user_name}");
            });
            
            Log::info('Email notification sent successfully to: ' . implode(', ', $emails));
        } catch (\Exception $e) {
            Log::error('Email notification failed: ' . $e->getMessage());
        }
    }
}