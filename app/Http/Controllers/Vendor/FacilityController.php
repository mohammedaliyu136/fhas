<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        $facilities = Auth::guard('vendor')->user()->facilities()->latest()->get();
        return view('vendor.facilities.index', compact('facilities'));
    }

    public function create(): View
    {
        return view('vendor.facilities.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|string',
            'location' => 'required|string',
            'pricing_model' => 'required|string|in:hour,day,session',
            'base_price' => 'required|numeric|min:0',
            'rules' => 'nullable|string',
            'photos' => 'nullable|array',
            'photos.*' => 'image|max:2048',
            'is_featured' => 'nullable|boolean',
        ]);

        // Simple photo upload logic (storage link must be set up)
        $photos = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('facilities', 'public');
                $photos[] = $path;
            }
        }

        Auth::guard('vendor')->user()->facilities()->create([
            ...$validated,
            'photos' => $photos,
            'is_featured' => $request->has('is_featured'),
        ]);

        return redirect()->route('vendor.facilities.index')->with('success', 'Facility created successfully.');
    }

    public function edit(Facility $facility): View
    {
        // Ensure vendor owns the facility
        if ($facility->vendor_id !== Auth::guard('vendor')->id()) {
            abort(403);
        }

        return view('vendor.facilities.edit', compact('facility'));
    }

    public function update(Request $request, Facility $facility): RedirectResponse
    {
        if ($facility->vendor_id !== Auth::guard('vendor')->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|string',
            'location' => 'required|string',
            'pricing_model' => 'required|string|in:hour,day,session',
            'base_price' => 'required|numeric|min:0',
            'rules' => 'nullable|string',
            'is_featured' => 'nullable|boolean',
            // Photos update logic omitted for brevity in V1, mostly additive or replace all in simple implementations
        ]);

        $facility->update([
            ...$validated,
            'is_featured' => $request->has('is_featured'),
        ]);

        return redirect()->route('vendor.facilities.index')->with('success', 'Facility updated successfully.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        if ($facility->vendor_id !== Auth::guard('vendor')->id()) {
            abort(403);
        }

        $facility->delete();

        return redirect()->route('vendor.facilities.index')->with('success', 'Facility deleted successfully.');
    }
}
