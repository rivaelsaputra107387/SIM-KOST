<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Amenity;
use App\Models\Booking; // ✅ Tambahkan ini
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth; // ✅ Tambahkan ini juga

class HomeController extends Controller
{
    public function __invoke(Request $request)
    {
        $properties = Property::with(['images', 'amenities', 'reviews'])
            ->where('status', 'available')
            ->when($request->search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            })
            ->when($request->type, function ($query, $type) {
                return $query->where('type', $type);
            })
            ->when($request->city, function ($query, $city) {
                return $query->where('city', $city);
            })
            ->when($request->min_price, function ($query, $minPrice) {
                return $query->where('monthly_price', '>=', $minPrice);
            })
            ->when($request->max_price, function ($query, $maxPrice) {
                return $query->where('monthly_price', '<=', $maxPrice);
            })
            ->latest()
            ->paginate(12);

        $cities = Property::distinct()->pluck('city')->filter()->sort();
        $types = Property::distinct()->pluck('type')->filter()->sort();
        $featuredProperties = $this->getFeaturedProperties();

        // ✅ Ambil booking hanya jika user login
        $bookings = [];
        if (Auth::check()) {
            $bookings = Booking::where('user_id', Auth::id())->latest()->get();
        }

        return view('home', compact(
            'properties',
            'cities',
            'types',
            'featuredProperties',
            'bookings' // ✅ Dikirim ke view
        ));
    }

    private function getFeaturedProperties()
    {
        $featuredProperties = Property::with(['images', 'reviews', 'amenities'])
            ->where('status', 'available')
            ->withCount('reviews')
            ->having('reviews_count', '>', 0)
            ->orderByDesc(DB::raw('(SELECT AVG(rating) FROM reviews WHERE property_id = properties.id)'))
            ->limit(6)
            ->get();

        if ($featuredProperties->count() < 6) {
            $recentProperties = Property::with(['images', 'amenities'])
                ->where('status', 'available')
                ->whereNotIn('id', $featuredProperties->pluck('id'))
                ->orderByDesc('created_at')
                ->limit(6 - $featuredProperties->count())
                ->get();

            $featuredProperties = $featuredProperties->concat($recentProperties);
        }

        foreach ($featuredProperties as $property) {
            $property->average_rating = $property->reviews()->avg('rating') ?? 0;
            $property->reviews_count = $property->reviews()->count();
        }

        return $featuredProperties;
    }

    public function DetailProperties($id)
    {
        $property = Property::with([
            'images',
            'amenities',
            'reviews.user.profile',
            'creator'
        ])->findOrFail($id);

        $relatedProperties = Property::with(['images', 'amenities'])
            ->where('city', $property->city)
            ->where('id', '!=', $property->id)
            ->where('status', 'available')
            ->limit(4)
            ->get();

        $averageRating = $property->reviews->avg('rating');
        $totalReviews = $property->reviews->count();

        return view('detail-properties', compact(
            'property',
            'relatedProperties',
            'averageRating',
            'totalReviews'
        ));
    }

    public function faq()
    {
        return view('faq');
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }
}
