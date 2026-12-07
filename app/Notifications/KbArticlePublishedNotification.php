<?php

namespace App\Notifications;

use App\Models\KbArticle;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class KbArticlePublishedNotification extends Notification
{
    use Queueable;

    public function __construct(public KbArticle $article) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'تم نشر مقال في قاعدة المعرفة',
            'body' => $this->article->code.' — '.$this->article->title,
            'article_code' => $this->article->code,
            'article_id' => $this->article->id,
        ];
    }
}
