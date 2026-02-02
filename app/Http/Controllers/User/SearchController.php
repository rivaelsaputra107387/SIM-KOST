<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Booking;
use App\Models\User;
use App\Models\Payment;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('query');

        if (empty($query)) {
            return redirect()->back()->with('error', 'Please enter a search term');
        }

        // Search properties
        $properties = Property::where('name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->orWhere('address', 'like', "%{$query}%")
            ->orWhere('city', 'like', "%{$query}%")
            ->orWhere('type', 'like', "%{$query}%")
            ->take(5)
            ->get();

        // Search user's bookings
        $bookings = Booking::where('user_id', Auth::id())
            ->where(function($q) use ($query) {
                $q->where('booking_code', 'like', "%{$query}%")
                  ->orWhere('notes', 'like', "%{$query}%");
            })
            ->take(5)
            ->get();

        // Search user's payments
        $payments = Payment::whereHas('booking', function($q) {
                $q->where('user_id', Auth::id());
            })
            ->where(function($q) use ($query) {
                $q->where('payment_code', 'like', "%{$query}%")
                  ->orWhere('payment_method', 'like', "%{$query}%")
                  ->orWhere('notes', 'like', "%{$query}%");
            })
            ->take(5)
            ->get();

        // Search user's reviews
        $reviews = Review::where('user_id', Auth::id())
            ->where('review_text', 'like', "%{$query}%")
            ->take(5)
            ->get();

        return view('user.search.results', compact(
            'query',
            'properties',
            'bookings',
            'payments',
            'reviews'
        ));
    }
}
