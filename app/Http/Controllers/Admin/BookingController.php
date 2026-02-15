<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        
        $query = Booking::with(['user', 'vendor', 'items.bookingable'])->latest();
        
        if ($status && in_array($status, ['pending', 'confirmed', 'completed', 'cancelled'])) {
            $query->where('status', $status);
        }

        $bookings = $query->paginate(10)->withQueryString();
        
        $counts = [
            'all' => Booking::count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'completed' => Booking::where('status', 'completed')->count(),
            'cancelled' => Booking::where('status', 'cancelled')->count(),
        ];

        return view('admin.bookings.index', compact('bookings', 'counts'));
    }

    public function approve(Booking $booking)
    {
        $booking->update(['status' => 'confirmed']);

        // Send email notification
        \Illuminate\Support\Facades\Mail::to($booking->user)->send(new \App\Mail\BookingStatusUpdated($booking));

        return redirect()->back()->with('success', 'Booking confirmed successfully.');
    }

    public function cancel(Booking $booking)
    {
        $booking->update(['status' => 'cancelled']);

        // Send email notification
        \Illuminate\Support\Facades\Mail::to($booking->user)->send(new \App\Mail\BookingStatusUpdated($booking));

        return redirect()->back()->with('success', 'Booking cancelled.');
    }

    public function complete(Booking $booking)
    {
        $booking->update(['status' => 'completed']);

        // Send email notification
        \Illuminate\Support\Facades\Mail::to($booking->user)->send(new \App\Mail\BookingStatusUpdated($booking));

        return redirect()->back()->with('success', 'Booking marked as completed.');
    }
}
