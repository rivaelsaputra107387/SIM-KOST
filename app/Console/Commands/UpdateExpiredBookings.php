<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking;
use App\Models\Notification;
use Carbon\Carbon;

class UpdateExpiredBookings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookings:update-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update expired bookings status to completed';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $today = Carbon::now()->format('Y-m-d');

        // Ambil semua booking yang sudah melewati tanggal selesai tapi statusnya belum completed
        $expiredBookings = Booking::with(['user', 'property'])
            ->where('end_date', '<', $today)
            ->where('status', '!=', 'completed')
            ->whereIn('status', ['confirmed', 'pending']) // Hanya yang confirmed atau pending
            ->get();

        $updatedCount = 0;

        foreach ($expiredBookings as $booking) {
            // Update status ke completed
            $booking->update([
                'status' => 'completed',
                'notes' => ($booking->notes ? $booking->notes . ' | ' : '') . 'Auto-completed on ' . $today
            ]);

            // Update status property menjadi available
            if ($booking->property) {
                $booking->property->update(['status' => 'available']);
            }

            // Buat notifikasi untuk user
            Notification::create([
                'user_id' => $booking->user_id,
                'title' => 'Booking Completed',
                'message' => "Your booking for {$booking->property->name} has been automatically completed as the rental period has ended.",
                'type' => 'info',
                'link' => '/user/bookings/' . $booking->id,
                'is_read' => false,
            ]);

            $updatedCount++;

            $this->info("Updated booking #{$booking->id} - {$booking->booking_code} to completed");
        }

        $this->info("Total updated bookings: {$updatedCount}");

        return Command::SUCCESS;
    }
}
