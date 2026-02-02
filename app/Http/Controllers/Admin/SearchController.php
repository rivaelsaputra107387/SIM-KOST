<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Booking;
use App\Models\User;
use App\Models\Payment;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('query');

        // Return early if no search query provided
        if (empty($query)) {
            return view('admin.search.results', [
                'query'   => $query,
                'results' => [
                    'properties' => collect(),
                    'bookings'   => collect(),
                    'users'      => collect(),
                    'payments'   => collect(),
                ],
                'total'   => 0
            ]);
        }

        // Search in properties
        $properties = Property::where('name', 'like', "%{$query}%")
            ->orWhere('address', 'like', "%{$query}%")
            ->orWhere('city', 'like', "%{$query}%")
            ->orWhere('type', 'like', "%{$query}%")
            ->limit(3)
            ->get();

        // Search in bookings
        $bookings = Booking::where('booking_code', 'like', "%{$query}%")
            ->orWhereHas('user', function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%");
            })
            ->orWhereHas('property', function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%");
            })
            ->limit(3)
            ->get();

        // Search in users
        $users = User::where('name', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->limit(3)
            ->get();

        // Search in payments
        $payments = Payment::where('payment_code', 'like', "%{$query}%")
            ->orWhere('payment_method', 'like', "%{$query}%")
            ->limit(3)
            ->get();

        // Calculate total results
        $total = $properties->count()
               + $bookings->count()
               + $users->count()
               + $payments->count();

        return view('admin.search.results', [
            'query'   => $query,
            'results' => [
                'properties' => $properties,
                'bookings'   => $bookings,
                'users'      => $users,
                'payments'   => $payments,
            ],
            'total'   => $total
        ]);
    }
}
