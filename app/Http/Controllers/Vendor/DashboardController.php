<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $vendor = Auth::guard('vendor')->user();
        
        $activeBookingsCount = $vendor->bookings()
            ->whereIn('status', ['pending', 'approved'])
            ->count();
            
        $totalRevenue = $vendor->bookings()
            ->where('status', 'completed')
            ->sum('total_amount');
            
        $totalFacilities = $vendor->facilities()->count();
        $totalEquipment = $vendor->equipment()->count();
            
        $recentBookings = $vendor->bookings()
            ->with(['user', 'items.bookingable'])
            ->latest()
            ->take(5)
            ->get();

        return view('vendor.dashboard', compact('activeBookingsCount', 'totalRevenue', 'totalFacilities', 'totalEquipment', 'recentBookings'));
    }
}
