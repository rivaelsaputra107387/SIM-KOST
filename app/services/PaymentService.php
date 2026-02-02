<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Booking;
use App\Models\Notification;
use App\Models\Invoice;
use App\Services\MidtransService;
use App\Services\NotificationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Exception;

class PaymentService
{
    protected $midtransService;
    protected $notificationService;

    public function __construct(MidtransService $midtransService, NotificationService $notificationService)
    {
        $this->midtransService = $midtransService;
        $this->notificationService = $notificationService;
    }

    /**
     * Check if payment can be retried
     */
    public function canRetryPayment(Payment $payment)
    {
        if ($payment->payment_method !== 'midtrans') {
            return false;
        }

        if (!in_array($payment->status, ['expired', 'cancelled', 'pending'])) {
            return false;
        }

        $created = Carbon::parse($payment->created_at);
        $now = Carbon::now();

        return $created->diffInHours($now) < setting('booking_confirmation_time', 24);
    }

    /**
     * Process Midtrans payment initialization
     */
    public function initializeMidtransPayment(Booking $booking, $amount, array $data)
    {
        return DB::transaction(function () use ($booking, $amount, $data) {
            $orderId = 'ORDER-' . $booking->id . '-' . time();

            $payment = Payment::create([
                'booking_id' => $booking->id,
                'payment_code' => 'PAY-' . Str::random(8),
                'midtrans_order_id' => $orderId,
                'amount' => $amount,
                'payment_method' => 'midtrans',
                'status' => 'pending',
                'payment_type' => array_key_first(Payment::PAYMENT_TYPES),
                'payment_date' => $data['payment_date'],
                'notes' => $data['notes'] ?? null,
            ]);

            $params = $this->prepareMidtransParams($booking, $orderId, $amount);
            $snapToken = $this->midtransService->getSnapToken($params);

            $payment->update([
                'midtrans_response' => [
                    'snap_token' => $snapToken,
                    'redirect_url' => "https://app.sandbox.midtrans.com/snap/v2/vtweb/{$snapToken}"
                ]
            ]);

            $this->notificationService->create(
                1, // Admin ID
                'Pembayaran Midtrans Dimulai',
                "Pembayaran via Midtrans sebesar Rp " . number_format($amount, 0, ',', '.') . " telah dimulai untuk booking " . $booking->booking_code,
                'info',
                '/admin/payments/' . $payment->id
            );

            return $payment;
        });
    }

    /**
     * Retry an existing payment
     */
    public function retryPayment(Payment $payment)
    {
        if (!$this->canRetryPayment($payment)) {
            throw new Exception('Pembayaran ini tidak dapat diulang.');
        }

        return DB::transaction(function () use ($payment) {
            $newOrderId = 'ORDER-' . $payment->booking_id . '-' . time();
            $params = $this->prepareMidtransParams($payment->booking, $newOrderId, $payment->amount);

            $snapToken = $this->midtransService->getSnapToken($params);

            $payment->update([
                'midtrans_order_id' => $newOrderId,
                'midtrans_transaction_id' => null,
                'midtrans_transaction_status' => null,
                'midtrans_payment_type' => null,
                'status' => 'pending',
                'payment_date' => now()->toDateString(),
                'midtrans_response' => [
                    'snap_token' => $snapToken,
                    'redirect_url' => "https://app.sandbox.midtrans.com/snap/v2/vtweb/{$snapToken}"
                ]
            ]);

            $this->notificationService->create(
                1,
                'Pembayaran Di-retry',
                "User {$payment->booking->user->name} melakukan retry pembayaran {$payment->payment_code} untuk booking {$payment->booking->booking_code}",
                'info',
                '/admin/payments/' . $payment->id
            );

            return $payment;
        });
    }

    /**
     * Handle Midtrans Webhook
     */
    public function handleNotification(array $notification)
    {
        $orderId = $notification['order_id'];
        $transactionStatus = $notification['transaction_status'];
        $transactionId = $notification['transaction_id'];
        $paymentType = $notification['payment_type'];

        $payment = Payment::where('midtrans_order_id', $orderId)->first();

        if (!$payment) {
            Log::error('Payment not found for Midtrans notification', ['order_id' => $orderId]);
            return null;
        }

        return DB::transaction(function () use ($payment, $notification, $transactionStatus, $transactionId, $paymentType) {
            $payment->update([
                'midtrans_transaction_id' => $transactionId,
                'midtrans_transaction_status' => $transactionStatus,
                'midtrans_payment_type' => $paymentType,
                'midtrans_response' => array_merge($payment->midtrans_response ?? [], $notification),
            ]);

            $this->processStatusUpdate($payment, $transactionStatus);

            return $payment;
        });
    }

    /**
     * Process status update logic
     */
    protected function processStatusUpdate(Payment $payment, $transactionStatus)
    {
        switch ($transactionStatus) {
            case 'capture':
            case 'settlement':
                $payment->update(['status' => 'paid']);
                $payment->booking->update(['status' => 'confirmed']);

                $this->notificationService->create(
                    $payment->booking->user_id,
                    'Pembayaran Berhasil',
                    'Pembayaran untuk booking ' . $payment->booking->booking_code . ' berhasil diproses.',
                    'success',
                    '/user/payments/' . $payment->id
                );

                $this->notificationService->create(
                    1,
                    'Pembayaran Midtrans Berhasil',
                    'Pembayaran ' . $payment->payment_code . ' via Midtrans berhasil diproses.',
                    'success',
                    '/admin/payments/' . $payment->id
                );

                // Trigger Invoice creation? Or handle separately.
                break;

            case 'pending':
                $payment->update(['status' => 'pending']);
                break;

            case 'deny':
            case 'cancel':
            case 'expire':
                $payment->update(['status' => 'cancelled']);

                $this->notificationService->create(
                    $payment->booking->user_id,
                    'Pembayaran Dibatalkan',
                    'Pembayaran untuk booking ' . $payment->booking->booking_code . ' dibatalkan atau kedaluwarsa.',
                    'warning',
                    '/user/payments/' . $payment->id
                );
                break;
        }
    }

    /**
     * Prepare Midtrans parameters
     */
    protected function prepareMidtransParams(Booking $booking, $orderId, $amount)
    {
        return [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) $amount,
            ],
            'customer_details' => [
                'first_name' => $booking->user->name,
                'email' => $booking->user->email,
                'phone' => $booking->user->profile->phone_number ?? '',
            ],
            'item_details' => [
                [
                    'id' => $booking->property->id,
                    'price' => (int) $amount,
                    'quantity' => 1,
                    'name' => 'Sewa ' . $booking->property->name . ' (' . $booking->duration_months . ' bulan)',
                ]
            ],
            'callbacks' => [
                'finish' => route('user.payments.midtrans.finish'),
                'unfinish' => route('user.payments.midtrans.unfinish'),
                'error' => route('user.payments.midtrans.error'),
            ]
        ];
    }
}
