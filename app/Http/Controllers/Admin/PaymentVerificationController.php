<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Booking;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\PaymentAccount;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PaymentVerificationController extends Controller
{
    /**
     * Display a listing of payments for verification.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $status = $request->get('status', '');
        $paymentAccountId = $request->get('payment_account_id', '');

        $query = Payment::with(['booking', 'booking.user', 'booking.property', 'verifier', 'paymentAccount']);

        if ($status) {
            $query->where('status', $status);
        }

        if ($paymentAccountId) {
            $query->where('payment_account_id', $paymentAccountId);
        }

        $payments = $query->orderBy('created_at', 'desc')->paginate(10);

        // Get all payment accounts for filtering
        $paymentAccounts = PaymentAccount::where('is_active', true)->get();

        return view('admin.payments.index', compact('payments', 'status', 'paymentAccounts', 'paymentAccountId'));
    }

    /**
     * Display the specified payment.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $payment = Payment::with([
            'booking',
            'booking.user',
            'booking.user.profile',
            'booking.property',
            'verifier',
            'paymentAccount'
        ])->findOrFail($id);

        return view('admin.payments.show', compact('payment'));
    }

    /**
     * Show the form for verifying a payment.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function verify($id)
    {
        $payment = Payment::with(['booking', 'booking.user', 'booking.property', 'paymentAccount'])
            ->findOrFail($id);

        if ($payment->status !== 'pending') {
            return redirect()->route('admin.payments.show', $payment->id)
                ->with('info', 'This payment has already been processed.');
        }

        return view('admin.payments.verify', compact('payment'));
    }

    /**
     * Process the payment verification.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function processVerification(Request $request, $id)
    {
        $payment = Payment::with(['booking', 'booking.invoice', 'paymentAccount'])
            ->findOrFail($id);

        if ($payment->status !== 'pending') {
            return redirect()->route('admin.payments.show', $payment->id)
                ->with('info', 'This payment has already been processed.');
        }

        $request->validate([
            'status' => 'required|in:verified,rejected',
            'notes' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();

        try {
            // Update payment status
            $payment->status = $request->status;
            $payment->notes = $request->notes;
            $payment->verified_by = Auth::id();
            $payment->verified_at = Carbon::now();
            $payment->save();

            $booking = $payment->booking;
            $invoice = $booking->invoice;

            // If verified, update invoice and booking status
            if ($request->status === 'verified') {
                // Update invoice paid amount
                $paidAmount = $invoice->paid_amount + $payment->amount;
                $remainingAmount = $invoice->total_amount - $paidAmount;

                $invoice->paid_amount = $paidAmount;
                $invoice->remaining_amount = $remainingAmount;

                // Update invoice status
                if ($remainingAmount <= 0) {
                    $invoice->status = 'paid';
                } elseif ($paidAmount > 0) {
                    $invoice->status = 'partially_paid';
                }

                $invoice->save();

                // PERBAIKAN: Update booking status jika masih pending
                if ($booking->status === 'pending') {
                    $booking->status = 'confirmed';
                    $booking->save();
                }

                // Get payment account details for notification
                $paymentAccountInfo = $payment->paymentAccount
                    ? 'to ' . $payment->paymentAccount->bank_name . ' account'
                    : '';

                // Create notification for user
                Notification::create([
                    'user_id' => $booking->user_id,
                    'title' => 'Payment Verified',
                    'message' => "Your payment of " . number_format($payment->amount, 2) . " " . $paymentAccountInfo . " has been verified. Thank you!",
                    'type' => 'success',
                    'link' => '/user/payments/' . $payment->id,
                    'is_read' => false,
                ]);
            } else {
                // Add payment account details to rejection notice if available
                $paymentAccountInfo = $payment->paymentAccount
                    ? 'to ' . $payment->paymentAccount->bank_name . ' account'
                    : '';

                // Create notification for user about rejected payment
                Notification::create([
                    'user_id' => $booking->user_id,
                    'title' => 'Payment Rejected',
                    'message' => "Your payment of " . number_format($payment->amount, 2) . " " . $paymentAccountInfo . " has been rejected. Reason: " . $request->notes,
                    'type' => 'danger',
                    'link' => '/user/payments/' . $payment->id,
                    'is_read' => false,
                ]);
            }

            DB::commit();

            return redirect()->route('admin.payments.show', $payment->id)
                ->with('success', 'Payment ' . $request->status . ' successfully.');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error processing payment: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Search payments by various criteria.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function search(Request $request)
    {
        $query = Payment::with(['booking', 'booking.user', 'booking.property', 'verifier', 'paymentAccount']);

        // Filter by payment code
        if ($request->has('payment_code') && $request->payment_code) {
            $query->where('payment_code', 'like', '%' . $request->payment_code . '%');
        }

        // Filter by booking code
        if ($request->has('booking_code') && $request->booking_code) {
            $query->whereHas('booking', function ($q) use ($request) {
                $q->where('booking_code', 'like', '%' . $request->booking_code . '%');
            });
        }

        // Filter by user name
        if ($request->has('user_name') && $request->user_name) {
            $query->whereHas('booking.user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->user_name . '%');
            });
        }

        // Filter by property name
        if ($request->has('property_name') && $request->property_name) {
            $query->whereHas('booking.property', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->property_name . '%');
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter by payment type
        if ($request->has('payment_type') && $request->payment_type) {
            $query->where('payment_type', $request->payment_type);
        }

        // Filter by payment account
        if ($request->has('payment_account_id') && $request->payment_account_id) {
            $query->where('payment_account_id', $request->payment_account_id);
        }

        // Filter by date range
        if ($request->has('start_date') && $request->start_date) {
            $query->where('payment_date', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->where('payment_date', '<=', $request->end_date);
        }

        // Filter by amount range
        if ($request->has('min_amount') && $request->min_amount) {
            $query->where('amount', '>=', $request->min_amount);
        }

        if ($request->has('max_amount') && $request->max_amount) {
            $query->where('amount', '<=', $request->max_amount);
        }

        $payments = $query->orderBy('created_at', 'desc')->paginate(10);

        // Get all payment accounts for filtering
        $paymentAccounts = PaymentAccount::where('is_active', true)->get();

        return view('admin.payments.search', compact('payments', 'request', 'paymentAccounts'));
    }

    /**
     * Download payment proof attachment.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function downloadProof($id)
    {
        $payment = Payment::findOrFail($id);

        if (!$payment->proof_of_payment) {
            return redirect()->back()->with('error', 'No proof of payment available for this transaction.');
        }

        $filePath = $payment->proof_of_payment;

        if (!Storage::exists($filePath)) {
            return redirect()->back()->with('error', 'The proof of payment file could not be found.');
        }

        $fileName = basename($filePath);

        return Storage::download($filePath, $fileName);
    }

    /**
     * Filter payments by payment account.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function filterByPaymentAccount(Request $request)
    {
        $paymentAccountId = $request->get('payment_account_id');

        $query = Payment::with(['booking', 'booking.user', 'booking.property', 'verifier', 'paymentAccount']);

        if ($paymentAccountId) {
            $query->where('payment_account_id', $paymentAccountId);
        }

        $payments = $query->orderBy('created_at', 'desc')->paginate(10);

        // Get all payment accounts for filtering
        $paymentAccounts = PaymentAccount::where('is_active', true)->get();

        return view('admin.payments.index', compact('payments', 'paymentAccounts', 'paymentAccountId'));
    }
}
