<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Property;
use App\Models\User;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Get counts for statistics
        $stats = [
            'properties' => Property::count(),
            'users' => User::where('role', 'User')->count(),
            'activeBookings' => Booking::where('status', 'confirmed')->count(),
            'pendingPayments' => Payment::where('status', 'pending')->count(),
            'availableProperties' => Property::where('status', 'available')->count(),
        ];

        // Get revenue statistics
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

      $monthlyRevenue = Payment::whereIn('status', ['verified', 'paid'])
    ->whereMonth('payment_date', $currentMonth)
    ->whereYear('payment_date', $currentYear)
    ->sum('amount');

$yearlyRevenue = Payment::whereIn('status', ['verified', 'paid'])
    ->whereYear('payment_date', $currentYear)
    ->sum('amount');


        // Get recent bookings
        $recentBookings = Booking::with(['user', 'property'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get recent payments
        $recentPayments = Payment::with(['booking.user'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Monthly booking data for chart
        $monthlyBookings = Booking::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('created_at', $currentYear)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month')
            ->toArray();

        // Fill in missing months with zero
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[$i] = $monthlyBookings[$i] ?? 0;
        }

        // Top rated properties with proper average rating calculation
        $topProperties = Property::select('properties.*')
            ->selectRaw('COALESCE(AVG(reviews.rating), 0) as average_rating')
            ->selectRaw('COUNT(reviews.id) as reviews_count')
            ->leftJoin('reviews', 'properties.id', '=', 'reviews.property_id')
            ->where('reviews.is_published', true)
            ->groupBy('properties.id')
            ->having('reviews_count', '>', 0)
            ->orderBy('average_rating', 'desc')
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'monthlyRevenue',
            'yearlyRevenue',
            'recentBookings',
            'recentPayments',
            'chartData',
            'topProperties',
            'currentYear'
        ));
    }
      public function panduan()
    {
        return view('admin.panduan');
    }
}
