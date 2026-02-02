<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Booking;
use App\Models\Property;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\User;
use Exception;

class BookingManagementController extends Controller
{
    /**
     * Display a listing of the bookings.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->updateExpiredBookings();
        $status = $request->get('status', '');
        $query = Booking::with(['user', 'property', 'payments']);

        if ($status) {
            $query->where('status', $status);
        }

        $bookings = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.bookings.index', compact('bookings', 'status'));
    }

    /**
     * Display the specified booking.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $booking = Booking::with(['user', 'user.profile', 'property', 'property.images', 'payments', 'invoice'])
            ->findOrFail($id);

        return view('admin.bookings.show', compact('booking'));
    }

    /**
     * Show the form for editing the specified booking.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $booking = Booking::findOrFail($id);
        $properties = Property::where('status', 'available')
            ->orWhere('id', $booking->property_id)
            ->get();
        $users = User::where('role', User::ROLES['User'])->get();

        return view('admin.bookings.edit', compact('booking', 'properties', 'users'));
    }

    /**
     * Update the specified booking in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed',
            'notes' => 'nullable|string',
        ]);

        $oldStatus = $booking->status;

        DB::beginTransaction();

        try {
            $booking->update([
                'status' => $request->status,
                'notes' => $request->notes,
            ]);

            // Handle property status update
            if ($oldStatus !== $request->status) {
                $property = Property::findOrFail($booking->property_id);

                if ($request->status === 'cancelled') {
                    $property->update(['status' => 'available']);

                    // Create notification for user
                    Notification::create([
                        'user_id' => $booking->user_id,
                        'title' => 'Booking Cancelled',
                        'message' => "Your booking for {$property->name} has been cancelled.",
                        'type' => 'warning',
                        'link' => '/user/bookings/' . $booking->id,
                        'is_read' => false,
                    ]);
                } elseif ($request->status === 'confirmed') {
                    // Create notification for user
                    Notification::create([
                        'user_id' => $booking->user_id,
                        'title' => 'Booking Confirmed',
                        'message' => "Your booking for {$property->name} has been confirmed.",
                        'type' => 'success',
                        'link' => '/user/bookings/' . $booking->id,
                        'is_read' => false,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('admin.bookings.show', $booking->id)
                ->with('success', 'Booking updated successfully.');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error updating booking: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Show the confirmation form before destroying a booking.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function confirmDestroy($id)
    {
        $booking = Booking::findOrFail($id);
        return view('admin.bookings.confirm-destroy', compact('booking'));
    }

    /**
     * Remove the specified booking from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);

        DB::beginTransaction();

        try {
            // Update property status back to available
            $property = Property::findOrFail($booking->property_id);
            $property->update(['status' => 'available']);

            $booking->delete();

            // Create notification for user
            Notification::create([
                'user_id' => $booking->user_id,
                'title' => 'Booking Deleted',
                'message' => "Your booking for {$property->name} has been deleted.",
                'type' => 'danger',
                'link' => '/user/bookings',
                'is_read' => false,
            ]);

            DB::commit();

            return redirect()->route('admin.bookings.index')
                ->with('success', 'Booking deleted successfully.');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error deleting booking: ' . $e->getMessage());
        }
    }

    protected function updateExpiredBookings()
    {
        $today = Carbon::now()->format('Y-m-d');

        $expiredBookings = Booking::with(['property'])
            ->where('end_date', '<', $today)
            ->whereIn('status', ['confirmed', 'pending'])
            ->get();

        foreach ($expiredBookings as $booking) {
            $booking->update([
                'status' => 'completed',
                'notes' => ($booking->notes ? $booking->notes . ' | ' : '') . 'Auto-completed on ' . $today
            ]);

            if ($booking->property) {
                $booking->property->update(['status' => 'available']);
            }

            Notification::create([
                'user_id' => $booking->user_id,
                'title' => 'Booking Completed',
                'message' => "Your booking for {$booking->property->name} has been automatically completed.",
                'type' => 'info',
                'link' => '/user/bookings/' . $booking->id,
                'is_read' => false,
            ]);
        }
    }
}
