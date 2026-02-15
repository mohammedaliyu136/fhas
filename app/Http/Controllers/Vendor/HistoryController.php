<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HistoryController extends Controller
{
    public function index(): View
    {
        $pastBookings = Auth::guard('vendor')->user()->bookings()
            ->with(['user', 'items.bookingable'])
            ->whereIn('status', ['completed', 'cancelled', 'rejected'])
            ->latest()
            ->get();

        return view('vendor.history.index', compact('pastBookings'));
    }
}
