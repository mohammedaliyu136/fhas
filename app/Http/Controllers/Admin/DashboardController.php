<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Total Counts
        $totalVendors = \App\Models\Vendor::count();
        $totalUsers = \App\Models\User::count();
        $totalFacilities = \App\Models\Facility::count();
        $totalEquipment = \App\Models\Equipment::count();

        // Pending Counts
        $pendingVendors = \App\Models\Vendor::where('is_approved', false)->count();
        $pendingFacilities = \App\Models\Facility::where('is_approved', false)->count();
        $pendingEquipment = \App\Models\Equipment::where('is_approved', false)->count();

        // Booking Stats
        $activeBookings = \App\Models\Booking::where('status', 'confirmed')->count();
        $pendingBookings = \App\Models\Booking::where('status', 'pending')->count();
        $totalRevenue = \App\Models\Booking::where('status', 'confirmed')->sum('total_amount');
        $totalRentals = \App\Models\Booking::where('status', 'completed')->count();

        // Recent Bookings
        $recentBookings = \App\Models\Booking::with(['user', 'items.bookingable'])
            ->latest()
            ->take(5)
            ->get();

        // Top Customers
        $topCustomers = \App\Models\User::withCount('bookings')
            ->withSum(['bookings as total_spent' => function ($query) {
                $query->where('status', 'confirmed');
            }], 'total_amount')
            ->orderByDesc('total_spent')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalVendors',
            'totalUsers',
            'totalFacilities',
            'totalEquipment',
            'pendingVendors',
            'pendingFacilities',
            'pendingEquipment',
            'activeBookings',
            'pendingBookings',
            'totalRevenue',
            'totalRentals',
            'recentBookings',
            'topCustomers'
        ));
    }
}
