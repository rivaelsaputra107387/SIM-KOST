<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Property;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewManagementController extends Controller
{
    /**
     * Display a listing of all reviews.
     */
    public function index(Request $request)
    {
        $query = Review::with(['user', 'property', 'booking']);

        // Filter by property
        if ($request->has('property_id') && $request->property_id) {
            $query->where('property_id', $request->property_id);
        }

        // Filter by rating
        if ($request->has('rating') && $request->rating) {
            $query->where('rating', $request->rating);
        }

        // Filter by publication status
        if ($request->has('status')) {
            if ($request->status === 'published') {
                $query->where('is_published', true);
            } elseif ($request->status === 'unpublished') {
                $query->where('is_published', false);
            }
        }

        // Search by review text
        if ($request->has('search') && $request->search) {
            $query->where('review_text', 'like', '%' . $request->search . '%');
        }

        $reviews = $query->latest()->paginate(15);
        $properties = Property::orderBy('name')->get(); // For filter dropdown

        return view('admin.reviews.index', compact('reviews', 'properties'));
    }

    /**
     * Show the specified review.
     */
    public function show($id)
    {
        $review = Review::with(['user', 'property', 'booking'])->findOrFail($id);
        return view('admin.reviews.show', compact('review'));
    }

    /**
     * Toggle the publication status of a review.
     */
    public function togglePublish($id)
    {
        $review = Review::findOrFail($id);
        $review->is_published = !$review->is_published;
        $review->save();

        // Create notification for the user if review status changed
        $status = $review->is_published ? 'published' : 'unpublished';
        $message = $review->is_published
            ? 'Your review for ' . $review->property->name . ' has been approved and published.'
            : 'Your review for ' . $review->property->name . ' has been unpublished by the administrator.';

        Notification::create([
            'user_id' => $review->user_id,
            'title' => 'Review Status Update',
            'message' => $message,
            'type' => $review->is_published ? 'success' : 'info',
            'link' => '/user/reviews/' . $review->id,
        ]);

        return back()->with('success', 'Review has been ' . $status . ' successfully.');
    }

    /**
     * Remove the specified review from storage.
     */
    public function destroy($id)
    {
        $review = Review::findOrFail($id);

        // Keep reference to user and property for notification
        $userId = $review->user_id;
        $propertyName = $review->property->name;

        $review->delete();

        // Create notification for the user
        Notification::create([
            'user_id' => $userId,
            'title' => 'Review Removed',
            'message' => 'Your review for ' . $propertyName . ' has been removed by the administrator.',
            'type' => 'info',
            'link' => '/user/reviews',
        ]);

        return redirect()->route('admin.reviews.index')
            ->with('success', 'Review has been deleted successfully.');
    }

    /**
     * Display property rating statistics.
     */
    public function statistics()
    {
        // Get properties with their average ratings
        $properties = Property::withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->having('reviews_count', '>', 0)
            ->orderByDesc('reviews_avg_rating')
            ->paginate(15);

        // Get total reviews count
        $totalReviews = Review::count();
        $publishedReviews = Review::where('is_published', true)->count();
        $unpublishedReviews = $totalReviews - $publishedReviews;

        // Get rating distribution
        $ratingDistribution = [
            5 => Review::where('rating', 5)->count(),
            4 => Review::where('rating', 4)->count(),
            3 => Review::where('rating', 3)->count(),
            2 => Review::where('rating', 2)->count(),
            1 => Review::where('rating', 1)->count(),
        ];

        // Get recent reviews
        $recentReviews = Review::with(['user', 'property'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.reviews.statistics', compact(
            'properties',
            'totalReviews',
            'publishedReviews',
            'unpublishedReviews',
            'ratingDistribution',
            'recentReviews'
        ));
    }

    /**
     * Respond to a user review.
     */
    public function respond(Request $request, $id)
    {
        $request->validate([
            'response' => 'required|min:10|max:1000',
        ]);

        $review = Review::findOrFail($id);

        // In a complete implementation, you would have a table for admin responses
        // For now, we'll just create a notification to the user

        Notification::create([
            'user_id' => $review->user_id,
            'title' => 'Response to Your Review',
            'message' => 'Admin has responded to your review for ' . $review->property->name . ': ' . $request->response,
            'type' => 'info',
            'link' => '/user/reviews/' . $review->id,
        ]);

        // In a real implementation, you might save the response to a related table
        // $review->adminResponse()->create([
        //     'admin_id' => Auth::id(),
        //     'response_text' => $request->response,
        // ]);

        return back()->with('success', 'Response has been sent to the user.');
    }

    /**
     * Flag inappropriate reviews for moderation.
     */
    public function flagReview($id)
    {
        $review = Review::findOrFail($id);
        // You would typically add a 'flagged' column to your reviews table
        // For now, we'll just unpublish it
        $review->is_published = false;
        $review->save();

        // Notify the user
        Notification::create([
            'user_id' => $review->user_id,
            'title' => 'Review Flagged',
            'message' => 'Your review for ' . $review->property->name . ' has been flagged for review by our moderation team.',
            'type' => 'warning',
            'link' => '/user/reviews/' . $review->id,
        ]);

        return back()->with('success', 'Review has been flagged and unpublished.');
    }

    /**
     * Filter reviews by specific criteria.
     */
    public function filter(Request $request)
    {
        return $this->index($request);
    }

    /**
     * Export reviews for a property to CSV/Excel.
     * In a real application, this would use Laravel Excel or another package
     */
    public function export(Request $request)
    {
        // Here you would implement the export functionality using a package like Laravel Excel
        // For demonstration purposes, we'll just redirect back with a message

        return back()->with('info', 'Export functionality would be implemented here using Laravel Excel or similar package.');
    }
}
