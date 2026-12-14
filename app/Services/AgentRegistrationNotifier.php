<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\AgentRegistrationPendingNotification;
use Illuminate\Support\Facades\Notification;

class AgentRegistrationNotifier
{
    public function notifyAdmins(User $registrant): void
    {
        $recipients = User::role('admin')
            ->where('approval_status', User::APPROVAL_APPROVED)
            ->whereKeyNot($registrant->getKey())
            ->get();

        if ($recipients->isEmpty()) {
            return;
        }

        Notification::send($recipients, new AgentRegistrationPendingNotification($registrant));
    }
}
