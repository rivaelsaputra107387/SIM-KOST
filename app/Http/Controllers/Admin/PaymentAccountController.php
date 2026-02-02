<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentAccount;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentAccountController extends Controller
{
    /**
     * Display a listing of the payment accounts.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $paymentAccounts = PaymentAccount::orderBy('is_active', 'desc')
            ->orderBy('bank_name', 'asc')
            ->paginate(10);

        return view('admin.payment-accounts.index', compact('paymentAccounts'));
    }

    /**
     * Show the form for creating a new payment account.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.payment-accounts.create');
    }

    /**
     * Store a newly created payment account in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'bank_name' => 'required|string|max:100',
            'account_number' => 'required|string|max:50',
            'account_name' => 'required|string|max:100',
            'is_active' => 'boolean',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            PaymentAccount::create([
                'bank_name' => $request->bank_name,
                'account_number' => $request->account_number,
                'account_name' => $request->account_name,
                'is_active' => $request->has('is_active'),
                'notes' => $request->notes,
            ]);

            return redirect()->route('admin.payment-accounts.index')
                ->with('success', 'Payment account created successfully');
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Error creating payment account: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified payment account.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $paymentAccount = PaymentAccount::with(['payments' => function($query) {
            $query->where('status', 'verified')
                ->orderBy('payment_date', 'desc')
                ->limit(10);
        }])->findOrFail($id);

        return view('admin.payment-accounts.show', compact('paymentAccount'));
    }

    /**
     * Show the form for editing the specified payment account.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $paymentAccount = PaymentAccount::findOrFail($id);

        return view('admin.payment-accounts.edit', compact('paymentAccount'));
    }

    /**
     * Update the specified payment account in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $paymentAccount = PaymentAccount::findOrFail($id);

        $request->validate([
            'bank_name' => 'required|string|max:100',
            'account_number' => 'required|string|max:50',
            'account_name' => 'required|string|max:100',
            'is_active' => 'boolean',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            $paymentAccount->update([
                'bank_name' => $request->bank_name,
                'account_number' => $request->account_number,
                'account_name' => $request->account_name,
                'is_active' => $request->has('is_active'),
                'notes' => $request->notes,
            ]);

            return redirect()->route('admin.payment-accounts.index')
                ->with('success', 'Payment account updated successfully');
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating payment account: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified payment account from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $paymentAccount = PaymentAccount::findOrFail($id);

        // Check if this account has associated payments
        $hasPayments = $paymentAccount->payments()->exists();

        if ($hasPayments) {
            return redirect()->route('admin.payment-accounts.index')
                ->with('error', 'Cannot delete payment account that has associated payments. Consider deactivating it instead.');
        }

        try {
            $paymentAccount->delete();

            return redirect()->route('admin.payment-accounts.index')
                ->with('success', 'Payment account deleted successfully');
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Error deleting payment account: ' . $e->getMessage());
        }
    }

    /**
     * Toggle the active status of the specified payment account.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function toggleActive($id)
    {
        $paymentAccount = PaymentAccount::findOrFail($id);

        try {
            $paymentAccount->update([
                'is_active' => !$paymentAccount->is_active
            ]);

            $status = $paymentAccount->is_active ? 'activated' : 'deactivated';

            return redirect()->route('admin.payment-accounts.index')
                ->with('success', "Payment account {$status} successfully");
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating payment account status: ' . $e->getMessage());
        }
    }

    /**
     * Display payment statistics for all accounts.
     *
     * @return \Illuminate\Http\Response
     */
    public function statistics()
    {
        // Get total payments per account (verified only)
        $accountStats = DB::table('payments')
            ->join('payment_accounts', 'payments.payment_account_id', '=', 'payment_accounts.id')
            ->select(
                'payment_accounts.id',
                'payment_accounts.bank_name',
                'payment_accounts.account_name',
                'payment_accounts.account_number',
                DB::raw('COUNT(payments.id) as total_payments'),
                DB::raw('SUM(payments.amount) as total_amount')
            )
            ->where('payments.status', 'verified')
            ->groupBy('payment_accounts.id', 'payment_accounts.bank_name', 'payment_accounts.account_name', 'payment_accounts.account_number')
            ->orderBy('total_amount', 'desc')
            ->get();

        // Get monthly payment statistics for the last 12 months
        $startDate = now()->subMonths(11)->startOfMonth();
        $endDate = now()->endOfMonth();

        $monthlyStats = DB::table('payments')
            ->join('payment_accounts', 'payments.payment_account_id', '=', 'payment_accounts.id')
            ->select(
                DB::raw('YEAR(payments.payment_date) as year'),
                DB::raw('MONTH(payments.payment_date) as month'),
                DB::raw('SUM(payments.amount) as monthly_amount')
            )
            ->where('payments.status', 'verified')
            ->whereBetween('payments.payment_date', [$startDate, $endDate])
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        return view('admin.payment-accounts.statistics', compact('accountStats', 'monthlyStats'));
    }
}
