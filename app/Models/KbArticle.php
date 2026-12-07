<?php

namespace App\Models;

use App\Services\KbArticleCodeGenerator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class KbArticle extends Model
{
    protected $table = 'kb_articles';

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PENDING = 'pending_approval';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_ARCHIVED = 'archived';

    protected $fillable = [
        'code',
        'category_id',
        'title',
        'title_en_search',
        'description',
        'symptoms',
        'steps',
        'escalation',
        'approved_reply',
        'internal_notes',
        'responsible_dept',
        'status',
        'featured',
        'customer_safe',
        'must_read',
        'related_codes',
        'published_at',
        'created_by',
        'updated_by',
    ];

    protected static function booted(): void
    {
        static::creating(function (KbArticle $article): void {
            if (filled($article->code) || blank($article->category_id)) {
                return;
            }

            $article->code = app(KbArticleCodeGenerator::class)->nextForCategoryId((int) $article->category_id);
        });
    }

    protected function casts(): array
    {
        return [
            'steps' => 'array',
            'escalation' => 'array',
            'related_codes' => 'array',
            'featured' => 'boolean',
            'customer_safe' => 'boolean',
            'must_read' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(KbCategory::class, 'category_id');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(KbArticleVersion::class, 'article_id');
    }

    public function decisionTree(): HasOne
    {
        return $this->hasOne(KbDecisionTree::class, 'article_id');
    }

    public function replyTemplates(): HasMany
    {
        return $this->hasMany(KbReplyTemplate::class, 'article_id');
    }

    public function feedback(): HasMany
    {
        return $this->hasMany(KbArticleFeedback::class, 'article_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    public function toVersionSnapshot(): array
    {
        return $this->only([
            'code',
            'category_id',
            'title',
            'title_en_search',
            'description',
            'symptoms',
            'steps',
            'escalation',
            'approved_reply',
            'internal_notes',
            'responsible_dept',
            'status',
            'featured',
            'customer_safe',
            'must_read',
            'related_codes',
            'published_at',
        ]);
    }

    public function customerSafePayload(): array
    {
        return [
            'code' => $this->code,
            'title' => $this->title,
            'description' => $this->description,
            'approved_reply' => $this->approved_reply,
            'category' => $this->category?->name,
        ];
    }
}
