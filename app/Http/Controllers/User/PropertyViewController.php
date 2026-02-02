<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Amenity;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PropertyViewController extends Controller
{
    /**
     * Display a listing of available properties.
     */
    public function index(Request $request)
    {
        $query = Property::with(['images', 'amenities'])
            ->where('status', 'available');

        // Search & filtering
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        // City filter
        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        // Type filter
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Price range filter
        if ($request->filled('min_price')) {
            $query->where('monthly_price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('monthly_price', '<=', $request->max_price);
        }

        // Bedrooms filter
        if ($request->filled('bedrooms')) {
            $query->where('bedrooms', '>=', $request->bedrooms);
        }

        // Bathrooms filter
        if ($request->filled('bathrooms')) {
            $query->where('bathrooms', '>=', $request->bathrooms);
        }

        // Amenities filter
        if ($request->filled('amenities')) {
            $amenities = $request->amenities;
            $query->whereHas('amenities', function ($q) use ($amenities) {
                $q->whereIn('amenities.id', $amenities);
            }, '=', count($amenities));
        }

        // Features filter
        if ($request->has('is_furnished')) {
            $query->where('is_furnished', true);
        }
        if ($request->has('has_ac')) {
            $query->where('has_ac', true);
        }
        if ($request->has('has_wifi')) {
            $query->where('has_wifi', true);
        }
        if ($request->has('has_parking')) {
            $query->where('has_parking', true);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');

        // Only allow specific columns to be sorted
        $allowedSortColumns = [
            'created_at', 'monthly_price', 'size', 'bedrooms'
        ];

        if (!in_array($sortBy, $allowedSortColumns)) {
            $sortBy = 'created_at';
        }

        $query->orderBy($sortBy, $sortDir === 'asc' ? 'asc' : 'desc');

        // Get cities for filter dropdown
        $cities = Property::where('status', 'available')
            ->select('city')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        // Get property types for filter dropdown
        $propertyTypes = Property::where('status', 'available')
            ->select('type')
            ->distinct()
            ->orderBy('type')
            ->pluck('type');

        // Get amenities for filter checkboxes
        $amenities = Amenity::orderBy('name')->get();

        // Paginate results
        $properties = $query->paginate(9);

        // Calculate average ratings
        foreach ($properties as $property) {
            $property->average_rating = $property->reviews()->avg('rating') ?? 0;
            $property->reviews_count = $property->reviews()->count();
        }

        return view('user.property.index', compact(
            'properties',
            'cities',
            'propertyTypes',
            'amenities'
        ));
    }

    /**
     * Display the specified property details.
     */
    public function show($id)
    {
        $property = Property::with(['images', 'amenities', 'reviews.user'])
            ->findOrFail($id);

        // Check if property is available for viewing
        if ($property->status !== 'available' && !Auth::user()->bookings()->where('property_id', $property->id)->exists()) {
            return redirect()->route('user.properties.index')
                ->with('error', 'This property is not available for viewing.');
        }

        // Calculate average rating
        $averageRating = $property->reviews()->avg('rating') ?? 0;
        $reviewsCount = $property->reviews()->count();

        // Get rating breakdown
        $ratingBreakdown = [];
        for ($i = 5; $i >= 1; $i--) {
            $count = $property->reviews()->where('rating', $i)->count();
            $percentage = $reviewsCount > 0 ? ($count / $reviewsCount) * 100 : 0;
            $ratingBreakdown[$i] = [
                'count' => $count,
                'percentage' => $percentage
            ];
        }

        // Check if the user has already booked this property
        $userHasBooked = false;
        $canReview = false;
        $userReview = null;

        if (Auth::check()) {
            $user = Auth::user();

            // Check if user has active or completed booking for this property
            $userHasBooked = $user->bookings()
                ->where('property_id', $property->id)
                ->whereIn('status', ['confirmed', 'completed'])
                ->exists();

            // Check if user can leave a review (has completed booking and hasn't reviewed yet)
            $completedBooking = $user->bookings()
                ->where('property_id', $property->id)
                ->where('status', 'completed')
                ->first();

            if ($completedBooking) {
                $userReview = Review::where('user_id', $user->id)
                    ->where('property_id', $property->id)
                    ->first();

                $canReview = !$userReview;
            }
        }

        // Find similar properties (same city, similar price range)
        $similarProperties = Property::with(['images'])
            ->where('id', '!=', $property->id)
            ->where('status', 'available')
            ->where('city', $property->city)
            ->whereBetween('monthly_price', [
                $property->monthly_price * 0.7,
                $property->monthly_price * 1.3
            ])
            ->limit(3)
            ->get();

        foreach ($similarProperties as $similarProperty) {
            $similarProperty->average_rating = $similarProperty->reviews()->avg('rating') ?? 0;
        }

        return view('user.property.show', compact(
            'property',
            'averageRating',
            'reviewsCount',
            'ratingBreakdown',
            'userHasBooked',
            'canReview',
            'userReview',
            'similarProperties'
        ));
    }

    /**
     * Display property availability calendar
     */
    public function availability($id)
    {
        $property = Property::findOrFail($id);

        // If property is not available, redirect back
        if ($property->status !== 'available') {
            return redirect()->route('user.properties.show', $property->id)
                ->with('error', 'This property is not available for booking.');
        }

        // Get all confirmed bookings for this property
        $bookings = Booking::where('property_id', $property->id)
            ->where('status', 'confirmed')
            ->select('start_date', 'end_date')
            ->get();

        $bookedDates = [];

        foreach ($bookings as $booking) {
            $startDate = \Carbon\Carbon::parse($booking->start_date);
            $endDate = \Carbon\Carbon::parse($booking->end_date);

            // Add all dates between start and end to bookedDates array
            while ($startDate->lte($endDate)) {
                $bookedDates[] = $startDate->format('Y-m-d');
                $startDate->addDay();
            }
        }

        return view('user.property.availability', compact('property', 'bookedDates'));
    }

    /**
     * Quick search properties (for AJAX requests)
     */
    public function quickSearch(Request $request)
    {
        $query = $request->get('query');

        if (empty($query)) {
            return response()->json([]);
        }

        $properties = Property::where('status', 'available')
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('address', 'like', "%{$query}%")
                  ->orWhere('city', 'like', "%{$query}%");
            })
            ->with('images')
            ->limit(5)
            ->get()
            ->map(function ($property) {
                return [
                    'id' => $property->id,
                    'name' => $property->name,
                    'address' => $property->address . ', ' . $property->city,
                    'price' => $property->monthly_price,
                    'image' => $property->getPrimaryImage() ?
                        Storage::url($property->getPrimaryImage()->image_path) :
                        null,
                    'url' => route('user.properties.show', $property->id)
                ];
            });

        return response()->json($properties);
    }

    /**
     * Show featured properties (for homepage)
     */
    public function featured()
    {
        // Get highest rated properties
        $featuredProperties = Property::with(['images', 'reviews'])
            ->where('status', 'available')
            ->withCount('reviews')
            ->having('reviews_count', '>', 0)
            ->orderByDesc(DB::raw('(SELECT AVG(rating) FROM reviews WHERE property_id = properties.id)'))
            ->limit(6)
            ->get();

        // If not enough rated properties, add recently added properties
        if ($featuredProperties->count() < 6) {
            $recentProperties = Property::with(['images'])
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

        return view('user.property.featured', compact('featuredProperties'));
    }


}
