<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    public function index(): View
    {
        $equipment = Auth::guard('vendor')->user()->equipment()->with('facility')->latest()->get();
        return view('vendor.equipment.index', compact('equipment'));
    }

    public function create(): View
    {
        $facilities = Auth::guard('vendor')->user()->facilities()->orderBy('name')->get();
        return view('vendor.equipment.create', compact('facilities'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'facility_id' => 'nullable|exists:facilities,id',
            'capacity' => 'nullable|string',
            'condition' => 'nullable|string',
            'pricing_model' => 'required|string|in:hour,day,session',
            'price' => 'required|numeric|min:0',
            'photos' => 'nullable|array',
            'photos.*' => 'image|max:2048',
            'is_featured' => 'nullable|boolean',
        ]);

        // Verify facility belongs to vendor if provided
        if ($request->filled('facility_id')) {
            $facility = Auth::guard('vendor')->user()->facilities()->find($request->facility_id);
            if (! $facility) {
                return back()->withErrors(['facility_id' => 'Invalid facility selected.']);
            }
        }

        // Simple photo upload logic
        $photos = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('equipment', 'public');
                $photos[] = $path;
            }
        }

        Auth::guard('vendor')->user()->equipment()->create([
            ...$validated,
            'photos' => $photos,
            'is_featured' => $request->has('is_featured'),
        ]);

        return redirect()->route('vendor.equipment.index')->with('success', 'Equipment added successfully.');
    }

    public function edit(Equipment $equipment): View
    {
        if ($equipment->vendor_id !== Auth::guard('vendor')->id()) {
            abort(403);
        }

        $facilities = Auth::guard('vendor')->user()->facilities()->orderBy('name')->get();
        return view('vendor.equipment.edit', compact('equipment', 'facilities'));
    }

    public function update(Request $request, Equipment $equipment): RedirectResponse
    {
        if ($equipment->vendor_id !== Auth::guard('vendor')->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'facility_id' => 'nullable|exists:facilities,id',
            'capacity' => 'nullable|string',
            'condition' => 'nullable|string',
            'pricing_model' => 'required|string|in:hour,day,session',
            'price' => 'required|numeric|min:0',
            'is_featured' => 'nullable|boolean',
        ]);

        if ($request->filled('facility_id')) {
            $facility = Auth::guard('vendor')->user()->facilities()->find($request->facility_id);
            if (! $facility) {
                return back()->withErrors(['facility_id' => 'Invalid facility selected.']);
            }
        }

        $equipment->update([
            ...$validated,
            'is_featured' => $request->has('is_featured'),
        ]);

        return redirect()->route('vendor.equipment.index')->with('success', 'Equipment updated successfully.');
    }

    public function destroy(Equipment $equipment): RedirectResponse
    {
        if ($equipment->vendor_id !== Auth::guard('vendor')->id()) {
            abort(403);
        }

        $equipment->delete();

        return redirect()->route('vendor.equipment.index')->with('success', 'Equipment deleted successfully.');
    }
}
