<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Payment;
use App\Models\Booking;
use App\Models\Property;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CleanupExpiredPayments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'payments:cleanup-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cleanup payments yang sudah lebih dari 24 jam dan belum paid, serta update status booking & property';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting cleanup expired payments...');

        // Ambil payments yang lebih dari 24 jam dan belum paid
        $expiredPayments = Payment::where('payment_method', 'midtrans')
            ->whereNotIn('status', ['paid', 'verified'])
            ->where('created_at', '<', Carbon::now()->subHours(24))
            ->with(['booking', 'booking.property'])
            ->get();

        if ($expiredPayments->isEmpty()) {
            $this->info('No expired payments found.');
            return;
        }

        $cleanedCount = 0;
        $errors = 0;

        foreach ($expiredPayments as $payment) {
            DB::beginTransaction();

            try {
                // Update booking status kembali ke pending/available
                $booking = $payment->booking;
                $property = $booking->property;

                // Delete payment
                $payment->delete();

                // Update booking status
                $booking->update(['status' => 'pending']);

                // Update property status ke available
                $property->update(['status' => 'available']);

                // Create notification untuk user
                Notification::create([
                    'user_id' => $booking->user_id,
                    'title' => 'Pembayaran Expired',
                    'message' => "Pembayaran untuk booking {$booking->booking_code} telah dihapus karena tidak diselesaikan dalam 24 jam. Anda dapat melakukan booking ulang.",
                    'type' => 'warning',
                    'link' => '/user/bookings/' . $booking->id,
                    'is_read' => false,
                ]);

                // Create notification untuk admin
                Notification::create([
                    'user_id' => 1, // Admin ID
                    'title' => 'Payment Cleanup',
                    'message' => "Payment {$payment->payment_code} untuk booking {$booking->booking_code} telah dihapus otomatis karena expired.",
                    'type' => 'info',
                    'link' => '/admin/bookings/' . $booking->id,
                    'is_read' => false,
                ]);

                DB::commit();
                $cleanedCount++;

                $this->info("Cleaned payment: {$payment->payment_code} - Booking: {$booking->booking_code}");

            } catch (\Exception $e) {
                DB::rollBack();
                $errors++;

                Log::error('Payment cleanup error', [
                    'payment_id' => $payment->id,
                    'payment_code' => $payment->payment_code,
                    'error' => $e->getMessage()
                ]);

                $this->error("Error cleaning payment {$payment->payment_code}: " . $e->getMessage());
            }
        }

        $this->info("Cleanup completed. Cleaned: {$cleanedCount}, Errors: {$errors}");

        Log::info('Payment cleanup completed', [
            'total_found' => $expiredPayments->count(),
            'cleaned' => $cleanedCount,
            'errors' => $errors
        ]);

        return Command::SUCCESS;
    }
}
