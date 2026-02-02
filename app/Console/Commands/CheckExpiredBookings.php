<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckExpiredBookings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookings:check-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check and update expired bookings status';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = \Carbon\Carbon::now()->format('Y-m-d');

        $expiredBookings = \App\Models\Booking::where('end_date', '<', $today)
            ->whereIn('status', ['confirmed', 'pending'])
            ->get();

        if ($expiredBookings->isEmpty()) {
            $this->info('No expired bookings found.');
            return;
        }

        foreach ($expiredBookings as $booking) {
            $booking->update([
                'status' => 'completed',
                'notes' => ($booking->notes ? $booking->notes . ' | ' : '') . 'Auto-completed by system on ' . $today
            ]);

            if ($booking->property) {
                $booking->property->update(['status' => 'available']);
            }

            \App\Models\Notification::create([
                'user_id' => $booking->user_id,
                'title' => 'Booking Completed',
                'message' => "Your booking for {$booking->property->name} has been automatically completed as the rental period has ended.",
                'type' => 'info',
                'link' => '/user/bookings/' . $booking->id,
                'is_read' => false,
            ]);

            $this->info("Booking {$booking->booking_code} marked as completed.");
        }

        $this->info('All expired bookings processed successfully.');
    }
}
