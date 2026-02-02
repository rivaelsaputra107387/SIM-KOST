<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\ChatbotNotification;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class NotificationService
{
    /**
     * Membuat notifikasi untuk user tertentu
     *
     * @param int $userId
     * @param string $title
     * @param string $message
     * @param string $type
     * @param string|null $link
     * @return Notification
     */
    public function create($userId, $title, $message, $type = 'info', $link = null)
    {
        return Notification::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'link' => $link,
            'is_read' => false,
        ]);
    }

    /**
     * Membuat notifikasi untuk user yang sedang login
     *
     * @param string $title
     * @param string $message
     * @param string $type
     * @param string|null $link
     * @return Notification|null
     */
    public function notify($title, $message, $type = 'info', $link = null)
    {
        if (Auth::check()) {
            return $this->create(Auth::id(), $title, $message, $type, $link);
        }

        return null;
    }

    /**
     * Membuat notifikasi untuk beberapa user sekaligus
     *
     * @param array $userIds
     * @param string $title
     * @param string $message
     * @param string $type
     * @param string|null $link
     * @return int
     */
    public function notifyMultiple(array $userIds, $title, $message, $type = 'info', $link = null)
    {
        $count = 0;

        foreach ($userIds as $userId) {
            $this->create($userId, $title, $message, $type, $link);
            $count++;
        }

        return $count;
    }

    /**
     * Membuat notifikasi untuk semua user atau user dengan role tertentu
     *
     * @param string $title
     * @param string $message
     * @param string $type
     * @param string|null $link
     * @param string|null $role
     * @return int
     */
    public function notifyAll($title, $message, $type = 'info', $link = null, $role = null)
    {
        $query = User::query();

        if ($role) {
            $query->where('role', $role);
        }

        $users = $query->get();
        $count = 0;

        foreach ($users as $user) {
            $this->create($user->id, $title, $message, $type, $link);
            $count++;
        }

        return $count;
    }

    /**
     * Mendapatkan jumlah notifikasi yang belum dibaca untuk user tertentu
     *
     * @param int|null $userId
     * @return int
     */
    public function getUnreadCount($userId = null)
    {
        $userId = $userId ?? Auth::id();

        if (!$userId) {
            return 0;
        }

        return Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->count();
    }

    /**
     * Menandai semua notifikasi user sebagai sudah dibaca
     *
     * @param int|null $userId
     * @return int
     */
    public function markAllAsRead($userId = null)
    {
        $userId = $userId ?? Auth::id();

        if (!$userId) {
            return 0;
        }

        return Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }

    /**
     * Membuat notifikasi chatbot (WhatsApp)
     *
     * @param int $bookingId
     * @param string $phoneNumber
     * @param string $message
     * @param string $messageType
     * @return ChatbotNotification
     */
    public function sendChatbotNotification($bookingId, $phoneNumber, $message, $messageType = 'booking_reminder')
    {
        return ChatbotNotification::create([
            'booking_id' => $bookingId,
            'phone_number' => $phoneNumber,
            'message' => $message,
            'message_type' => $messageType,
            'status' => 'pending',
            'retry_count' => 0,
        ]);
    }
}
