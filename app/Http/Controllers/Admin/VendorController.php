<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index()
    {
        $pendingVendors = Vendor::where('is_approved', false)->latest()->paginate(10);
        $approvedVendors = Vendor::where('is_approved', true)->latest()->paginate(10);

        return view('admin.vendors.index', compact('pendingVendors', 'approvedVendors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'email' => 'required|email|unique:vendors,email',
            'phone' => 'nullable|string|max:20',
            'category' => 'nullable|string|max:50',
        ]);

        $vendor = new Vendor();
        $vendor->business_name = $validated['business_name'];
        $vendor->name = $validated['contact_name'];
        $vendor->email = $validated['email'];
        $vendor->phone = $validated['phone'];
        $vendor->password = bcrypt('password'); // Default password for admin-created vendors
        $vendor->is_approved = true; // Auto-approve admin-created vendors
        $vendor->save();

        return redirect()->route('admin.vendors.index')->with('success', 'Vendor created successfully.');
    }

    public function approve(Vendor $vendor)
    {
        $vendor->update(['is_approved' => true]);

        return redirect()->back()->with('success', 'Vendor approved successfully.');
    }

    public function reject(Vendor $vendor)
    {
        // In a real app, you might want to delete or mark as rejected.
        // For now, we'll just delete the unapproved vendor or keep them as unapproved.
        // Let's keep them unapproved but maybe add a status if we had one.
        // For this V1, we will just toggle approval. If "reject" means delete:
        // $vendor->delete(); 
        // But let's just assume this action is "Suspend" or "Unapprove" if they were approved.
        
        $vendor->update(['is_approved' => false]);

        return redirect()->back()->with('success', 'Vendor approval revoked.');
    }

    public function updatePassword(Request $request, Vendor $vendor)
    {
        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $vendor->update([
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
        ]);

        return redirect()->back()->with('success', 'Vendor password updated successfully.');
    }
}
