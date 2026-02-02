<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Booking;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\PaymentAccount;
use App\Services\MidtransService;
use App\Services\PaymentService;
use App\Services\InvoiceService;
use App\Services\NotificationService;
use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PDF;

class PaymentController extends Controller
{
    protected $midtransService;
    protected $paymentService;
    protected $invoiceService;
    protected $notificationService;

    public function __construct(
        MidtransService $midtransService,
        PaymentService $paymentService,
        InvoiceService $invoiceService,
        NotificationService $notificationService
    ) {
        $this->midtransService = $midtransService;
        $this->paymentService = $paymentService;
        $this->invoiceService = $invoiceService;
        $this->notificationService = $notificationService;
    }

    /**
     * Display a listing of the user payments with retry option.
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        // Query untuk payments yang sudah ada
        $query = Payment::whereHas('booking', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->with(['booking', 'booking.property', 'paymentAccount']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('payment_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('payment_date', '<=', $request->date_to);
        }

        $payments = $query->orderBy('created_at', 'desc')->paginate(10);

        // Check untuk payments yang bisa di-retry (expired, cancelled, dll dalam 24 jam)
        foreach ($payments as $payment) {
            $payment->can_retry = $this->canRetryPayment($payment);
        }

        // Preserve filters in pagination links
        $payments->appends($request->all());

        return view('user.payments.index', compact('payments'));
    }

    /**
     * Check apakah payment bisa di-retry
     */
    private function canRetryPayment($payment)
    {
        // Hanya untuk Midtrans payments yang failed/expired/cancelled
        if ($payment->payment_method !== 'midtrans') {
            return false;
        }

        // Hanya status tertentu yang bisa di-retry
        if (!in_array($payment->status, ['expired', 'cancelled', 'pending'])) {
            return false;
        }

        // Check apakah masih dalam 24 jam dari created_at
        $created = Carbon::parse($payment->created_at);
        $now = Carbon::now();
        $diffInHours = $created->diffInHours($now);

        return $diffInHours < setting('booking_confirmation_time', 24);
    }

