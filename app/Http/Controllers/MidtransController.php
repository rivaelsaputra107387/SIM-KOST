<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Booking;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MidtransController extends Controller
{
    protected $midtrans;

    public function __construct(MidtransService $midtrans)
    {
        $this->midtrans = $midtrans;
    }

    /**
     * Buat pembayaran Midtrans untuk booking
     */
    public function createPayment(Request $request, $bookingId)
    {
        try {
            $booking = Booking::with(['user', 'property'])->findOrFail($bookingId);

            // Validasi booking belongs to user
            if ($booking->user_id !== auth()->id()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            // Generate unique order ID
            $orderId = 'ORDER-' . $booking->id . '-' . time();

            // Parameter untuk Midtrans
            $params = [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => (int) $booking->property->monthly_price,
                ],
                'customer_details' => [
                    'first_name' => $booking->user->name,
                    'email' => $booking->user->email,
                    'phone' => $booking->user->profile->phone_number ?? '',
                ],
                'item_details' => [
                    [
                        'id' => $booking->property->id,
                        'price' => (int) $booking->property->monthly_price,
                        'quantity' => 1,
                        'name' => 'Sewa Bulanan - ' . $booking->property->name,
                    ]
                ],
                'callbacks' => [
                    'finish' => route('midtrans.finish'),
                ]
            ];

            // Buat transaksi di Midtrans
            $snapToken = $this->midtrans->getSnapToken($params);

            // Simpan payment record
            $payment = Payment::create([
                'booking_id' => $booking->id,
                'payment_code' => 'PAY-' . time(),
                'midtrans_order_id' => $orderId,
                'amount' => $booking->property->monthly_price,
                'payment_method' => 'midtrans',
                'status' => 'pending',
                'payment_type' => 'monthly_rent',
                'payment_date' => now(),
            ]);

            return response()->json([
                'snap_token' => $snapToken,
                'payment_id' => $payment->id,
                'order_id' => $orderId
            ]);

        } catch (\Exception $e) {
            Log::error('Midtrans payment creation failed: ' . $e->getMessage());
            return response()->json(['error' => 'Payment creation failed'], 500);
        }
    }

    /**
     * Handle callback dari Midtrans
     */
    public function callback(Request $request)
    {
        try {
            $serverKey = config('midtrans.server_key');
            $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

            // Verifikasi signature
            if ($hashed !== $request->signature_key) {
                return response()->json(['message' => 'Invalid signature'], 403);
            }

            // Cari payment berdasarkan order_id
            $payment = Payment::where('midtrans_order_id', $request->order_id)->first();

            if (!$payment) {
                return response()->json(['message' => 'Payment not found'], 404);
            }

            // Update payment berdasarkan transaction status
            $transactionStatus = $request->transaction_status;
            $fraudStatus = $request->fraud_status ?? null;

            // Simpan response Midtrans
            $payment->midtrans_response = $request->all();
            $payment->midtrans_transaction_id = $request->transaction_id;
            $payment->midtrans_transaction_status = $transactionStatus;
            $payment->midtrans_payment_type = $request->payment_type;

            if ($transactionStatus == 'capture') {
                if ($fraudStatus == 'challenge') {
                    $payment->status = 'pending';
                } else if ($fraudStatus == 'accept') {
                    $payment->status = 'paid';
                    $payment->verified_at = now();
                }
            } else if ($transactionStatus == 'settlement') {
                $payment->status = 'paid';
                $payment->verified_at = now();
            } else if ($transactionStatus == 'pending') {
                $payment->status = 'pending';
            } else if ($transactionStatus == 'deny') {
                $payment->status = 'rejected';
            } else if ($transactionStatus == 'expire') {
                $payment->status = 'expired';
            } else if ($transactionStatus == 'cancel') {
                $payment->status = 'cancelled';
            }

            $payment->save();

            // Update booking status jika pembayaran berhasil
            if ($payment->status === 'paid') {
                $booking = $payment->booking;
                if ($booking->status === 'pending') {
                    $booking->status = 'confirmed';
                    $booking->save();

                    // Update property status
                    $property = $booking->property;
                    $property->status = 'booked';
                    $property->save();
                }
            }

            return response()->json(['message' => 'OK']);

        } catch (\Exception $e) {
            Log::error('Midtrans callback error: ' . $e->getMessage());
            return response()->json(['message' => 'Error processing callback'], 500);
        }
    }

    /**
     * Handle finish redirect dari Midtrans
     */
    public function finish(Request $request)
    {
        $orderId = $request->order_id;
        $payment = Payment::where('midtrans_order_id', $orderId)->first();

        if ($payment) {
            return redirect()->route('user.bookings.show', $payment->booking_id)
                ->with('success', 'Pembayaran sedang diproses. Kami akan mengkonfirmasi dalam beberapa menit.');
        }

        return redirect()->route('user.dashboard')
            ->with('error', 'Pembayaran tidak ditemukan.');
    }
}
