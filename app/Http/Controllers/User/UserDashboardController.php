<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get active bookings - updated status values based on your migration
        $activeBookings = Booking::with('property')
            ->where('user_id', $user->id)
            ->whereIn('status', ['confirmed', 'completed']) // Updated status values
            ->orderBy('start_date', 'asc')
            ->get();

        // Get payment statistics
        $pendingPayments = Payment::whereHas('booking', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
            ->where('status', 'pending')
            ->count();

        // Get pending payments
        $upcomingPayments = Payment::with(['booking.property'])
            ->whereHas('booking', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get unread notifications
        $notifications = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get recent booking history
        $recentBookings = Booking::with('property')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Check if user profile is complete
        $profile = $user->profile; // Assuming you have a profile relationship
        $isProfileComplete = $profile &&
            $profile->phone_number &&
            $profile->address &&
            $profile->emergency_contact_name &&
            $profile->emergency_contact_phone;

        // Calculate statistics for dashboard cards
        $totalBookings = Booking::where('user_id', $user->id)->count();
        $completedBookings = Booking::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();

        $totalPayments = Payment::whereHas('booking', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->count();

        $verifiedPayments = Payment::whereHas('booking', function ($query) use ($user) {
        $query->where('user_id', $user->id);
    })->verifiedOrPaid()->count();


        return view('user.dashboard', compact(
            'activeBookings',
            'pendingPayments',
            'upcomingPayments',
            'notifications',
            'recentBookings',
            'isProfileComplete',
            'totalBookings',
            'completedBookings',
            'totalPayments',
            'verifiedPayments'
        ));
    }

    public function panduan()
    {
        return view('user.panduan');
    }
}
