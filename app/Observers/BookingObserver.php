<?php

namespace App\Observers;

use App\Models\Booking;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Log;

class BookingObserver
{
    protected $whatsappService;

    public function __construct(WhatsAppService $whatsappService)
    {
        $this->whatsappService = $whatsappService;
    }

    /**
     * Handle the Booking "created" event.
     */
    public function created(Booking $booking): void
    {
        Log::info('🔥 BookingObserver: Booking created!', [
            'booking_id' => $booking->id,
            'booking_code' => $booking->booking_code,
            'end_date' => $booking->end_date->format('Y-m-d')
        ]);

        try {
            // Schedule booking reminder (7 hari sebelum berakhir)
            $reminder = $this->whatsappService->scheduleBookingReminder($booking, 7);

            Log::info('📱 BookingObserver: Reminder scheduled', [
                'booking_id' => $booking->id,
                'reminder_created' => $reminder ? 'SUCCESS' : 'FAILED',
                'reminder_id' => $reminder ? $reminder->id : null
            ]);

        } catch (\Exception $e) {
            Log::error('❌ BookingObserver Error: ' . $e->getMessage(), [
                'booking_id' => $booking->id,
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * Handle the Booking "updated" event.
     */
    public function updated(Booking $booking): void
    {
        // Cek jika status berubah menjadi confirmed
        if ($booking->isDirty('status') && $booking->status === 'confirmed') {
            Log::info('✅ BookingObserver: Status changed to confirmed', ['booking_id' => $booking->id]);

            try {
                $this->whatsappService->sendImmediateNotification($booking, 'booking_confirmed');
            } catch (\Exception $e) {
                Log::error('❌ BookingObserver Confirmed Error: ' . $e->getMessage());
            }
        }

        // Cek jika status berubah menjadi completed
        if ($booking->isDirty('status') && $booking->status === 'completed') {
            Log::info('🏁 BookingObserver: Status changed to completed', ['booking_id' => $booking->id]);

            try {
                $this->whatsappService->sendImmediateNotification($booking, 'booking_expired');
            } catch (\Exception $e) {
                Log::error('❌ BookingObserver Completed Error: ' . $e->getMessage());
            }
        }
    }
}
