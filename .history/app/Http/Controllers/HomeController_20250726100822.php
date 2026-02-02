<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $properties = Property::where('status', 'available')->paginate(12);
        $cities = Property::select('city')->distinct()->get();
        $types = Property::select('type')->distinct()->get();
        $featuredProperties = Property::where('status', 'available')->latest()->take(6)->get();

        // Tambahkan pengambilan data bookings untuk user yang login
        $bookings = Booking::where('user_id', Auth::id())->latest()->get();

        return view('home', compact(
            'properties',
            'cities',
            'types',
            'featuredProperties',
            'bookings'
        ));
    }
}
