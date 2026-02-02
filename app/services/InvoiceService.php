<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Booking;
use App\Models\Invoice;
use App\Models\PaymentAccount;
use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;
use Illuminate\Support\Facades\Log;

class InvoiceService
{
    /**
     * Create or update invoice from payment
     */
    public function createOrUpdateFromPayment(Payment $payment)
    {
        $existingInvoice = Invoice::where('booking_id', $payment->booking_id)->first();

        if (!$existingInvoice) {
            $invoiceNumber = 'INV-' . date('Ymd') . '-' . str_pad($payment->booking_id, 4, '0', STR_PAD_LEFT);

            return Invoice::create([
                'invoice_number' => $invoiceNumber,
                'booking_id' => $payment->booking_id,
                'user_id' => $payment->booking->user_id,
                'total_amount' => $payment->amount,
                'paid_amount' => $payment->amount,
                'remaining_amount' => 0,
                'status' => 'paid',
                'due_date' => $payment->payment_date,
                'issue_date' => now()->toDateString(),
                'notes' => 'Invoice created automatically after successful payment. Payment Code: ' . $payment->payment_code,
            ]);
        }

        $existingInvoice->update([
            'paid_amount' => $payment->amount,
            'remaining_amount' => max(0, $existingInvoice->total_amount - $payment->amount),
            'status' => $existingInvoice->total_amount <= $payment->amount ? 'paid' : 'partially_paid',
            'notes' => ($existingInvoice->notes ?? '') . ' | Updated after payment on ' . now()->format('Y-m-d H:i:s'),
        ]);

        return $existingInvoice;
    }

    /**
     * Generate PDF Invoice for a booking
     */
    public function generateInvoicePdf(Booking $booking)
    {
        $paymentAccounts = PaymentAccount::where('is_active', true)
            ->orderBy('bank_name')
            ->get();

        $pdf = FacadePdf::loadView('user.payments.pdf_invoice', [
            'booking' => $booking,
            'paymentAccounts' => $paymentAccounts
        ]);

        $pdf->setPaper('a4', 'portrait');

        return $pdf;
    }

    /**
     * Generate PDF Receipt for a payment
     */
    public function generateReceiptPdf(Payment $payment)
    {
        $pdf = FacadePdf::loadView('user.payments.pdf_receipt', [
            'payment' => $payment
        ]);

        $pdf->setPaper('a4', 'portrait');

        return $pdf;
    }
}
