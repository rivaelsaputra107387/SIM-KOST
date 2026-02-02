<?php

namespace App\Listeners;

use App\Events\SystemNotificationEvent;
use App\Services\NotificationService;

class CreateSystemNotification
{
    protected $notificationService;

    /**
     * Create the event listener.
     */
    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Handle the event.
     */
    public function handle(SystemNotificationEvent $event): void
    {
        $this->notificationService->create(
            $event->userId,
            $event->title,
            $event->message,
            $event->type,
            $event->link
        );
    }
}
