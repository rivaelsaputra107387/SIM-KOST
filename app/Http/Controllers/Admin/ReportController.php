<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Property;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class ReportController extends Controller
{
    /**
     * Display the financial report dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Get summary data for dashboard
        $totalProperties = Property::count();
        $totalBookings = Booking::count();
        $activeBookings = Booking::where('status', 'confirmed')->count();

        // Update untuk status verified dan paid
        $totalRevenue = Payment::whereIn('status', ['verified', 'paid'])->sum('amount');

        // Get monthly revenue for the past 12 months
        $monthlyRevenue = $this->getMonthlyRevenue();

        // Get payment status summary
        $paymentStatusSummary = $this->getPaymentStatusSummary();

        // Get top performing properties by revenue
        $topPropertiesByRevenue = $this->getTopPropertiesByRevenue();

        return view('admin.reports.index', compact(
            'totalProperties',
            'totalBookings',
            'activeBookings',
            'totalRevenue',
            'monthlyRevenue',
            'paymentStatusSummary',
            'topPropertiesByRevenue'
        ));
    }

    /**
     * Generate detailed financial report by date range with filters.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function financialReport(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'property_id' => 'nullable|exists:properties,id',
            'status' => 'nullable|in:pending,verified,rejected,paid,expired,cancelled,refunded',
        ]);

        $startDate = $request->input('start_date', Carbon::now()->subMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));
        $propertyId = $request->input('property_id');
        $status = $request->input('status');

        // Get all properties for filter dropdown
        $properties = Property::orderBy('name')->get();

        // Query payments with filters
        $payments = $this->getFilteredPayments($startDate, $endDate, $propertyId, $status);

        // Calculate summary statistics
        $totalRevenue = $payments->whereIn('status', ['verified', 'paid'])->sum('amount');
        $totalPending = $payments->where('status', 'pending')->sum('amount');
        $totalRejected = $payments->where('status', 'rejected')->sum('amount');
        $totalExpired = $payments->where('status', 'expired')->sum('amount');
        $totalCancelled = $payments->where('status', 'cancelled')->sum('amount');
        $totalRefunded = $payments->where('status', 'refunded')->sum('amount');

        $totalPayments = $payments->count();
        $verifiedPaidPayments = $payments->whereIn('status', ['verified', 'paid'])->count();
        $pendingPayments = $payments->where('status', 'pending')->count();
        $rejectedPayments = $payments->where('status', 'rejected')->count();
        $expiredPayments = $payments->where('status', 'expired')->count();
        $cancelledPayments = $payments->where('status', 'cancelled')->count();
        $refundedPayments = $payments->where('status', 'refunded')->count();

        // Group by Midtrans payment type
        $paymentsByMidtransType = $payments->whereIn('status', ['verified', 'paid'])
            ->groupBy('midtrans_payment_type')
            ->map(function ($payments) {
                return [
                    'count' => $payments->count(),
                    'total' => $payments->sum('amount'),
                ];
            });

        // Group by property
        $revenueByProperty = $payments->whereIn('status', ['verified', 'paid'])
            ->groupBy('booking.property.name')
            ->map(function ($payments) {
                return [
                    'count' => $payments->count(),
                    'total' => $payments->sum('amount'),
                ];
            })
            ->sortByDesc('total');

        // Monthly trend for the selected period
        $monthlyTrend = $this->getMonthlyTrendForPeriod($startDate, $endDate, $payments->whereIn('status', ['verified', 'paid']));

        return view('admin.reports.financial', compact(
            'payments',
            'properties',
            'startDate',
            'endDate',
            'propertyId',
            'status',
            'totalRevenue',
            'totalPending',
            'totalRejected',
            'totalExpired',
            'totalCancelled',
            'totalRefunded',
            'totalPayments',
            'verifiedPaidPayments',
            'pendingPayments',
            'rejectedPayments',
            'expiredPayments',
            'cancelledPayments',
            'refundedPayments',
            'paymentsByMidtransType',
            'revenueByProperty',
            'monthlyTrend',
        ));
    }

    /**
     * Method untuk mendapatkan payments yang sudah difilter
     */
    private function getFilteredPayments($startDate, $endDate, $propertyId = null, $status = null)
    {
        $paymentsQuery = Payment::with(['booking.user', 'booking.property', 'verifier'])
            ->whereBetween('payment_date', [$startDate, $endDate]);

        // Apply status filter
        if (!empty($status)) {
            $paymentsQuery->where('status', $status);
        }

        // Apply property filter if selected
        if (!empty($propertyId)) {
            $paymentsQuery->whereHas('booking', function ($query) use ($propertyId) {
                $query->where('property_id', $propertyId);
            });
        }

        return $paymentsQuery->orderBy('payment_date', 'desc')->get();
    }

    /**
     * Export financial report as CSV.
     */
    public function exportFinancialCsv(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'property_id' => 'nullable|exists:properties,id',
            'status' => 'nullable|in:pending,verified,rejected,paid,expired,cancelled,refunded',
        ]);

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $propertyId = $request->input('property_id');
        $status = $request->input('status');

        $payments = $this->getFilteredPayments($startDate, $endDate, $propertyId, $status);

        // Get filter descriptions for header
        $filterDescriptions = $this->getFilterDescriptions($propertyId, $status);

        // Generate CSV filename with date range
        $filename = 'laporan_keuangan_' . Carbon::parse($startDate)->format('d-m-Y') . '_' . Carbon::parse($endDate)->format('d-m-Y') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ];

        $callback = function () use ($payments, $startDate, $endDate, $filterDescriptions) {
            $file = fopen('php://output', 'w');

            // Add BOM for UTF-8
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Add report header
            fputcsv($file, ['LAPORAN KEUANGAN LENGKAP']);
            fputcsv($file, ['Periode: ' . Carbon::parse($startDate)->format('d/m/Y') . ' - ' . Carbon::parse($endDate)->format('d/m/Y')]);

            foreach ($filterDescriptions as $description) {
                fputcsv($file, [$description]);
            }

            fputcsv($file, ['Tanggal Export: ' . Carbon::now()->format('d/m/Y H:i:s')]);
            fputcsv($file, []); // Empty row

            // Add column headers
            fputcsv($file, [
                'Tanggal Pembayaran',
                'Kode Pembayaran',
                'Kode Booking',
                'Properti',
                'Penyewa',
                'Tipe Pembayaran',
                'Jumlah (Rp)',
                'Metode Pembayaran (Midtrans)',
                'Order ID Midtrans',
                'Transaction ID Midtrans',
                'Status Transaksi Midtrans',
                'Status',
                'Diverifikasi Oleh',
                'Tanggal Verifikasi',
                'Catatan'
            ]);

            // Add data rows
            $totalAmount = 0;
            $verifiedPaidAmount = 0;
            $pendingAmount = 0;
            $rejectedAmount = 0;
            $expiredAmount = 0;
            $cancelledAmount = 0;
            $refundedAmount = 0;

            foreach ($payments as $payment) {
                $totalAmount += $payment->amount;

                switch ($payment->status) {
                    case 'verified':
                    case 'paid':
                        $verifiedPaidAmount += $payment->amount;
                        break;
                    case 'pending':
                        $pendingAmount += $payment->amount;
                        break;
                    case 'rejected':
                        $rejectedAmount += $payment->amount;
                        break;
                    case 'expired':
                        $expiredAmount += $payment->amount;
                        break;
                    case 'cancelled':
                        $cancelledAmount += $payment->amount;
                        break;
                    case 'refunded':
                        $refundedAmount += $payment->amount;
                        break;
                }

                fputcsv($file, [
                    Carbon::parse($payment->payment_date)->format('d/m/Y'),
                    $payment->payment_code,
                    $payment->booking->booking_code,
                    $payment->booking->property->name,
                    $payment->booking->user->name,
                    ucfirst(str_replace('_', ' ', $payment->payment_type)),
                    number_format($payment->amount, 0, ',', '.'),
                    $payment->midtrans_payment_type ?: 'Midtrans',
                    $payment->midtrans_order_id ?: '-',
                    $payment->midtrans_transaction_id ?: '-',
                    $payment->midtrans_transaction_status ?: '-',
                    ucfirst($payment->status),
                    $payment->verifier ? $payment->verifier->name : '-',
                    $payment->verified_at ? Carbon::parse($payment->verified_at)->format('d/m/Y H:i') : '-',
                    $payment->notes ?: '-',
                ]);
            }

            // Add summary
            fputcsv($file, []); // Empty row
            fputcsv($file, ['RINGKASAN LAPORAN']);
            fputcsv($file, ['Total Transaksi', count($payments)]);
            fputcsv($file, ['Total Nominal', 'Rp ' . number_format($totalAmount, 0, ',', '.')]);
            fputcsv($file, ['Verified/Paid', 'Rp ' . number_format($verifiedPaidAmount, 0, ',', '.')]);
            fputcsv($file, ['Pending', 'Rp ' . number_format($pendingAmount, 0, ',', '.')]);
            fputcsv($file, ['Rejected', 'Rp ' . number_format($rejectedAmount, 0, ',', '.')]);
            fputcsv($file, ['Expired', 'Rp ' . number_format($expiredAmount, 0, ',', '.')]);
            fputcsv($file, ['Cancelled', 'Rp ' . number_format($cancelledAmount, 0, ',', '.')]);
            fputcsv($file, ['Refunded', 'Rp ' . number_format($refundedAmount, 0, ',', '.')]);

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Export financial report as PDF.
     */
    public function exportFinancialPdf(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'property_id' => 'nullable|exists:properties,id',
            'status' => 'nullable|in:pending,verified,rejected,paid,expired,cancelled,refunded',
        ]);

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $propertyId = $request->input('property_id');
        $status = $request->input('status');

        $payments = $this->getFilteredPayments($startDate, $endDate, $propertyId, $status);

        // Get filter descriptions
        $filterDescriptions = $this->getFilterDescriptions($propertyId, $status);

        // Calculate summary statistics
        $totalRevenue = $payments->whereIn('status', ['verified', 'paid'])->sum('amount');
        $totalPending = $payments->where('status', 'pending')->sum('amount');
        $totalRejected = $payments->where('status', 'rejected')->sum('amount');
        $totalExpired = $payments->where('status', 'expired')->sum('amount');
        $totalCancelled = $payments->where('status', 'cancelled')->sum('amount');
        $totalRefunded = $payments->where('status', 'refunded')->sum('amount');

        // Group by Midtrans payment type
        $paymentsByMidtransType = $payments->whereIn('status', ['verified', 'paid'])
            ->groupBy('midtrans_payment_type')
            ->map(function ($payments) {
                return [
                    'count' => $payments->count(),
                    'total' => $payments->sum('amount'),
                ];
            });

        // Generate PDF
        $pdf = FacadePdf::loadView('admin.reports.financial_pdf', compact(
            'payments',
            'startDate',
            'endDate',
            'filterDescriptions',
            'totalRevenue',
            'totalPending',
            'totalRejected',
            'totalExpired',
            'totalCancelled',
            'totalRefunded',
            'paymentsByMidtransType'
        ));

        // Set paper size and orientation
        $pdf->setPaper('A4', 'portrait');

        $filename = 'laporan_keuangan_' . Carbon::parse($startDate)->format('d-m-Y') . '_' . Carbon::parse($endDate)->format('d-m-Y') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Method untuk mendapatkan deskripsi filter yang aktif
     */
    private function getFilterDescriptions($propertyId, $status)
    {
        $descriptions = [];

        if (!empty($propertyId)) {
            $property = Property::find($propertyId);
            $descriptions[] = 'Properti: ' . ($property ? $property->name : 'Unknown');
        }

        if (!empty($status)) {
            $descriptions[] = 'Status: ' . ucfirst($status);
        }

        if (empty($descriptions)) {
            $descriptions[] = 'Filter: Semua Data';
        }

        return $descriptions;
    }

    /**
     * Get monthly revenue for the past 12 months.
     */
    private function getMonthlyRevenue()
    {
        $startDate = Carbon::now()->subMonths(11)->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();

        $monthlyRevenue = Payment::whereIn('status', ['verified', 'paid'])
            ->where('payment_date', '>=', $startDate)
            ->where('payment_date', '<=', $endDate)
            ->select(
                DB::raw('YEAR(payment_date) as year'),
                DB::raw('MONTH(payment_date) as month'),
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        // Format data for chart.js
        $months = [];
        $revenue = [];

        // Initialize array with all months (including those without data)
        for ($i = 0; $i < 12; $i++) {
            $date = Carbon::now()->subMonths(11 - $i)->startOfMonth();
            $months[] = $date->format('M Y');
            $revenue[] = 0; // Default to 0
        }

        // Fill in actual data
        foreach ($monthlyRevenue as $item) {
            $date = Carbon::createFromDate($item->year, $item->month, 1);
            $monthIndex = Carbon::now()->subMonths(11)->startOfMonth()->diffInMonths($date);

            if ($monthIndex >= 0 && $monthIndex < 12) {
                $revenue[$monthIndex] = (float) $item->total;
            }
        }

        return [
            'labels' => $months,
            'data' => $revenue
        ];
    }

    /**
     * Get monthly trend for specific period.
     */
    private function getMonthlyTrendForPeriod($startDate, $endDate, $payments)
    {
        $start = Carbon::parse($startDate)->startOfMonth();
        $end = Carbon::parse($endDate)->endOfMonth();

        $monthlyData = [];
        $current = $start->copy();

        while ($current <= $end) {
            $monthPayments = $payments->filter(function ($payment) use ($current) {
                $paymentDate = Carbon::parse($payment->payment_date);
                return $paymentDate->year == $current->year && $paymentDate->month == $current->month;
            });

            $monthlyData[] = [
                'month' => $current->format('M Y'),
                'total' => $monthPayments->sum('amount'),
                'count' => $monthPayments->count()
            ];

            $current->addMonth();
        }

        return $monthlyData;
    }

    /**
     * Get payment status summary.
     */
    private function getPaymentStatusSummary()
    {
        $pendingPayments = Payment::where('status', 'pending')->count();
        $verifiedPaidPayments = Payment::whereIn('status', ['verified', 'paid'])->count();
        $rejectedPayments = Payment::where('status', 'rejected')->count();
        $expiredPayments = Payment::where('status', 'expired')->count();
        $cancelledPayments = Payment::where('status', 'cancelled')->count();
        $refundedPayments = Payment::where('status', 'refunded')->count();

        return [
            'pending' => $pendingPayments,
            'verified_paid' => $verifiedPaidPayments,
            'rejected' => $rejectedPayments,
            'expired' => $expiredPayments,
            'cancelled' => $cancelledPayments,
            'refunded' => $refundedPayments,
        ];
    }

    /**
     * Get top performing properties by revenue.
     */
    private function getTopPropertiesByRevenue()
    {
        return Payment::with(['booking.property'])
            ->whereIn('status', ['verified', 'paid'])
            ->where('payment_date', '>=', Carbon::now()->subMonths(6))
            ->get()
            ->groupBy('booking.property.name')
            ->map(function ($payments) {
                return [
                    'property_name' => $payments->first()->booking->property->name,
                    'total_revenue' => $payments->sum('amount'),
                    'payment_count' => $payments->count()
                ];
            })
            ->sortByDesc('total_revenue')
            ->take(10);
    }

    /**
     * Generate PDF invoice for a specific booking.
     */
    public function generateInvoice($id)
    {
        $invoice = Invoice::with(['booking.property', 'booking.user', 'user'])
            ->findOrFail($id);

        $payments = Payment::where('booking_id', $invoice->booking_id)
            ->whereIn('status', ['verified', 'paid'])
            ->orderBy('payment_date')
            ->get();

        $pdf = FacadePdf::loadView('admin.reports.invoice_pdf', compact('invoice', 'payments'));

        return $pdf->download('invoice-' . $invoice->invoice_number . '.pdf');
    }
}
