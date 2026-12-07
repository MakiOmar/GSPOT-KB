<?php

namespace App\Services;

use App\Models\KbArticle;
use App\Models\User;
use App\Notifications\KbArticlePublishedNotification;
use Illuminate\Support\Facades\Notification;

class KbPublishNotifier
{
    public function notifyManagers(KbArticle $article): void
    {
        $recipients = User::role(['admin', 'manager', 'team_leader'])->get();

        if ($recipients->isEmpty()) {
            return;
        }

        Notification::send($recipients, new KbArticlePublishedNotification($article));
    }
}
