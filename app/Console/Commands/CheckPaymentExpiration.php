<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckPaymentExpiration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'payments:check-expiration';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Batal otomatis pembayaran pending yang melebihi batas waktu konfirmasi';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $confirmationTime = setting('booking_confirmation_time', 24);
        $expiryTime = now()->subHours($confirmationTime);

        $expiredPayments = \App\Models\Payment::where('status', 'pending')
            ->where('created_at', '<', $expiryTime)
            ->with(['booking', 'booking.property'])
            ->get();

        if ($expiredPayments->isEmpty()) {
            $this->info('Tidak ada pembayaran kedaluwarsa.');
            return;
        }

        foreach ($expiredPayments as $payment) {
            $payment->update([
                'status' => 'expired',
                'notes' => ($payment->notes ? $payment->notes . ' | ' : '') . 'Otomatis dibatalkan oleh sistem karena melewati batas waktu ' . $confirmationTime . ' jam.'
            ]);

            // Jika booking masih pending, batalkan juga
            if ($payment->booking && $payment->booking->status === 'pending') {
                $payment->booking->update(['status' => 'cancelled']);

                if ($payment->booking->property) {
                    $payment->booking->property->update(['status' => 'available']);
                }

                // Notifikasi ke user
                \App\Models\Notification::create([
                    'user_id' => $payment->booking->user_id,
                    'title' => 'Pembayaran Kedaluwarsa',
                    'message' => "Pembayaran untuk booking {$payment->booking->booking_code} telah dibatalkan karena melewati batas waktu {$confirmationTime} jam.",
                    'type' => 'warning',
                    'link' => '/user/payments/' . $payment->id,
                    'is_read' => false,
                ]);
            }

            $this->info("Pembayaran {$payment->payment_code} telah kedaluwarsa.");
        }

        $this->info('Selesai memproses pembayaran kedaluwarsa.');
    }
}
