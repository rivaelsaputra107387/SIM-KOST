<?php

namespace App\Services;

use App\Models\ChatbotNotification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    private $apiUrl;
    private $authToken;

    public function __construct()
    {
        $this->apiUrl = config('whatsapp.wablas_api_url');
        $this->authToken = config('whatsapp.wablas_auth');
    }

    /**
     * Kirim pesan WhatsApp
     */
    public function sendMessage($phone, $message)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => $this->authToken,
            ])->post($this->apiUrl . '/api/v2/send-message', [
                'data' => [
                    [
                        'phone' => $phone,
                        'message' => $message,
                    ],
                ]
            ]);

            if ($response->successful()) {
                Log::info('WhatsApp message sent successfully', [
                    'phone' => $phone,
                    'response' => $response->json()
                ]);
                return [
                    'success' => true,
                    'response' => $response->json()
                ];
            } else {
                Log::error('Failed to send WhatsApp message', [
                    'phone' => $phone,
                    'status' => $response->status(),
                    'response' => $response->json()
                ]);
                return [
                    'success' => false,
                    'response' => $response->json()
                ];
            }
        } catch (\Exception $e) {
            Log::error('Exception when sending WhatsApp message', [
                'phone' => $phone,
                'error' => $e->getMessage()
            ]);
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Generate pesan booking reminder
     */
    public function generateBookingReminderMessage($booking)
    {
        // 🔧 FIX: Gunakan copy() untuk avoid modifying original date
        $daysLeft = now()->diffInDays($booking->end_date->copy(), false);

        return "🏠 *Pengingat Booking Kontrakan*\n\n" .
               "Halo {$booking->user->name}! 👋\n\n" .
               "Booking Anda untuk *{$booking->property->name}* akan berakhir dalam *{$daysLeft} hari*.\n\n" .
               "📅 Tanggal Berakhir: " . $booking->end_date->format('d/m/Y') . "\n" .
               "📋 Kode Booking: {$booking->booking_code}\n\n" .
               "Jika Anda ingin memperpanjang sewa, silakan hubungi kami segera! 😊\n\n" .
               "Terima kasih! 🙏";
    }

    /**
     * Generate pesan payment due
     */
    public function generatePaymentDueMessage($booking)
    {
        return "💰 *Tagihan Pembayaran*\n\n" .
               "Halo {$booking->user->name}! 👋\n\n" .
               "Tagihan untuk booking *{$booking->property->name}* sudah jatuh tempo.\n\n" .
               "📋 Kode Booking: {$booking->booking_code}\n" .
               "💵 Jumlah: Rp " . number_format($booking->property->monthly_price, 0, ',', '.') . "\n\n" .
               "Mohon segera lakukan pembayaran untuk menghindari keterlambatan.\n\n" .
               "Terima kasih! 🙏";
    }

    /**
     * Generate pesan booking expired
     */
    public function generateBookingExpiredMessage($booking)
    {
        return "⚠️ *Booking Berakhir*\n\n" .
               "Halo {$booking->user->name}! 👋\n\n" .
               "Booking Anda untuk *{$booking->property->name}* telah berakhir.\n\n" .
               "📅 Tanggal Berakhir: " . $booking->end_date->format('d/m/Y') . "\n" .
               "📋 Kode Booking: {$booking->booking_code}\n\n" .
               "Terima kasih telah mempercayai layanan kami! 😊\n" .
               "Jika ada yang perlu dibantu, jangan ragu menghubungi kami.\n\n" .
               "Salam hangat! 🙏";
    }

    /**
     * Generate pesan booking confirmed
     */
    public function generateBookingConfirmedMessage($booking)
    {
        return "✅ *Booking Dikonfirmasi*\n\n" .
               "Halo {$booking->user->name}! 👋\n\n" .
               "Booking Anda telah *DIKONFIRMASI*! 🎉\n\n" .
               "🏠 Properti: *{$booking->property->name}*\n" .
               "📅 Mulai: " . $booking->start_date->format('d/m/Y') . "\n" .
               "📅 Berakhir: " . $booking->end_date->format('d/m/Y') . "\n" .
               "📋 Kode Booking: {$booking->booking_code}\n" .
               "💵 Total: Rp " . number_format($booking->total_price, 0, ',', '.') . "\n\n" .
               "Selamat! Anda sudah bisa mulai menempati kontrakan. 😊\n\n" .
               "Terima kasih! 🙏";
    }

    /**
     * Schedule notification untuk booking reminder
     * 🔧 FIX: Gunakan copy() untuk avoid modifying original date
     */
    public function scheduleBookingReminder($booking, $daysBefore = 7)
    {
        // ✅ FIXED: Gunakan copy() untuk tidak memodifikasi original date
        $reminderDate = $booking->end_date->copy()->subDays($daysBefore);

        // Jangan buat reminder jika tanggal sudah lewat
        if ($reminderDate->isPast()) {
            Log::info('⏰ Reminder date is in the past, skipping', [
                'booking_id' => $booking->id,
                'reminder_date' => $reminderDate->format('Y-m-d H:i:s'),
                'now' => now()->format('Y-m-d H:i:s')
            ]);
            return false;
        }

        $phone = $this->formatPhoneNumber($booking->user->profile->phone_number ?? '');
        if (!$phone) {
            Log::warning('📱 No phone number found for user', [
                'booking_id' => $booking->id,
                'user_id' => $booking->user_id
            ]);
            return false;
        }

        $notification = ChatbotNotification::create([
            'booking_id' => $booking->id,
            'phone_number' => $phone,
            'message_type' => 'booking_reminder',
            'message' => $this->generateBookingReminderMessage($booking),
            'scheduled_at' => $reminderDate,
        ]);

        Log::info('📅 Booking reminder scheduled', [
            'notification_id' => $notification->id,
            'booking_id' => $booking->id,
            'scheduled_at' => $reminderDate->format('Y-m-d H:i:s'),
            'phone' => $phone
        ]);

        return $notification;
    }

    /**
     * Send immediate notification
     */
    public function sendImmediateNotification($booking, $messageType)
    {
        $phone = $this->formatPhoneNumber($booking->user->profile->phone_number ?? '');
        if (!$phone) {
            Log::warning('📱 No phone number found for immediate notification', [
                'booking_id' => $booking->id,
                'user_id' => $booking->user_id,
                'message_type' => $messageType
            ]);
            return false;
        }

        $message = match($messageType) {
            'booking_confirmed' => $this->generateBookingConfirmedMessage($booking),
            'payment_due' => $this->generatePaymentDueMessage($booking),
            'booking_expired' => $this->generateBookingExpiredMessage($booking),
            default => null,
        };

        if (!$message) {
            Log::error('❌ Unknown message type', ['message_type' => $messageType]);
            return false;
        }

        // Buat record notification
        $notification = ChatbotNotification::create([
            'booking_id' => $booking->id,
            'phone_number' => $phone,
            'message_type' => $messageType,
            'message' => $message,
            'scheduled_at' => now(),
        ]);

        Log::info('📨 Sending immediate notification', [
            'notification_id' => $notification->id,
            'booking_id' => $booking->id,
            'message_type' => $messageType,
            'phone' => $phone
        ]);

        // Kirim langsung
        $result = $this->sendMessage($phone, $message);

        if ($result['success']) {
            $notification->markAsSent($result['response']);
            Log::info('✅ Immediate notification sent successfully', [
                'notification_id' => $notification->id
            ]);
        } else {
            $notification->markAsFailed($result['response'] ?? $result['error'] ?? null);
            Log::error('❌ Failed to send immediate notification', [
                'notification_id' => $notification->id,
                'error' => $result['error'] ?? 'Unknown error'
            ]);
        }

        return $notification;
    }

    /**
     * Process pending notifications
     */
    public function processPendingNotifications()
    {
        $pendingNotifications = ChatbotNotification::where('status', 'pending')
            ->where('scheduled_at', '<=', now())
            ->where('retry_count', '<', 3) // Maksimal 3 kali retry
            ->get();

        Log::info('🔄 Processing pending notifications', [
            'count' => $pendingNotifications->count()
        ]);

        $results = [
            'processed' => 0,
            'success' => 0,
            'failed' => 0,
        ];

        foreach ($pendingNotifications as $notification) {
            Log::info('📤 Processing notification', [
                'id' => $notification->id,
                'phone' => $notification->phone_number,
                'message_type' => $notification->message_type
            ]);

            $result = $this->sendMessage($notification->phone_number, $notification->message);

            if ($result['success']) {
                $notification->markAsSent($result['response']);
                $results['success']++;
                Log::info('✅ Notification sent successfully', ['id' => $notification->id]);
            } else {
                $notification->markAsFailed($result['response'] ?? $result['error'] ?? null);
                $results['failed']++;
                Log::error('❌ Notification failed', [
                    'id' => $notification->id,
                    'error' => $result['error'] ?? 'Unknown error'
                ]);
            }

            $results['processed']++;
        }

        Log::info('📊 Processing completed', $results);
        return $results;
    }

    /**
     * Format nomor telepon ke format internasional
     */
    private function formatPhoneNumber($phone)
    {
        if (empty($phone)) {
            return null;
        }

        // Hapus semua karakter non-numeric
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // Jika dimulai dengan 0, ganti dengan 62
        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        }

        // Jika belum dimulai dengan 62, tambahkan 62
        if (substr($phone, 0, 2) !== '62') {
            $phone = '62' . $phone;
        }

        Log::debug('📞 Phone number formatted', [
            'original' => func_get_args()[0] ?? 'null',
            'formatted' => $phone
        ]);

        return $phone;
    }
}
