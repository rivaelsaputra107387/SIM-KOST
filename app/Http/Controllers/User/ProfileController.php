<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    /**
     * Display the user's profile.
     */
    public function index()
    {
        $user = Auth::user();
        $profile = $user->profile ?? new UserProfile();

        return view('user.profile.index', compact('user', 'profile'));
    }

    /**
     * Update the user's profile information.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'emergency_contact_name' => 'required|string|max:255',
            'emergency_contact_phone' => 'required|string|max:20',
            'id_card_number' => 'required|string|max:30',
            'id_card_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Update user name
        $user->name = $request->name;
        $user->save();

        // Find or create profile
        $profile = $user->profile;
        if (!$profile) {
            $profile = new UserProfile(['user_id' => $user->id]);
        }

        // Update profile data
        $profile->phone_number = $request->phone_number;
        $profile->address = $request->address;
        $profile->city = $request->city;
        $profile->province = $request->province;
        $profile->postal_code = $request->postal_code;
        $profile->emergency_contact_name = $request->emergency_contact_name;
        $profile->emergency_contact_phone = $request->emergency_contact_phone;
        $profile->id_card_number = $request->id_card_number;
        $profile->notes = $request->notes;

        // Handle ID card image upload
        if ($request->hasFile('id_card_image')) {
            // Delete old file if exists
            if ($profile->id_card_image) {
                Storage::disk('public')->delete($profile->id_card_image);
            }

            $idCardPath = $request->file('id_card_image')->store('id_cards', 'public');
            $profile->id_card_image = $idCardPath;
        }

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old file if exists
            if ($profile->profile_picture) {
                Storage::disk('public')->delete($profile->profile_picture);
            }

            $profilePicPath = $request->file('profile_picture')->store('profile_pictures', 'public');
            $profile->profile_picture = $profilePicPath;
        }

        $profile->save();

        return redirect()->route('user.profile.index')->with('success', 'Profile updated successfully.');
    }

    /**
     * Show the form for changing password.
     */
    public function changePasswordForm()
    {
        return view('user.profile.change-password');
    }

    /**
     * Update the user's password.
     */
    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = Auth::user();

        // Check current password
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()
                ->withErrors(['current_password' => 'The current password is incorrect.'])
                ->withInput();
        }

        // Update password
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('user.profile.index')->with('success', 'Password changed successfully.');
    }

    /**
     * Show user booking history.
     */
    public function bookingHistory()
    {
        $bookings = Auth::user()->bookings()
            ->with(['property', 'payments', 'invoice'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('user.profile.booking-history', compact('bookings'));
    }

    /**
     * Show user payment history.
     */
    public function paymentHistory()
    {
        $payments = Payment::whereHas('booking', function($query) {
                $query->where('user_id', Auth::id());
            })
            ->with(['booking', 'booking.property'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('user.profile.payment-history', compact('payments'));
    }
}
