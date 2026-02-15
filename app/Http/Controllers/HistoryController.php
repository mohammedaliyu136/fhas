<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HistoryController extends Controller
{
    public function index(): View
    {
        $pastBookings = Auth::user()->bookings()
            ->with(['items.bookingable'])
            ->whereIn('status', ['completed', 'cancelled', 'rejected'])
            ->latest()
            ->get();

        return view('history', compact('pastBookings'));
    }
}
