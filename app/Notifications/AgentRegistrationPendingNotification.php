<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AgentRegistrationPendingNotification extends Notification
{
    use Queueable;

    public function __construct(public User $registrant) {}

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
            'title' => 'طلب تسجيل موظف جديد',
            'body' => $this->registrant->name.' — '.$this->registrant->email,
            'user_id' => $this->registrant->id,
        ];
    }
}
