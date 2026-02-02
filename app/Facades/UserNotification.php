<?php
namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
* @method static App\Models\Notification create(int $userId, string $title, string $message, string $type = 'info', string $link = null)
* @method static App\Models\Notification|null notify(string $title, string $message, string $type = 'info', string $link = null)
* @method static int notifyMultiple(array $userIds, string $title, string $message, string $type = 'info', string $link = null)
* @method static int notifyAll(string $title, string $message, string $type = 'info', string $link = null, string $role = null)
* @method static int getUnreadCount(int $userId = null)
* @method static int markAllAsRead(int $userId = null)
*
* @see \App\Services\NotificationService
*/
class UserNotification extends Facade
{
    /**
    * Get the registered name of the component.
    *
    * @return string
    */
    protected static function getFacadeAccessor()
    {
        return 'usernotification';
    }
}
