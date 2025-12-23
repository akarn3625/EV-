<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PartnershipController;
use App\Http\Controllers\LiveChatController;

// GET - View partnership form/info
Route::get('/partner-request', [PartnershipController::class, 'create']);

// POST - Submit partnership request
Route::post('/partner-request', [PartnershipController::class, 'store']);

// Live Chat Routes
Route::prefix('live-chat')->group(function () {
    // Start new chat session
    Route::post('/start', [LiveChatController::class, 'startChat']);
    
    // Send message (keep your existing route name)
    Route::post('/send-message', [LiveChatController::class, 'sendMessage']);
    
    // Alternative route for consistency
    Route::post('/send', [LiveChatController::class, 'sendMessage']);
    
    // Get messages for a session
    Route::get('/messages/{sessionId}', [LiveChatController::class, 'getMessages']);
    
    // Close chat session
    Route::post('/close/{sessionId}', [LiveChatController::class, 'closeChat']);
    
    // Get all active chats (for admin)
    Route::get('/active-chats', [LiveChatController::class, 'getActiveChats']);
});