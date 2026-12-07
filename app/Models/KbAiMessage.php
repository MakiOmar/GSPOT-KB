<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KbAiMessage extends Model
{
    protected $table = 'kb_ai_messages';

    protected $fillable = [
        'conversation_id',
        'role',
        'content',
        'citations',
        'retrieved_codes',
    ];

    protected function casts(): array
    {
        return [
            'citations' => 'array',
            'retrieved_codes' => 'array',
        ];
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(KbAiConversation::class, 'conversation_id');
    }
}
