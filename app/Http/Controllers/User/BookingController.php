<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Booking;
use App\Models\Property;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Notification;
use Exception;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    /**
     * Display a listing of the user's bookings.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Start building the query
        $query = Booking::with(['property.images', 'payments'])
            ->where('user_id', $user->id);

        // Filter by status if provided
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // You could add more filters here if needed
        // For example, filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('start_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('end_date', '<=', $request->date_to);
        }

        // Filter by property name or booking code if search is provided
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhereHas('property', function ($propertyQuery) use ($search) {
                        $propertyQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Get the bookings with pagination
        $bookings = $query->orderByDesc('created_at')->paginate(10);

        // Preserve filters in pagination links
        $bookings->appends($request->all());

        return view('user.booking.index', compact('bookings'));
    }

    /**
     * Show the form for creating a new booking.
     */
    public function create($propertyId)
    {
        // TAMBAHKAN VALIDASI PROFIL DI SINI:
        $user = Auth::user();

        // Cek apakah user sudah memiliki profil lengkap
        if (
            !$user->profile ||
            !$user->profile->phone_number ||
            !$user->profile->address ||
            !$user->profile->city ||
            !$user->profile->province ||
            !$user->profile->id_card_number
        ) {

            return redirect()->route('user.profile.index')
                ->with('error', 'Anda harus melengkapi profil terlebih dahulu sebelum dapat melakukan booking.');
        }

        $property = Property::with(['images', 'amenities'])
            ->findOrFail($propertyId);

        // Check if property is available
        if ($property->status !== 'available') {
            return redirect()->route('user.properties.index')
                ->with('error', 'This property is not available for booking.');
        }

        // Get existing bookings to show unavailable dates
        $bookedDates = [];
        $bookings = Booking::where('property_id', $property->id)
            ->confirmedOrPending()
            ->select('start_date', 'end_date', 'status')
            ->get();


        foreach ($bookings as $booking) {
            $startDate = Carbon::parse($booking->start_date);
            $endDate = Carbon::parse($booking->end_date);

            while ($startDate->lte($endDate)) {
                $bookedDates[] = $startDate->format('Y-m-d');
                $startDate->addDay();
            }
        }

        return view('user.booking.create', compact('property', 'bookedDates'));
    }

    /**
     * Store a newly created booking in storage.
     */
    public function store(Request $request)
    {
        // TAMBAHKAN VALIDASI PROFIL DI SINI JUGA:
        $user = Auth::user();

        // Double check validasi profil
        if (
            !$user->profile ||
            !$user->profile->phone_number ||
            !$user->profile->address ||
            !$user->profile->city ||
            !$user->profile->province ||
            !$user->profile->id_card_number
        ) {

            return redirect()->route('user.profile.index')
                ->with('error', 'Anda harus melengkapi profil terlebih dahulu sebelum dapat melakukan booking.')
                ->withInput();
        }

        // Validate the request
        $validatedData = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'start_date' => 'required|date|after_or_equal:today',
            'duration_months' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Begin transaction
        DB::beginTransaction();

        try {
            $user = Auth::user();
            $property = Property::findOrFail($validatedData['property_id']);

            // Check if property is available
            if ($property->status !== 'available') {
                return redirect()->back()
                    ->with('error', 'This property is no longer available.')
                    ->withInput();
            }

            // Cast critical values and log them for debugging
            $durationMonths = (int)$validatedData['duration_months'];
            $startDate = Carbon::parse($validatedData['start_date']);
            $endDate = $startDate->copy()->addMonths($durationMonths)->subDay();

            // Log values for debugging
            Log::info('Booking calculation details', [
                'start_date' => $startDate->toDateString(),
                'end_date' => $endDate->toDateString(),
                'duration_months' => $durationMonths,
                'property_monthly_price' => $property->monthly_price
            ]);

            // Check for date conflicts
            $conflictingBooking = Booking::where('property_id', $property->id)
                ->where('status', 'confirmed')
                ->where(function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('start_date', [$startDate, $endDate])
                        ->orWhereBetween('end_date', [$startDate, $endDate])
                        ->orWhere(function ($q) use ($startDate, $endDate) {
                            $q->where('start_date', '<', $startDate)
                                ->where('end_date', '>', $endDate);
                        });
                })
                ->exists();

            if ($conflictingBooking) {
                return redirect()->back()
                    ->with('error', 'The selected dates are not available. Please choose different dates.')
                    ->withInput();
            }

            // Calculate total price - HANYA monthly price * duration (tanpa deposit)
            $totalPrice = (float)$property->monthly_price * $durationMonths;

            // Generate unique booking code
            $bookingCode = 'BK-' . strtoupper(Str::random(8));

            // Log booking data before creation
            Log::info('Creating booking with data', [
                'booking_code' => $bookingCode,
                'user_id' => $user->id,
                'property_id' => $property->id,
                'start_date' => $startDate->toDateString(),
                'end_date' => $endDate->toDateString(),
                'duration_months' => $durationMonths,
                'total_price' => $totalPrice
            ]);

            // Create booking - HAPUS deposit_amount
            $booking = Booking::create([
                'booking_code' => $bookingCode,
                'user_id' => $user->id,
                'property_id' => $property->id,
                'start_date' => $startDate->toDateString(),
                'end_date' => $endDate->toDateString(),
                'duration_months' => $durationMonths,
                'total_price' => $totalPrice, // Hanya total sewa bulanan
                'status' => 'pending', // Initial status is pending until payment is verified
                'notes' => $validatedData['notes'],
            ]);

            // Create invoice - HANYA untuk total sewa (tanpa deposit)
            $invoiceNumber = 'INV-' . strtoupper(Str::random(8));

            $invoice = Invoice::create([
                'invoice_number' => $invoiceNumber,
                'booking_id' => $booking->id,
                'user_id' => $user->id,
                'total_amount' => $totalPrice, // Hanya total sewa
                'paid_amount' => 0,
                'remaining_amount' => $totalPrice, // Hanya total sewa
                'status' => 'unpaid',
                'issue_date' => Carbon::now(),
                'notes' => 'Initial booking invoice for monthly rent only'
            ]);

            // Create notification for user
            Notification::create([
                'user_id' => $user->id,
                'title' => 'Booking Created',
                'message' => "Your booking for {$property->name} has been created. Please complete the payment to confirm your booking.",
                'type' => 'info',
                'link' => route('user.bookings.show', $booking->id),
                'is_read' => false
            ]);

            // Create notification for admin
            $adminUsers = DB::table('users')->where('role', 'Admin')->pluck('id');
            foreach ($adminUsers as $adminId) {
                Notification::create([
                    'user_id' => $adminId,
                    'title' => 'New Booking',
                    'message' => "A new booking has been created for {$property->name} by {$user->name}.",
                    'type' => 'info',
                    'link' => route('admin.bookings.show', $booking->id),
                    'is_read' => false
                ]);
            }

            DB::commit();

            return redirect()->route('user.payments.create', $booking->id)
                ->with('success', 'Booking created successfully. Please complete the payment to confirm your booking.');
        } catch (Exception $e) {
            DB::rollBack();
            // Log the detailed error
            Log::error('Booking creation failed: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString(),
                'validated_data' => $validatedData
            ]);

            // Return a more specific error message during development
            if (config('app.debug')) {
                return redirect()->back()
                    ->with('error', 'Error: ' . $e->getMessage())
                    ->withInput();
            }

            return redirect()->back()
                ->with('error', 'An error occurred while creating your booking. Please try again.')
                ->withInput();
        }
    }

    /**
     * Display the specified booking.
     */
    public function show($id)
    {
        $user = Auth::user();

        // Get booking with related data
        $booking = Booking::with([
            'property.images',
            'property.amenities',
            'payments',
            'invoice'
        ])
            ->where('user_id', $user->id)
            ->findOrFail($id);

        // Get status history from payments
        $statusHistory = $booking->payments()
            ->orderBy('created_at')
            ->get()
            ->map(function ($payment) {
                return [
                    'date' => $payment->created_at->format('Y-m-d H:i'),
                    'action' => "Payment {$payment->payment_code} ({$payment->status})",
                    'amount' => $payment->amount,
                    'status' => $payment->status
                ];
            })
            ->toArray();

        // Add booking creation to history
        array_unshift($statusHistory, [
            'date' => $booking->created_at->format('Y-m-d H:i'),
            'action' => 'Booking Created',
            'amount' => null,
            'status' => $booking->status
        ]);

        return view('user.booking.show', compact('booking', 'statusHistory'));
    }

    /**
     * Show payment form for the booking.
     */
    public function showPaymentForm($id)
    {
        $user = Auth::user();

        // Get booking with related data
        $booking = Booking::with(['property.images', 'invoice'])
            ->where('user_id', $user->id)
            ->findOrFail($id);

        // Check if booking is already paid
        if ($booking->invoice->status === 'paid') {
            return redirect()->route('user.bookings.show', $booking->id)
                ->with('info', 'This booking has already been fully paid.');
        }

        // Get bank account information from settings
        $bankAccounts = DB::table('settings')
            ->where('key', 'like', 'bank_account%')
            ->get();

        return view('user.booking.payment', compact('booking', 'bankAccounts'));
    }

    public function cancel($id)
    {
        $user = Auth::user();
        $booking = Booking::where('user_id', $user->id)->findOrFail($id);

        // Check if booking can be cancelled
        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return redirect()->route('user.bookings.show', $booking->id)
                ->with('error', 'Booking ini tidak dapat dibatalkan.');
        }

        // Check grace period - 7 hari sebelum start_date
        $daysUntilStart = Carbon::now()->diffInDays(Carbon::parse($booking->start_date), false);

        if ($booking->status === 'confirmed' && $daysUntilStart <= 7) {
            return redirect()->route('user.bookings.show', $booking->id)
                ->with('error', 'Pembatalan tidak diperbolehkan dalam 7 hari sebelum tanggal mulai. Pembayaran tidak dapat dikembalikan.');
        }

        // TAMBAHAN: Cek jika booking sudah dimulai
        if (Carbon::now()->gte(Carbon::parse($booking->start_date))) {
            return redirect()->route('user.bookings.show', $booking->id)
                ->with('error', 'Booking yang sudah dimulai tidak dapat dibatalkan.');
        }

        DB::beginTransaction();
        try {
            // Update booking dengan alasan pembatalan
            $booking->update([
                'status' => 'cancelled',
                'notes' => ($booking->notes ?? '') . "\nDibatalkan oleh user pada " . Carbon::now()->format('d/m/Y H:i') . ". Pembayaran tidak dikembalikan."
            ]);

            // Update payments jadi non-refundable
            $booking->payments()->update([
                'notes' => 'Pembatalan booking - tidak dapat dikembalikan'
            ]);

             // Create notification for admin
            $adminUsers = DB::table('users')->where('role', 'Admin')->pluck('id');
            foreach ($adminUsers as $adminId) {
                Notification::create([
                    'user_id' => $adminId,
                    'title' => 'Booking Cancelled',
                    'message' => "Booking {$booking->booking_code} has been cancelled by {$user->name}.",
                    'type' => 'warning',
                    'link' => route('admin.bookings.show', $booking->id),
                    'is_read' => false
                ]);
            }

            // Create notification for user
            Notification::create([
                'user_id' => $user->id,
                'title' => 'Booking Cancelled',
                'message' => "Your booking for {$booking->property->name} has been cancelled successfully.",
                'type' => 'info',
                'link' => route('user.bookings.show', $booking->id),
                'is_read' => false
            ]);

            // Update property status if needed
            if ($booking->status === 'confirmed') {
                $booking->property->update([
                    'status' => 'available'
                ]);
            }

            DB::commit();
            return redirect()->route('user.bookings.show', $booking->id)
                ->with('success', 'Booking cancelled successfully.');


        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat membatalkan booking.');
        }
    }
    /**
     * Show write review form for a completed booking.
     */
    public function showReviewForm($id)
    {
        $user = Auth::user();

        // Get booking with related data
        $booking = Booking::with(['property', 'review'])
            ->where('user_id', $user->id)
            ->findOrFail($id);

        // Check if booking is completed and can be reviewed
        if ($booking->status !== 'completed') {
            return redirect()->route('user.bookings.show', $booking->id)
                ->with('error', 'You can only review completed bookings.');
        }

        // Check if user has already reviewed this booking
        if ($booking->review) {
            return redirect()->route('user.bookings.show', $booking->id)
                ->with('error', 'You have already reviewed this booking.');
        }

        return view('user.booking.review', compact('booking'));
    }

    /**
     * Submit a review for a completed booking.
     */
    public function submitReview(Request $request, $id)
    {
        // Validate the request
        $validatedData = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'required|string|min:10|max:1000',
        ]);

        $user = Auth::user();

        // Get booking
        $booking = Booking::with(['property', 'review'])
            ->where('user_id', $user->id)
            ->findOrFail($id);

        // Check if booking is completed and can be reviewed
        if ($booking->status !== 'completed') {
            return redirect()->route('user.bookings.show', $booking->id)
                ->with('error', 'You can only review completed bookings.');
        }

        // Check if user has already reviewed this booking
        if ($booking->review) {
            return redirect()->route('user.bookings.show', $booking->id)
                ->with('error', 'You have already reviewed this booking.');
        }

        // Begin transaction
        DB::beginTransaction();

        try {
            // Create review
            $review = $booking->property->reviews()->create([
                'user_id' => $user->id,
                'booking_id' => $booking->id,
                'rating' => $validatedData['rating'],
                'review_text' => $validatedData['review_text'],
                'is_published' => true,
            ]);

            // Create notification for admin
            $adminUsers = DB::table('users')->where('role', 'Admin')->pluck('id');
            foreach ($adminUsers as $adminId) {
                Notification::create([
                    'user_id' => $adminId,
                    'title' => 'New Property Review',
                    'message' => "A new review has been submitted for property {$booking->property->name} by {$user->name}.",
                    'type' => 'info',
                    'link' => route('admin.reviews.show', $review->id),
                    'is_read' => false
                ]);
            }

            // Create notification for user
            Notification::create([
                'user_id' => $user->id,
                'title' => 'Review Submitted',
                'message' => "Your review for {$booking->property->name} has been submitted successfully.",
                'type' => 'success',
                'link' => route('user.properties.show', $booking->property->id),
                'is_read' => false
            ]);

            DB::commit();

            return redirect()->route('user.reviews.index')
                ->with('success', 'Review submitted successfully. Thank you for your feedback!');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'An error occurred while submitting your review. Please try again.')
                ->withInput();
        }
    }
}
