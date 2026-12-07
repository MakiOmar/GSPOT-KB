<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KbAiConversation extends Model
{
    protected $table = 'kb_ai_conversations';

    protected $fillable = [
        'user_id',
        'audience',
        'title',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(KbAiMessage::class, 'conversation_id');
    }
}
