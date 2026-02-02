<!-- <?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Amenity;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AmenityController extends Controller
{
    /**
     * Display a listing of the amenities.
     */
    public function index()
    {
        $amenities = Amenity::latest()->paginate(15);
        return view('admin.amenity.index', compact('amenities'));
    }

    /**
     * Show the form for creating a new amenity.
     */
    public function create()
    {
        return view('admin.amenity.create');
    }

    /**
     * Store a newly created amenity in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:amenities',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:1024',
        ]);

        try {
            $iconPath = null;
            if ($request->hasFile('icon')) {
                $iconPath = $request->file('icon')->store('amenities/icons', 'public');
            }

            Amenity::create([
                'name' => $request->name,
                'icon' => $iconPath,
            ]);

            return redirect()->route('admin.amenities.index')
                ->with('success', 'Amenity created successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to create amenity: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified amenity.
     */
    public function show(Amenity $amenity)
    {
        $amenity->load('properties');
        return view('admin.amenity.show', compact('amenity'));
    }

    /**
     * Show the form for editing the specified amenity.
     */
    public function edit(Amenity $amenity)
    {
        return view('admin.amenity.edit', compact('amenity'));
    }

    /**
     * Update the specified amenity in storage.
     */
    public function update(Request $request, Amenity $amenity)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:amenities,name,' . $amenity->id,
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:1024',
        ]);

        try {
            $iconPath = $amenity->icon;

            if ($request->hasFile('icon')) {
                // Delete old icon if exists
                if ($amenity->icon) {
                    Storage::disk('public')->delete($amenity->icon);
                }

                $iconPath = $request->file('icon')->store('amenities/icons', 'public');
            }

            $amenity->update([
                'name' => $request->name,
                'icon' => $iconPath,
            ]);

            return redirect()->route('admin.amenities.index')
                ->with('success', 'Amenity updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to update amenity: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified amenity from storage.
     */
    public function destroy(Amenity $amenity)
    {
        try {
            // Check if amenity is in use with properties
            $propertiesCount = $amenity->properties()->count();

            if ($propertiesCount > 0) {
                return back()->with('error', 'Cannot delete amenity. It is associated with ' . $propertiesCount . ' properties.');
            }

            // Delete icon if exists
            if ($amenity->icon) {
                Storage::disk('public')->delete($amenity->icon);
            }

            $amenity->delete();

            return redirect()->route('admin.amenities.index')
                ->with('success', 'Amenity deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete amenity: ' . $e->getMessage());
        }
    }

    /**
     * Bulk remove amenities from storage.
     */
    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'amenities' => 'required|array',
            'amenities.*' => 'exists:amenities,id',
        ]);

        try {
            $canDelete = true;
            $inUseCount = 0;

            // Check if any selected amenities are in use
            foreach ($request->amenities as $id) {
                $amenity = Amenity::find($id);
                $propertiesCount = $amenity->properties()->count();

                if ($propertiesCount > 0) {
                    $canDelete = false;
                    $inUseCount++;
                }
            }

            if (!$canDelete) {
                return back()->with('error', $inUseCount . ' amenities cannot be deleted because they are associated with properties.');
            }

            foreach ($request->amenities as $id) {
                $amenity = Amenity::find($id);

                // Delete icon if exists
                if ($amenity->icon) {
                    Storage::disk('public')->delete($amenity->icon);
                }

                $amenity->delete();
            }

            return redirect()->route('admin.amenities.index')
                ->with('success', count($request->amenities) . ' amenities deleted successfully.');
        } catch (Exception $e) {
            return back()->with('error', 'Failed to delete amenities: ' . $e->getMessage());
        }
    }
} -->
