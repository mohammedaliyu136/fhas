<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        
        $activeBookingsCount = $user->bookings()
            ->whereIn('status', ['pending', 'approved'])
            ->count();
            
        $totalSpent = $user->bookings()
            ->where('status', 'completed')
            ->sum('total_amount');
            
        $recentActivity = $user->bookings()
            ->with(['items.bookingable'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('activeBookingsCount', 'totalSpent', 'recentActivity'));
    }
}
