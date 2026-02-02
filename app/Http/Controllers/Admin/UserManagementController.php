<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        // Hanya ambil user dengan role 'User' saja
        $query = User::with('profile')->where('role', 'User');

        // Search by name or email
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'province' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Create user dengan role 'User' secara default
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'User', // Hardcode role sebagai 'User'
            'password' => Hash::make($request->password),
        ]);

        // Create user profile
        UserProfile::create([
            'user_id' => $user->id,
            'phone_number' => $request->phone_number,
            'address' => $request->address,
            'city' => $request->city,
            'province' => $request->province,
            'postal_code' => $request->postal_code,
        ]);

        // Create notification for new user
        Notification::create([
            'user_id' => $user->id,
            'title' => 'Welcome to Rental Management System',
            'message' => 'Your account has been created successfully. Welcome to our platform!',
            'type' => 'success',
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User has been created successfully.');
    }

    public function show($id)
    {
        // Pastikan hanya user dengan role 'User' yang bisa dilihat
        $user = User::with(['profile', 'bookings.property', 'bookings.payments'])
            ->where('role', 'User')
            ->findOrFail($id);

        // Get user statistics
        $stats = [
            'total_bookings' => $user->bookings->count(),
            'active_bookings' => $user->bookings->where('status', 'confirmed')->count(),
            'completed_bookings' => $user->bookings->where('status', 'completed')->count(),
            'total_payments' => $user->bookings->flatMap->payments->where('status', 'verified')->sum('amount'),
            'pending_payments' => $user->bookings->flatMap->payments->where('status', 'pending')->sum('amount'),
        ];

        return view('admin.users.show', compact('user', 'stats'));
    }

    public function edit($id)
    {
        // Pastikan hanya user dengan role 'User' yang bisa diedit
        $user = User::with('profile')->where('role', 'User')->findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        // Pastikan hanya user dengan role 'User' yang bisa diupdate
        $user = User::where('role', 'User')->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'province' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'id_card_number' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Update user data (tidak mengubah role)
        $user->name = $request->name;
        $user->email = $request->email;
        // $user->role tetap 'User', tidak diubah

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        // Update or create user profile
        $profile = UserProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'phone_number' => $request->phone_number,
                'address' => $request->address,
                'city' => $request->city,
                'province' => $request->province,
                'postal_code' => $request->postal_code,
                'emergency_contact_name' => $request->emergency_contact_name,
                'emergency_contact_phone' => $request->emergency_contact_phone,
                'id_card_number' => $request->id_card_number,
                'notes' => $request->notes,
            ]
        );

        // Handle ID card image upload
        if ($request->hasFile('id_card_image')) {
            $validator = Validator::make($request->all(), [
                'id_card_image' => 'image|mimes:jpeg,png,jpg|max:2048',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            // Delete old image if exists
            if ($profile->id_card_image) {
                Storage::delete('public/' . $profile->id_card_image);
            }

            // Store new image
            $path = $request->file('id_card_image')->store('id_cards', 'public');
            $profile->id_card_image = $path;
            $profile->save();
        }

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            $validator = Validator::make($request->all(), [
                'profile_picture' => 'image|mimes:jpeg,png,jpg|max:2048',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            // Delete old image if exists
            if ($profile->profile_picture) {
                Storage::delete('public/' . $profile->profile_picture);
            }

            // Store new image
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $profile->profile_picture = $path;
            $profile->save();
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'User information has been updated successfully.');
    }

    public function destroy($id)
    {
        // Pastikan hanya user dengan role 'User' yang bisa dihapus
        $user = User::where('role', 'User')->findOrFail($id);

        // Check if user has active bookings
        $activeBookings = Booking::where('user_id', $id)
            ->whereIn('status', ['pending', 'confirmed', 'active'])
            ->exists();

        if ($activeBookings) {
            return redirect()->back()
                ->with('error', 'Cannot delete user with active bookings. Please cancel or complete the bookings first.');
        }

        // Delete user profile images if exist
        $profile = $user->profile;
        if ($profile) {
            if ($profile->id_card_image) {
                Storage::delete('public/' . $profile->id_card_image);
            }
            if ($profile->profile_picture) {
                Storage::delete('public/' . $profile->profile_picture);
            }
        }

        // Delete user (will cascade delete profile and other related data)
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User has been deleted successfully.');
    }

    public function sendReminder($id)
    {
        // Pastikan hanya user dengan role 'User'
        $user = User::where('role', 'User')->findOrFail($id);

        // Get all pending payments
        $pendingPayments = Payment::whereHas('booking', function ($query) use ($id) {
            $query->where('user_id', $id);
        })->where('status', 'pending')
            ->get();

        if ($pendingPayments->isEmpty()) {
            return redirect()->back()
                ->with('info', 'No pending payments found to remind about.');
        }

        // Create notification reminder
        Notification::create([
            'user_id' => $user->id,
            'title' => 'Payment Reminder',
            'message' => 'You have upcoming or overdue payment(s). Please settle them as soon as possible.',
            'type' => 'warning',
            'link' => route('user.payments.index'),
        ]);

        // Update reminder date
        $user->reminder_date = now();
        $user->save();

        return redirect()->back()
            ->with('success', 'Payment reminder has been sent to the user.');
    }

    public function sendMessage(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Pastikan hanya user dengan role 'User'
        $user = User::where('role', 'User')->findOrFail($id);

        // Create notification
        Notification::create([
            'user_id' => $user->id,
            'title' => $request->title,
            'message' => $request->message,
            'type' => 'info',
        ]);

        return redirect()->back()
            ->with('success', 'Message has been sent to the user.');
    }
}
