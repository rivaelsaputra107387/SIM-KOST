<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\Amenity;
use App\Models\Booking;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PropertyController extends Controller
{
    /**
     * Display a listing of the properties.
     */
    public function index()
    {
        $properties = Property::with(['images', 'amenities', 'creator'])->latest()->paginate(10);
        return view('admin.property.index', compact('properties'));
    }

    /**
     * Show the form for creating a new property.
     */
    public function create()
    {
        $amenities = Amenity::all();
        $propertyTypes = ['Room', 'House', 'Boarding House'];
        $availableStatuses = ['available', 'booked', 'maintenance'];

        // TAMBAHKAN INI:
        $classTypes = [
            'kelas_1' => 'Kelas 1 (Premium)',
            'kelas_2' => 'Kelas 2 (Menengah)',
            'kelas_3' => 'Kelas 3 (Ekonomis)'
        ];

        return view('admin.property.create', compact('amenities', 'propertyTypes', 'availableStatuses', 'classTypes'));
    }

    /**
     * Store a newly created property in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'province' => 'required|string',
            'postal_code' => 'nullable|string',
            'type' => 'required|string',
            'size' => 'required|integer|min:1',
            'bedrooms' => 'required|integer|min:0',
            'bathrooms' => 'required|integer|min:0',
            'monthly_price' => 'required|numeric|min:0',
            'daily_price' => 'required|numeric|min:0', // TAMBAH INI
            'class_type' => 'required|in:kelas_1,kelas_2,kelas_3',
            'status' => 'required|string',
            'available_from' => 'nullable|date',
            'amenities' => 'nullable|array',
            'amenities.*' => 'exists:amenities,id',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
            'is_furnished' => 'nullable|boolean',
            'has_ac' => 'nullable|boolean',
            'has_water_heater' => 'nullable|boolean',
            'has_wifi' => 'nullable|boolean',
            'has_parking' => 'nullable|boolean',
        ]);

        DB::beginTransaction();

        try {
            $property = Property::create([
                'name' => $request->name,
                'description' => $request->description,
                'address' => $request->address,
                'city' => $request->city,
                'province' => $request->province,
                'postal_code' => $request->postal_code,
                'type' => $request->type,
                'size' => $request->size,
                'bedrooms' => $request->bedrooms,
                'bathrooms' => $request->bathrooms,
                'is_furnished' => $request->boolean('is_furnished'),
                'has_ac' => $request->boolean('has_ac'),
                'has_water_heater' => $request->boolean('has_water_heater'),
                'has_wifi' => $request->boolean('has_wifi'),
                'has_parking' => $request->boolean('has_parking'),
                'monthly_price' => $request->monthly_price,
                'daily_price' => $request->daily_price, // TAMBAH INI
                'class_type' => $request->class_type,
                'status' => $request->status,
                'available_from' => $request->available_from,
                'created_by' => Auth::id(),
            ]);

            // Process amenities
            if ($request->has('amenities')) {
                $property->amenities()->attach($request->amenities);
            }

            // Process images
            if ($request->hasFile('images')) {
                $isPrimarySet = false;

                foreach ($request->file('images') as $key => $image) {
                    $path = $image->store('properties', 'public');

                    // Set first image as primary by default
                    $isPrimary = !$isPrimarySet;
                    if ($isPrimary) {
                        $isPrimarySet = true;
                    }

                    PropertyImage::create([
                        'property_id' => $property->id,
                        'image_path' => $path,
                        'is_primary' => $isPrimary,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('admin.properties.index')
                ->with('success', 'Property created successfully.');
        } catch (Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Failed to create property: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified property.
     */
    public function show(Property $property)
    {
        $property->load(['images', 'amenities', 'creator', 'bookings']);

        // Ambil semua booking confirmed atau pending
        $bookings = Booking::where('property_id', $property->id)
            ->confirmedOrPending()
            ->select('start_date', 'end_date', 'status')
            ->get();

        $confirmedDates = [];
        $pendingDates = [];

        foreach ($bookings as $booking) {
            $startDate = \Carbon\Carbon::parse($booking->start_date);
            $endDate = \Carbon\Carbon::parse($booking->end_date);

            while ($startDate->lte($endDate)) {
                $date = $startDate->format('Y-m-d');
                if ($booking->status === 'confirmed') {
                    $confirmedDates[] = $date;
                } elseif ($booking->status === 'pending') {
                    $pendingDates[] = $date;
                }
                $startDate->addDay();
            }
        }

        // Hapus duplikat kalau ada
        $confirmedDates = array_values(array_unique($confirmedDates));
        $pendingDates = array_values(array_unique($pendingDates));

        return view('admin.property.show', compact('property', 'confirmedDates', 'pendingDates'));
    }


    public function edit(Property $property)
    {
        $property->load(['images', 'amenities']);
        $amenities = Amenity::all();
        $propertyTypes = ['Room', 'House', 'Boarding House'];
        $availableStatuses = ['available', 'booked', 'maintenance'];

        // TAMBAHKAN INI:
        $classTypes = [
            'kelas_1' => 'Kelas 1 (Premium)',
            'kelas_2' => 'Kelas 2 (Menengah)',
            'kelas_3' => 'Kelas 3 (Ekonomis)'
        ];

        $selectedAmenities = $property->amenities->pluck('id')->toArray();

        return view('admin.property.edit', compact('property', 'amenities', 'propertyTypes', 'availableStatuses', 'selectedAmenities', 'classTypes'));
    }
    /**
     * Update the specified property in storage.
     */
    public function update(Request $request, Property $property)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'province' => 'required|string',
            'postal_code' => 'nullable|string',
            'type' => 'required|string',
            'size' => 'required|integer|min:1',
            'bedrooms' => 'required|integer|min:0',
            'class_type' => 'required|in:kelas_1,kelas_2,kelas_3', // TAMBAHKAN INI
            'bathrooms' => 'required|integer|min:0',
            'monthly_price' => 'required|numeric|min:0',
            'daily_price' => 'required|numeric|min:0', // TAMBAH INI
            'status' => 'required|string',
            'available_from' => 'nullable|date',
            'amenities' => 'nullable|array',
            'amenities.*' => 'exists:amenities,id',
            'new_images' => 'nullable|array',
            'new_images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
            'is_furnished' => 'sometimes|in:on,off,1,0,true,false',
            'has_ac' => 'sometimes|in:on,off,1,0,true,false',
            'has_water_heater' => 'sometimes|in:on,off,1,0,true,false',
            'has_wifi' => 'sometimes|in:on,off,1,0,true,false',
            'has_parking' => 'sometimes|in:on,off,1,0,true,false',
            'remove_images' => 'nullable|array',
            'remove_images.*' => 'exists:property_images,id',
            'primary_image' => 'nullable|exists:property_images,id',
        ]);

        DB::beginTransaction();

        try {
            $property->update([
                'name' => $request->name,
                'description' => $request->description,
                'address' => $request->address,
                'city' => $request->city,
                'province' => $request->province,
                'postal_code' => $request->postal_code,
                'type' => $request->type,
                'size' => $request->size,
                'bedrooms' => $request->bedrooms,
                'bathrooms' => $request->bathrooms,
                'class_type' => $request->class_type, // TAMBAHKAN INI
                'is_furnished' => $request->has('is_furnished'),
                'has_ac' => $request->has('has_ac'),
                'has_water_heater' => $request->has('has_water_heater'),
                'has_wifi' => $request->has('has_wifi'),
                'has_parking' => $request->has('has_parking'),
                'monthly_price' => $request->monthly_price,
                'daily_price' => $request->daily_price, // TAMBAH INI
                'status' => $request->status,
                'available_from' => $request->available_from,
            ]);

            // Process amenities
            if ($request->has('amenities')) {
                $property->amenities()->sync($request->amenities);
            } else {
                $property->amenities()->detach();
            }

            // Remove images if specified
            if ($request->has('remove_images')) {
                foreach ($request->remove_images as $imageId) {
                    $image = PropertyImage::find($imageId);
                    if ($image) {
                        Storage::disk('public')->delete($image->image_path);
                        $image->delete();
                    }
                }
            }

            // Set primary image
            if ($request->has('primary_image')) {
                PropertyImage::where('property_id', $property->id)
                    ->update(['is_primary' => false]);

                PropertyImage::where('id', $request->primary_image)
                    ->update(['is_primary' => true]);
            }

            // Add new images
            if ($request->hasFile('new_images')) {
                $hasPrimary = $property->images()->where('is_primary', true)->exists();

                foreach ($request->file('new_images') as $image) {
                    $path = $image->store('properties', 'public');

                    // Set first image as primary if no primary image exists
                    $isPrimary = !$hasPrimary;
                    if ($isPrimary) {
                        $hasPrimary = true;
                    }

                    PropertyImage::create([
                        'property_id' => $property->id,
                        'image_path' => $path,
                        'is_primary' => $isPrimary,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('admin.properties.index')
                ->with('success', 'Property updated successfully.');
        } catch (Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Failed to update property: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified property from storage.
     */
    public function destroy(Property $property)
    {
        // CHECK: Cek apakah property memiliki booking aktif
        $activeBookings = $property->bookings()
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($activeBookings) {
            return back()->with('error', 'Property tidak dapat dihapus karena masih memiliki booking aktif. Silakan batalkan atau selesaikan booking terlebih dahulu.');
        }

        // CHECK: Cek apakah ada booking yang masih berjalan (belum completed)
        $ongoingBookings = $property->bookings()
            ->where('status', 'confirmed')
            ->where('end_date', '>=', now()->toDateString())
            ->exists();

        if ($ongoingBookings) {
            return back()->with('error', 'Property tidak dapat dihapus karena masih memiliki booking yang sedang berjalan.');
        }

        DB::beginTransaction();

        try {
            // Delete all associated images from storage
            foreach ($property->images as $image) {
                Storage::disk('public')->delete($image->image_path);
                $image->delete();
            }

            // Remove relationships
            $property->amenities()->detach();

            // Permanently delete the property
            $property->delete();

            DB::commit();

            return redirect()->route('admin.properties.index')
                ->with('success', 'Property berhasil dihapus secara permanen.');
        } catch (Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal menghapus property: ' . $e->getMessage());
        }
    }

    /**
     * Check if property can be deleted (helper method)
     */
    private function canDeleteProperty(Property $property)
    {
        // Cek booking aktif
        $activeBookings = $property->bookings()
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        // Cek booking yang sedang berjalan
        $ongoingBookings = $property->bookings()
            ->where('status', 'confirmed')
            ->where('end_date', '>=', now()->toDateString())
            ->exists();

        return !$activeBookings && !$ongoingBookings;
    }

    /**
     * Get property deletion status (untuk frontend)
     */
    public function getDeletionStatus(Property $property)
    {
        $canDelete = $this->canDeleteProperty($property);
        $reason = '';

        if (!$canDelete) {
            $activeBookings = $property->bookings()
                ->whereIn('status', ['pending', 'confirmed'])
                ->count();

            $ongoingBookings = $property->bookings()
                ->where('status', 'confirmed')
                ->where('end_date', '>=', now()->toDateString())
                ->count();

            if ($activeBookings > 0) {
                $reason = "Terdapat {$activeBookings} booking aktif";
            } elseif ($ongoingBookings > 0) {
                $reason = "Terdapat {$ongoingBookings} booking yang sedang berjalan";
            }
        }

        return [
            'can_delete' => $canDelete,
            'reason' => $reason
        ];
    }
}
