<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Equipment;
use App\Models\Vendor;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function indexFacilities()
    {
        $pendingFacilities = Facility::where('is_approved', false)->latest()->get();
        $approvedFacilities = Facility::where('is_approved', true)->latest()->paginate(10);
        $allFacilities = Facility::with('vendor')->latest()->paginate(10, ['*'], 'all_page');
        $vendors = Vendor::where('is_approved', true)->orderBy('business_name')->get();

        return view('admin.facilities.index', compact('pendingFacilities', 'approvedFacilities', 'allFacilities', 'vendors'));
    }

    public function storeFacility(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'location' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'pricing_model' => 'required|in:hour,day',
            'vendor_id' => 'required|exists:vendors,id',
        ]);

        $facility = new Facility();
        $facility->name = $validated['name'];
        $facility->type = $validated['type'];
        $facility->location = $validated['location'];
        $facility->description = $validated['description'];
        $facility->base_price = $validated['price'];
        $facility->pricing_model = $validated['pricing_model'];
        $facility->vendor_id = $validated['vendor_id'];
        $facility->is_approved = true; // Auto-approve admin-created facilities
        $facility->save();

        return redirect()->route('admin.facilities.index')->with('success', 'Facility created successfully.');
    }

    public function approveFacility(Facility $facility)
    {
        $facility->update(['is_approved' => true]);
        return redirect()->back()->with('success', 'Facility approved successfully.');
    }

    public function rejectFacility(Facility $facility)
    {
        $facility->update(['is_approved' => false]);
        return redirect()->back()->with('success', 'Facility unapproved.');
    }

    public function indexEquipment()
    {
        $pendingEquipment = Equipment::where('is_approved', false)->latest()->get();
        $approvedEquipment = Equipment::where('is_approved', true)->latest()->paginate(10, ['*'], 'approved_page');
        $allEquipment = Equipment::with('vendor')->latest()->paginate(10, ['*'], 'all_page');
        $vendors = Vendor::where('is_approved', true)->orderBy('business_name')->get();

        return view('admin.equipment.index', compact('pendingEquipment', 'approvedEquipment', 'allEquipment', 'vendors'));
    }

    public function storeEquipment(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'condition' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'pricing_model' => 'required|in:hour,day',
            'vendor_id' => 'required|exists:vendors,id',
        ]);

        $equipment = new Equipment();
        $equipment->name = $validated['name'];
        $equipment->type = $validated['type'];
        $equipment->condition = $validated['condition'] ?? 'Good';
        $equipment->price = $validated['price'];
        $equipment->pricing_model = $validated['pricing_model'];
        $equipment->vendor_id = $validated['vendor_id'];
        $equipment->is_approved = true; // Auto-approve admin-created equipment
        $equipment->save();

        return redirect()->route('admin.equipment.index')->with('success', 'Equipment created successfully.');
    }

    public function approveEquipment(Equipment $equipment)
    {
        $equipment->update(['is_approved' => true]);
        return redirect()->back()->with('success', 'Equipment approved successfully.');
    }

    public function rejectEquipment(Equipment $equipment)
    {
        $equipment->update(['is_approved' => false]);
        return redirect()->back()->with('success', 'Equipment unapproved.');
    }
}
