<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LiveChat extends Model
{
    protected $fillable = [
        'session_id',
        'user_name',
        'user_email',
        'user_photo',      
        'user_location',   
        'browser_info',    
        'status',
        'started_at',
        'last_message_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'last_message_at' => 'datetime',
    ];

    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class);
    }

    public function unreadMessages()
    {
        return $this->messages()->where('sender', 'user')->where('is_read', false);
    }
}