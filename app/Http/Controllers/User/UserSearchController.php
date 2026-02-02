<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserSearchController extends Controller
{
    /**
     * Handle global search from navbar
     */
    public function search(Request $request)
    {
        $query = $request->get('query');

        if (empty($query)) {
            return back();
        }

        // 1. Check if it matches a Booking Code (Exact Match)
        // Only search user's own bookings
        $booking = Booking::where('user_id', Auth::id())
            ->where('booking_code', $query)
            ->first();

        if ($booking) {
            return redirect()->route('user.bookings.show', $booking->id);
        }

        // 2. Check if it matches a Payment ID (Exact Match)
        // Assuming Payment has similar logic, but let's stick to properties if no booking found.

        // 3. Fallback: Search Properties
        // Redirect to property index with search parameter
        return redirect()->route('user.properties.index', ['search' => $query]);
    }
}