    /**
     * Retry payment - generate new token dan update existing payment
     */
    public function retryPayment($paymentId)
    {
        $userId = Auth::id();
        $payment = Payment::whereHas('booking', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->with(['booking', 'booking.property', 'booking.user'])
            ->findOrFail($paymentId);

        try {
            $this->paymentService->retryPayment($payment);

            return redirect()->route('user.payments.midtrans.pay', $payment->id)
                ->with('success', 'Token pembayaran telah diperbaharui. Silakan lakukan pembayaran.');
        } catch (Exception $e) {
            Log::error('Retry payment error: ' . $e->getMessage(), [
                'payment_id' => $payment->id,
                'booking_id' => $payment->booking_id
            ]);

            return redirect()->back()->with('error', 'Terjadi kesalahan saat retry pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new payment for a specific booking.
     * UPDATED: Handle retry logic
     */
    public function create($bookingId)
    {
        $userId = Auth::id();
        $booking = Booking::where('user_id', $userId)
            ->with(['property', 'invoice'])
            ->findOrFail($bookingId);

        // Check if booking already has a verified payment (full payment)
        $existingVerifiedPayment = Payment::where('booking_id', $booking->id)
            ->whereIn('status', ['verified', 'paid'])
            ->first();

        if ($existingVerifiedPayment) {
            return redirect()->route('user.payments.show', $existingVerifiedPayment->id)
                ->with('info', 'Pembayaran untuk booking ini sudah lunas.');
        }

        // UPDATED: Check if there's a pending payment yang masih bisa dipakai (bukan retry)
        $pendingPayment = Payment::where('booking_id', $booking->id)
            ->where('status', 'pending')
            ->first();

        if ($pendingPayment) {
            // Check apakah pending payment masih dalam 24 jam
            if ($this->canRetryPayment($pendingPayment)) {
                return redirect()->route('user.payments.show', $pendingPayment->id)
                    ->with('info', 'Anda sudah memiliki pembayaran yang sedang diproses.');
            }
            // Jika lebih dari 24 jam, akan otomatis di-cleanup oleh command
        }

        // Set fixed amount = property monthly price * duration
        $fixedAmount = $booking->property->monthly_price * $booking->duration_months;

        return view('user.payments.create', compact('booking', 'fixedAmount'));
    }

    /**
     * Store a newly created payment in storage.
     * UPDATED: Simplified untuk Midtrans only
     */
    public function store(Request $request, $bookingId)
    {
        $userId = Auth::id();
        $booking = Booking::where('user_id', $userId)
            ->with(['property', 'invoice'])
            ->findOrFail($bookingId);

        // Calculate the exact amount that must be paid (full payment)
        $exactAmount = $booking->property->monthly_price * $booking->duration_months;

        // Check if booking already has a verified payment
        $existingVerifiedPayment = Payment::where('booking_id', $booking->id)
            ->whereIn('status', ['verified', 'paid'])
            ->first();

        if ($existingVerifiedPayment) {
            return redirect()->route('user.payments.show', $existingVerifiedPayment->id)
                ->with('error', 'Pembayaran untuk booking ini sudah lunas.');
        }

        // UPDATED: Check if there's valid pending payment (masih dalam 24 jam)
        $pendingPayment = Payment::where('booking_id', $booking->id)
            ->where('status', 'pending')
            ->first();

        if ($pendingPayment && $this->canRetryPayment($pendingPayment)) {
            return redirect()->route('user.payments.show', $pendingPayment->id)
                ->with('error', 'Anda sudah memiliki pembayaran yang sedang diproses.');
        }

        // Basic validation rules untuk Midtrans only
        $validationRules = [
            'payment_date' => 'required|date|before_or_equal:today',
            'notes' => 'nullable|string|max:500',
        ];

        $request->validate($validationRules);

        // Process Midtrans payment
        return $this->processMidtransPayment($booking, $exactAmount, $request);
    }

    /**
     * Simulate payment success for development/demo purposes
     * HANYA UNTUK DEVELOPMENT - JANGAN DIGUNAKAN DI PRODUCTION!
     */
    public function simulatePaymentSuccess($paymentId)
    {
        // Pastikan hanya bisa dijalankan di environment development
        if (!app()->environment('local')) {
            abort(403, 'Simulasi pembayaran hanya tersedia di environment local');
        }

        $userId = Auth::id();
        $payment = Payment::whereHas('booking', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->with(['booking', 'booking.user'])->findOrFail($paymentId);

        // Pastikan payment method adalah midtrans dan statusnya pending
        if ($payment->payment_method !== 'midtrans' || $payment->status !== 'pending') {
            return redirect()->back()->with('error', 'Simulasi hanya bisa dilakukan untuk pembayaran Midtrans yang pending.');
        }

        DB::beginTransaction();

        try {
            // Simulasi response sukses dari Midtrans
            $simulatedResponse = [
                'status_code' => '200',
                'status_message' => 'Success, transaction is found',
                'transaction_id' => 'test-transaction-' . time(),
                'order_id' => $payment->midtrans_order_id,
                'payment_type' => 'qris',
                'transaction_time' => now()->toISOString(),
                'transaction_status' => 'settlement',
                'fraud_status' => 'accept',
                'gross_amount' => (string) $payment->amount,
                'currency' => 'IDR',
                'simulated' => true, // Flag untuk menandai ini adalah simulasi
            ];

            // Update payment dengan data simulasi
            $payment->update([
                'status' => 'paid',
                'midtrans_transaction_id' => $simulatedResponse['transaction_id'],
                'midtrans_transaction_status' => 'settlement',
                'midtrans_payment_type' => 'qris',
                'midtrans_response' => array_merge($payment->midtrans_response ?? [], $simulatedResponse),
                'verified_at' => now(),
            ]);

            // Update booking status menjadi confirmed
            $payment->booking->update(['status' => 'confirmed']);

            // Generate invoice jika belum ada
            $existingInvoice = Invoice::where('booking_id', $payment->booking_id)->first();

            if (!$existingInvoice) {
                // Generate invoice number
                $invoiceNumber = 'INV-' . date('Ymd') . '-' . str_pad($payment->booking_id, 4, '0', STR_PAD_LEFT);

                // Buat invoice baru
                $invoice = Invoice::create([
                    'invoice_number' => $invoiceNumber,
                    'booking_id' => $payment->booking_id,
                    'user_id' => $payment->booking->user_id,
                    'total_amount' => $payment->amount,
                    'paid_amount' => $payment->amount,
                    'remaining_amount' => 0, // Sudah lunas
                    'status' => 'paid',
                    'due_date' => $payment->payment_date,
                    'issue_date' => now()->toDateString(),
                    'notes' => 'Invoice created automatically after successful Midtrans payment simulation. Payment Code: ' . $payment->payment_code,
                ]);

                Log::info('Invoice created during payment simulation', [
                    'invoice_id' => $invoice->id,
                    'invoice_number' => $invoice->invoice_number,
                    'payment_id' => $payment->id,
                    'booking_id' => $payment->booking_id
                ]);
            } else {
                // Update invoice yang sudah ada
                $existingInvoice->update([
                    'paid_amount' => $payment->amount,
                    'remaining_amount' => max(0, $existingInvoice->total_amount - $payment->amount),
                    'status' => $existingInvoice->total_amount <= $payment->amount ? 'paid' : 'partially_paid',
                    'notes' => ($existingInvoice->notes ?? '') . ' | Updated after payment simulation on ' . now()->format('Y-m-d H:i:s'),
                ]);

                Log::info('Invoice updated during payment simulation', [
                    'invoice_id' => $existingInvoice->id,
                    'payment_id' => $payment->id,
                    'new_status' => $existingInvoice->status
                ]);
            }

            // Create success notification untuk user
            Notification::create([
                'user_id' => $payment->booking->user_id,
                'title' => 'Pembayaran Berhasil (Simulasi)',
                'message' => 'Pembayaran untuk booking ' . $payment->booking->booking_code . ' berhasil diproses melalui simulasi. Invoice telah dibuat otomatis.',
                'type' => 'success',
                'link' => '/user/payments/' . $payment->id,
                'is_read' => false,
            ]);

            // Notify admin
            Notification::create([
                'user_id' => 1, // Admin ID
                'title' => 'Pembayaran Midtrans Berhasil (Simulasi)',
                'message' => 'Pembayaran ' . $payment->payment_code . ' via Midtrans berhasil diproses melalui simulasi. Invoice telah dibuat/diupdate otomatis.',
                'type' => 'success',
                'link' => '/admin/payments/' . $payment->id,
                'is_read' => false,
            ]);

            DB::commit();

            return redirect()->route('user.payments.show', $payment->id)
                ->with('success', 'Simulasi pembayaran berhasil! Pembayaran telah dikonfirmasi dan invoice telah dibuat/diupdate otomatis.');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Payment simulation error: ' . $e->getMessage(), [
                'payment_id' => $payment->id,
                'booking_id' => $payment->booking_id ?? null,
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()->with('error', 'Terjadi kesalahan saat simulasi pembayaran: ' . $e->getMessage());
        }
    }

    // TAMBAHKAN method ini di PaymentController
    public function checkStatus(Payment $payment)
    {
        // Pastikan user hanya bisa check payment miliknya
        if ($payment->booking->user_id !== auth()->id()) {
            abort(403);
        }

        return response()->json([
            'status' => $payment->status,
            'payment_code' => $payment->payment_code,
            'updated_at' => $payment->updated_at->toISOString()
        ]);
    }

    /**
     * Simulate payment failure for development/demo purposes
     */
    public function simulatePaymentFailure($paymentId)
    {
        if (!app()->environment('local')) {
            abort(403, 'Simulasi pembayaran hanya tersedia di environment local');
        }

        $userId = Auth::id();
        $payment = Payment::whereHas('booking', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->with(['booking'])->findOrFail($paymentId);

        if ($payment->payment_method !== 'midtrans' || $payment->status !== 'pending') {
            return redirect()->back()->with('error', 'Simulasi hanya bisa dilakukan untuk pembayaran Midtrans yang pending.');
        }

        DB::beginTransaction();

        try {
            // Simulasi response gagal dari Midtrans
            $simulatedResponse = [
                'status_code' => '400',
                'status_message' => 'Transaction failed',
                'transaction_id' => 'test-failed-' . time(),
                'order_id' => $payment->midtrans_order_id,
                'payment_type' => 'qris',
                'transaction_time' => now()->toISOString(),
                'transaction_status' => 'deny',
                'fraud_status' => 'deny',
                'gross_amount' => (string) $payment->amount,
                'currency' => 'IDR',
                'simulated' => true,
            ];

            // Update payment dengan status gagal
            $payment->update([
                'status' => 'cancelled',
                'midtrans_transaction_id' => $simulatedResponse['transaction_id'],
                'midtrans_transaction_status' => 'deny',
                'midtrans_payment_type' => 'qris',
                'midtrans_response' => array_merge($payment->midtrans_response ?? [], $simulatedResponse),
            ]);

            // Create notification
            Notification::create([
                'user_id' => $payment->booking->user_id,
                'title' => 'Pembayaran Gagal (Simulasi)',
                'message' => 'Pembayaran untuk booking ' . $payment->booking->booking_code . ' gagal diproses melalui simulasi.',
                'type' => 'error',
                'link' => '/user/payments/' . $payment->id,
                'is_read' => false,
            ]);

            DB::commit();

            return redirect()->route('user.payments.show', $payment->id)
                ->with('error', 'Simulasi pembayaran gagal! Pembayaran dibatalkan.');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat simulasi pembayaran gagal.');
        }
    }
    // GANTI method forceUpdateSandbox yang udah ada dengan ini:

    public function forceUpdateSandbox($paymentId)
    {
        if (!app()->environment('local')) {
            return response()->json(['success' => false, 'message' => 'Hanya untuk local']);
        }

        $userId = Auth::id();
        $payment = Payment::whereHas('booking', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->with(['booking.invoice'])->findOrFail($paymentId);

        DB::beginTransaction();
        try {
            // Update payment jadi paid
            $payment->update(['status' => 'paid']);

            // Update booking jadi confirmed
            $payment->booking->update(['status' => 'confirmed']);

            // Update invoice jadi paid
            $invoice = $payment->booking->invoice;
            if ($invoice) {
                $invoice->update([
                    'status' => 'paid',
                    'paid_amount' => $payment->amount,
                    'remaining_amount' => 0
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Payment, booking, dan invoice updated'
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal update: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Process Midtrans payment - UNCHANGED
     */
    protected function processMidtransPayment($booking, $amount, $request)
    {
        try {
            $payment = $this->paymentService->initializeMidtransPayment($booking, $amount, $request->only(['payment_date', 'notes']));
            return redirect()->route('user.payments.midtrans.pay', $payment->id);
        } catch (Exception $e) {
            Log::error('Midtrans payment error: ' . $e->getMessage(), [
                'booking_id' => $booking->id,
                'amount' => $amount
            ]);

            return redirect()->back()->with('error', 'Terjadi kesalahan saat memproses pembayaran Midtrans: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Show Midtrans payment page
     */
    public function showMidtransPayment($paymentId)
    {
        $userId = Auth::id();
        $payment = Payment::whereHas('booking', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->with(['booking', 'booking.property'])
            ->findOrFail($paymentId);

        if ($payment->payment_method !== 'midtrans') {
            return redirect()->route('user.payments.show', $payment->id)
                ->with('error', 'Pembayaran ini bukan menggunakan Midtrans.');
        }

        $snapToken = $payment->midtrans_response['snap_token'] ?? null;

        if (!$snapToken) {
            return redirect()->route('user.payments.show', $payment->id)
                ->with('error', 'Token pembayaran tidak valid.');
        }

        return view('user.payments.midtrans', compact('payment', 'snapToken'));
    }

    /**
     * Handle Midtrans callback - finish
     */
    public function midtransFinish(Request $request)
    {
        $orderId = $request->order_id;
        $statusCode = $request->status_code;
        $transactionStatus = $request->transaction_status;

        $payment = Payment::where('midtrans_order_id', $orderId)->first();

        if ($payment) {
            return redirect()->route('user.payments.show', $payment->id)
                ->with('success', 'Pembayaran . Status: ' . $transactionStatus);
        }

        return redirect()->route('user.payments.index')
            ->with('info', 'Pembayaran selesai.');
    }

    /**
     * Handle Midtrans callback - unfinish
     */
    public function midtransUnfinish(Request $request)
    {
        $orderId = $request->order_id;
        $payment = Payment::where('midtrans_order_id', $orderId)->first();

        if ($payment) {
            return redirect()->route('user.payments.show', $payment->id)
                ->with('warning', 'Pembayaran belum selesai. Silakan selesaikan pembayaran Anda.');
        }

        return redirect()->route('user.payments.index')
            ->with('warning', 'Pembayaran belum selesai.');
    }

    /**
     * Handle Midtrans callback - error
     */
    public function midtransError(Request $request)
    {
        $orderId = $request->order_id;
        $payment = Payment::where('midtrans_order_id', $orderId)->first();

        if ($payment) {
            return redirect()->route('user.payments.show', $payment->id)
                ->with('error', 'Terjadi kesalahan dalam pembayaran. Silakan coba lagi.');
        }

        return redirect()->route('user.payments.index')
            ->with('error', 'Terjadi kesalahan dalam pembayaran.');
    }

    /**
     * Handle Midtrans notification/webhook
     */
    public function midtransNotification(Request $request)
    {
        try {
            $payment = $this->paymentService->handleNotification($request->all());

            if (!$payment) {
                return response()->json(['status' => 'error', 'message' => 'Payment not found'], 404);
            }

            // Generate invoice if paid
            if ($payment->status === 'paid') {
                $this->invoiceService->createOrUpdateFromPayment($payment);
            }

            return response()->json(['status' => 'success']);
        } catch (Exception $e) {
            Log::error('Midtrans notification error: ' . $e->getMessage(), [
                'request' => $request->all()
            ]);

            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified payment.
     */
    public function show($id)
    {
        $userId = Auth::id();
        $payment = Payment::whereHas('booking', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->with(['booking', 'booking.property', 'verifier', 'paymentAccount'])
            ->findOrFail($id);

        return view('user.payments.show', compact('payment'));
    }







    /**
     * Simulate payment failure (Sandbox Development Only)
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function simulateFailure($id)
    {
        // Security check
        if (!app()->environment('local', 'staging', 'development')) {
            abort(403, 'Not allowed');
        }

        try {
            $payment = Payment::findOrFail($id);
            $payment->update([
                'status' => 'failed',
                'midtrans_transaction_status' => 'deny',
                'midtrans_transaction_id' => 'SANDBOX-FAIL-' . Str::random(10),
            ]);

            $this->notificationService->create(
                $payment->booking->user_id,
                'Pembayaran Gagal (Simulasi)',
                'Simulasi: Pembayaran untuk booking ' . $payment->booking->booking_code . ' gagal.',
                'error',
                '/user/payments/' . $payment->id
            );

            return redirect()->route('user.payments.show', $id)->with('error', 'Simulasi: Pembayaran gagal.');
        } catch (Exception $e) {
            Log::error('Simulation failure error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Simulate payment success (Sandbox Development Only)
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function simulateSuccess($id)
    {
        // Security check
        if (!app()->environment('local', 'staging', 'development')) {
            abort(403, 'Not allowed');
        }

        try {
            $payment = Payment::findOrFail($id);

            DB::transaction(function () use ($payment) {
                $payment->update([
                    'status' => 'paid',
                    'payment_type' => 'bank_transfer',
                    'midtrans_transaction_id' => 'SANDBOX-' . Str::random(10),
                    'midtrans_transaction_status' => 'settlement',
                    'midtrans_order_id' => $payment->payment_code,
                    'payment_date' => now(),
                ]);

                if ($payment->booking) {
                    $payment->booking->update(['status' => 'confirmed']);
                }

                // Generate invoice using service
                $this->invoiceService->createOrUpdateFromPayment($payment);

                $this->notificationService->create(
                    $payment->booking->user_id,
                    'Pembayaran Berhasil (Simulasi)',
                    'Simulasi: Pembayaran untuk booking ' . $payment->booking->booking_code . ' berhasil.',
                    'success',
                    '/user/payments/' . $payment->id
                );
            });

            return redirect()->route('user.payments.show', $id)->with('success', 'Simulasi: Pembayaran berhasil.');
        } catch (Exception $e) {
            Log::error('Simulation success error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Show invoice details for a specific booking
     *
     * @param  int  $bookingId
     * @return \Illuminate\Contracts\View\View
     */
    public function invoice($bookingId)
    {
        $userId = Auth::id();
        $booking = Booking::where('user_id', $userId)
            ->with([
                'property',
                'invoice',
                'payments' => function ($query) {
                    $query->orderBy('created_at', 'desc');
                }
            ])
            ->findOrFail($bookingId);

        return view('user.payments.invoice', compact('booking'));
    }

    /**
     * Generate and download PDF invoice for a booking
     *
     * @param  int  $bookingId
     * @return \Illuminate\Http\Response
     */
    public function downloadPdf($bookingId)
    {
        $userId = Auth::id();
        $booking = Booking::where('user_id', $userId)
            ->with([
                'property',
                'invoice',
                'payments' => function ($query) {
                    $query->orderBy('created_at', 'desc');
                },
                'user',
                'user.profile'
            ])
            ->findOrFail($bookingId);

        $pdf = $this->invoiceService->generateInvoicePdf($booking);

        return $pdf->download('invoice-' . $booking->booking_code . '.pdf');
    }

    /**
     * Download payment receipt for a verified payment
     *
     * @param  int  $id
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function downloadReceipt($id)
    {
        $userId = Auth::id();
        $payment = Payment::whereHas('booking', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->with(['booking', 'booking.property', 'verifier', 'paymentAccount'])
            ->findOrFail($id);

        if (!in_array($payment->status, ['verified', 'paid'])) {
            return redirect()->route('user.payments.show', $payment->id)
                ->with('error', 'Only verified or paid payments have receipts.');
        }

        $pdf = $this->invoiceService->generateReceiptPdf($payment);

        return $pdf->download('receipt-' . $payment->payment_code . '.pdf');
    }
}
