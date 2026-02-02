<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Review;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Display a listing of the user's reviews.
     */
    public function index()
    {
        $reviews = Auth::user()->reviews()->with('property')->latest()->paginate(10);
        return view('user.reviews.index', compact('reviews'));
    }

    /**
     * Show the form for creating a new review.
     */
    public function create(Request $request)
    {
        $bookingId = $request->booking_id;
        $booking = Booking::where('user_id', Auth::id())
            ->where('id', $bookingId)
            ->where('status', 'completed')
            ->first();

        if (!$booking) {
            return redirect()->route('user.bookings.index')
                ->with('error', 'You can only review properties from completed bookings.');
        }

        // Check if review already exists
        $existingReview = Review::where('booking_id', $bookingId)
            ->where('user_id', Auth::id())
            ->first();

        if ($existingReview) {
            return redirect()->route('user.reviews.edit', $existingReview->id)
                ->with('info', 'You have already reviewed this booking. You can edit your review.');
        }

        $property = $booking->property;
        return view('user.reviews.create', compact('booking', 'property'));
    }

    /**
     * Store a newly created review in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'required|min:10|max:1000',
        ]);

        // Verify this booking belongs to the authenticated user and is completed
        $booking = Booking::where('id', $request->booking_id)
            ->where('user_id', Auth::id())
            ->where('status', 'completed')
            ->first();

        if (!$booking) {
            return back()->with('error', 'Invalid booking or not eligible for review.');
        }

        // Check if review already exists
        $existingReview = Review::where('booking_id', $request->booking_id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existingReview) {
            return redirect()->route('user.reviews.edit', $existingReview->id)
                ->with('info', 'You have already reviewed this booking. You can edit your review.');
        }

        // Create the review
        $review = Review::create([
            'user_id' => Auth::id(),
            'property_id' => $booking->property_id,
            'booking_id' => $booking->id,
            'rating' => $request->rating,
            'review_text' => $request->review_text,
            'is_published' => true, // Default to published, admin can moderate later
        ]);

        // Optional: Create notification for property owner/admin
        // Notification::create([
        //     'user_id' => $booking->property->creator->id,
        //     'title' => 'New Property Review',
        //     'message' => 'A new review has been submitted for property: ' . $booking->property->name,
        //     'type' => 'info',
        //     'link' => '/admin/reviews/' . $review->id,
        // ]);

        return redirect()->route('user.reviews.index')
            ->with('success', 'Thank you! Your review has been submitted successfully.');
    }

    /**
     * Show a specific review.
     */
    public function show($id)
    {
        $review = Review::where('id', $id)
            ->where('user_id', Auth::id())
            ->with(['property', 'booking'])
            ->firstOrFail();

        return view('user.reviews.show', compact('review'));
    }

    /**
     * Show the form for editing the specified review.
     */
    public function edit($id)
    {
        $review = Review::where('id', $id)
            ->where('user_id', Auth::id())
            ->with(['property', 'booking'])
            ->firstOrFail();

        return view('user.reviews.edit', compact('review'));
    }

    /**
     * Update the specified review in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'required|min:10|max:1000',
        ]);

        $review = Review::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $review->update([
            'rating' => $request->rating,
            'review_text' => $request->review_text,
            // Reset to published if it was unpublished by admin
            'is_published' => true,
        ]);

        return redirect()->route('user.reviews.index')
            ->with('success', 'Your review has been updated successfully.');
    }

    /**
     * Remove the specified review from storage.
     */
    public function destroy($id)
    {
        $review = Review::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $review->delete();

        return redirect()->route('user.reviews.index')
            ->with('success', 'Your review has been deleted successfully.');
    }

    /**
     * Display reviews for a specific property.
     */
    public function propertyReviews($propertyId)
    {
        $property = Property::findOrFail($propertyId);
        $reviews = $property->reviews()
            ->where('is_published', true)
            ->with('user')
            ->latest()
            ->paginate(10);

        return view('user.reviews.property-reviews', compact('property', 'reviews'));
    }

    /**
     * Get bookings eligible for review.
     */
    public function eligibleBookings()
    {
        $eligibleBookings = Booking::where('user_id', Auth::id())
            ->where('status', 'completed')
            ->whereDoesntHave('review')
            ->with('property')
            ->get();

        return response()->json($eligibleBookings);
    }
}
