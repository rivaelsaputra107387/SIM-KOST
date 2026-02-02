<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Booking;
use App\Models\Amenity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __invoke(Request $request)
    {
        // Get all available properties with their images and amenities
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

        // Get unique cities for filter
        $cities = Property::distinct()->pluck('city')->filter()->sort();

        // Get unique property types for filter
        $types = Property::distinct()->pluck('type')->filter()->sort();

        // Get featured properties using improved logic
        $featuredProperties = $this->getFeaturedProperties();

        // PERBAIKAN: Tambahkan variabel bookings untuk user yang login
        $bookings = collect(); // Default empty collection
        $unreadNotificationsCount = 0;
        
        if (Auth::check()) {
            // Get bookings for authenticated user
            $status = $request->query('status', 'all');
            
            $bookingsQuery = Booking::with(['property'])
                ->where('user_id', Auth::id());
            
            if ($status !== 'all') {
                $bookingsQuery->where('status', $status);
            }
            
            $bookings = $bookingsQuery->orderBy('created_at', 'desc')->get();
            
            // Get unread notifications count
            $unreadNotificationsCount = Auth::user()->notifications()
                ->where('is_read', false)
                ->count();
        }

        return view('home', compact(
            'properties', 
            'cities', 
            'types', 
            'featuredProperties',
            'bookings',
            'unreadNotificationsCount'
        ));
    }

    /**
     * Get featured properties based on ratings and recency
     */
    private function getFeaturedProperties()
    {
        // Get highest rated properties
        $featuredProperties = Property::with(['images', 'reviews', 'amenities'])
            ->where('status', 'available')
            ->withCount('reviews')
            ->having('reviews_count', '>', 0)
            ->orderByDesc(DB::raw('(SELECT AVG(rating) FROM reviews WHERE property_id = properties.id)'))
            ->limit(6)
            ->get();

        // If not enough rated properties, add recently added properties
        if ($featuredProperties->count() < 6) {
            $recentProperties = Property::with(['images', 'amenities'])
                ->where('status', 'available')
                ->whereNotIn('id', $featuredProperties->pluck('id'))
                ->orderByDesc('created_at')
                ->limit(6 - $featuredProperties->count())
                ->get();

            $featuredProperties = $featuredProperties->concat($recentProperties);
        }

        // Calculate average ratings for display
        foreach ($featuredProperties as $property) {
            $property->average_rating = $property->reviews()->avg('rating') ?? 0;
            $property->reviews_count = $property->reviews()->count();
        }

        return $featuredProperties;
    }

    public function DetailProperties($id)
    {
        // Get property with all related data
        $property = Property::with([
            'images',
            'amenities',
            'reviews.user.profile',
            'creator'
        ])->findOrFail($id);

        // Get related properties (same city, different property)
        $relatedProperties = Property::with(['images', 'amenities'])
            ->where('city', $property->city)
            ->where('id', '!=', $property->id)
            ->where('status', 'available')
            ->limit(4)
            ->get();

        // Calculate average rating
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