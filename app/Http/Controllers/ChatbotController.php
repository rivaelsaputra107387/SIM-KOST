<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ChatbotNotification;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatbotController extends Controller
{
    protected $whatsappService;

    public function __construct(WhatsAppService $whatsappService)
    {
        $this->whatsappService = $whatsappService;
    }

    /**
     * Admin - Lihat semua chatbot notifications
     */
    public function adminIndex(Request $request)
    {
        $query = ChatbotNotification::with(['booking.user', 'booking.property'])
            ->orderBy('created_at', 'desc');

        // Filter berdasarkan status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan message type
        if ($request->has('message_type') && $request->message_type != '') {
            $query->where('message_type', $request->message_type);
        }

        // Search berdasarkan nama user atau property
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('booking.user', function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%");
            })->orWhereHas('booking.property', function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%");
            });
        }

        $notifications = $query->paginate(15);

        return view('admin.chatbot.index', compact('notifications'));
    }

    /**
     * User - Lihat chatbot notifications milik user
     */
   /**
     * User - Lihat chatbot notifications milik user (hanya yang berhasil dikirim)
     */
    public function userIndex()
    {
        $userId = Auth::id();

        // Get sent notifications only
        $sentNotifications = ChatbotNotification::with(['booking.property'])
            ->whereHas('booking', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->where('status', 'sent')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('user.chatbot.index', ['notifications' => $sentNotifications]);
    }

    /**
     * Test kirim pesan WhatsApp
     */
    public function testMessage(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'message' => 'required|string',
        ]);

        $result = $this->whatsappService->sendMessage(
            $request->phone,
            $request->message
        );

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => 'Pesan berhasil dikirim!',
                'data' => $result['response']
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim pesan: ' . ($result['error'] ?? 'Unknown error')
            ], 400);
        }
    }

    /**
     * Process semua pending notifications
     */
    public function processPending()
    {
        $results = $this->whatsappService->processPendingNotifications();

        return response()->json([
            'success' => true,
            'message' => 'Notifications berhasil diproses',
            'data' => $results
        ]);
    }

    /**
     * Send booking reminder manual
     */
    public function sendBookingReminder(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id'
        ]);

        $booking = Booking::with(['user.profile', 'property'])->find($request->booking_id);

        if (!$booking->user->profile || !$booking->user->profile->phone_number) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak memiliki nomor telepon'
            ], 400);
        }

        $notification = $this->whatsappService->sendImmediateNotification($booking, 'booking_reminder');

        if ($notification) {
            return response()->json([
                'success' => true,
                'message' => 'Booking reminder berhasil dikirim!',
                'data' => $notification
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim booking reminder'
            ], 400);
        }
    }

    /**
     * Send booking confirmed notification
     */
    public function sendBookingConfirmed(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id'
        ]);

        $booking = Booking::with(['user.profile', 'property'])->find($request->booking_id);

        if (!$booking->user->profile || !$booking->user->profile->phone_number) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak memiliki nomor telepon'
            ], 400);
        }

        $notification = $this->whatsappService->sendImmediateNotification($booking, 'booking_confirmed');

        if ($notification) {
            return response()->json([
                'success' => true,
                'message' => 'Booking confirmed notification berhasil dikirim!',
                'data' => $notification
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim booking confirmed notification'
            ], 400);
        }
    }

    /**
     * Resend failed notification
     */
    public function resendNotification(Request $request)
    {
        $request->validate([
            'notification_id' => 'required|exists:chatbot_notifications,id'
        ]);

        $notification = ChatbotNotification::with(['booking.user.profile', 'booking.property'])
            ->find($request->notification_id);

        if ($notification->status === 'sent') {
            return response()->json([
                'success' => false,
                'message' => 'Notification sudah berhasil dikirim sebelumnya'
            ], 400);
        }

        $result = $this->whatsappService->sendMessage(
            $notification->phone_number,
            $notification->message
        );

        if ($result['success']) {
            $notification->markAsSent($result['response']);

            return response()->json([
                'success' => true,
                'message' => 'Notification berhasil dikirim ulang!'
            ]);
        } else {
            $notification->markAsFailed($result['response'] ?? $result['error'] ?? null);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim ulang notification'
            ], 400);
        }
    }

    /**
     * Get chatbot statistics for admin dashboard
     */
    public function getStats()
    {
        $stats = [
            'total_notifications' => ChatbotNotification::count(),
            'pending_notifications' => ChatbotNotification::where('status', 'pending')->count(),
            'sent_notifications' => ChatbotNotification::where('status', 'sent')->count(),
            'failed_notifications' => ChatbotNotification::where('status', 'failed')->count(),
            'notifications_today' => ChatbotNotification::whereDate('created_at', today())->count(),
        ];

        return response()->json($stats);
    }

    /**
     * Delete notification (admin only)
     */
    public function deleteNotification($id)
    {
        $notification = ChatbotNotification::findOrFail($id);
        $notification->delete();

        return redirect()->back()->with('success', 'Notification berhasil dihapus!');
    }


    // Tambahkan method ini ke ChatbotController.php yang sudah ada

    /**
     * Generate WhatsApp link untuk mengirim pesan manual
     */
    public function generateManualWhatsAppLink(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id'
        ]);

        $booking = Booking::with(['user.profile', 'property'])->find($request->booking_id);

        // Cek apakah user punya nomor telepon
        if (!$booking->user->profile || !$booking->user->profile->phone_number) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak memiliki nomor telepon'
            ], 400);
        }

        $phoneNumber = $booking->user->profile->phone_number;

        // Pastikan format nomor dimulai dengan 62 (Indonesia)
        if (substr($phoneNumber, 0, 1) == '0') {
            $phoneNumber = '62' . substr($phoneNumber, 1);
        } elseif (substr($phoneNumber, 0, 2) != '62') {
            $phoneNumber = '62' . $phoneNumber;
        }

        // Template pesan default
        $message = $this->generateBookingMessage($booking);

        // Generate WhatsApp Web URL
        $whatsappUrl = "https://web.whatsapp.com/send?phone={$phoneNumber}&text=" . urlencode($message);

        return response()->json([
            'success' => true,
            'whatsapp_url' => $whatsappUrl,
            'phone_number' => $phoneNumber,
            'message' => $message
        ]);
    }

    /**
     * Generate pesan booking untuk WhatsApp manual
     */
    /**
     * Generate pesan pengingat booking hampir habis untuk WhatsApp
     */
    private function generateBookingMessage($booking)
    {
        $daysLeft = \Carbon\Carbon::now()->startOfDay()
            ->diffInDays(\Carbon\Carbon::parse($booking->end_date)->startOfDay(), false);

        // Link lokal pura-pura
        $linkApk = 'http://localhost:8000/myapp.apk';

        $message = "🏠 *Pengingat Booking Kontrakan*\n\n";
        $message .= "Halo {$booking->user->name}! 👋\n\n";
        $message .= "Booking Anda untuk *{$booking->property->name}* akan berakhir dalam *{$daysLeft} hari*.\n\n";
        $message .= "📅 Tanggal Berakhir: " . \Carbon\Carbon::parse($booking->end_date)->format('d/m/Y') . "\n";
        $message .= "📋 Kode Booking: {$booking->booking_code}\n\n";
        $message .= "Jika Anda ingin memperpanjang sewa, Silahkan Klik Link Berikut! 😊\n";
        $message .= "📲: {$linkApk}\n\n";
        $message .= "Terima kasih! 🙏";

        return $message;
    }
}
