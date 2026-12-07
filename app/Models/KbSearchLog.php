<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KbSearchLog extends Model
{
    protected $table = 'kb_search_logs';

    protected $fillable = [
        'user_id',
        'query',
        'hit_count',
        'top_article_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function topArticle(): BelongsTo
    {
        return $this->belongsTo(KbArticle::class, 'top_article_id');
    }
}
