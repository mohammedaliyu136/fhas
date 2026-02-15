<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(): View
    {
        $bookings = Auth::guard('vendor')->user()->bookings()
            ->with(['user', 'items.bookingable'])
            ->latest()
            ->get();
            
        return view('vendor.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking): View
    {
        if ($booking->vendor_id !== Auth::guard('vendor')->id()) {
            abort(403);
        }
        
        return view('vendor.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->vendor_id !== Auth::guard('vendor')->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:approved,rejected,completed,cancelled',
        ]);

        $booking->update(['status' => $validated['status']]);

        // Notify User via Email
        \Illuminate\Support\Facades\Mail::to($booking->user)->send(new \App\Mail\BookingStatusUpdated($booking));

        return back()->with('success', 'Booking status updated successfully.');
    }
}
