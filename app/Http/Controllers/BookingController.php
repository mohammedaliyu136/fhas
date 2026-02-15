<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Equipment;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(): View
    {
        $bookings = Auth::user()->bookings()->with(['vendor', 'items.bookingable'])->latest()->get();
        return view('bookings', compact('bookings'));
    }

    public function create(Request $request): View
    {
        // Show booking summary/confirmation page before storing
        $type = $request->query('type');
        $id = $request->query('id');
        $date = $request->query('date');
        $startTime = $request->query('start_time');
        $endTime = $request->query('end_time');

        if ($type === 'facility') {
            $item = Facility::findOrFail($id);
            $price = $item->base_price;
        } else {
            $item = Equipment::findOrFail($id);
            $price = $item->price;
        }

        // Calculate total amount (simplified logic for V1)
        // In a real app, we'd calculate duration * price per unit
        $totalAmount = $price; 

        return view('bookings.create', compact('item', 'type', 'date', 'startTime', 'endTime', 'totalAmount'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => 'required|in:facility,equipment',
            'id' => 'required|integer',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);

        $startDateTime = $validated['date'] . ' ' . $validated['start_time'];
        $endDateTime = $validated['date'] . ' ' . $validated['end_time'];

        $validType = $validated['type'];

        if ($validType === 'facility') {
            $item = Facility::findOrFail($validated['id']);
            $vendorId = $item->vendor_id;
            $price = $item->base_price;
            $modelType = Facility::class;
        } else {
            $item = Equipment::findOrFail($validated['id']);
            $vendorId = $item->vendor_id;
            $price = $item->price;
            $modelType = Equipment::class;
        }

        // 1. Validate Approval Status
        if (!$item->is_approved) {
            return back()->withErrors(['item' => 'This item is not approved for booking yet.']);
        }
        if (!$item->vendor->is_approved) {
             return back()->withErrors(['item' => 'The vendor of this item is not currently active.']);
        }

        // 2. Validate Dates
        if ($endDateTime <= $startDateTime) {
             return back()->withErrors(['date' => 'End time must be after start time.']);
        }

        // 3. CONFLICT CHECK - Item Level
        $start = \Carbon\Carbon::parse($startDateTime);
        $end = \Carbon\Carbon::parse($endDateTime);

        $hasConflict = BookingItem::where('bookingable_type', $modelType)
            ->where('bookingable_id', $item->id)
            ->whereHas('booking', function ($q) use ($start, $end) {
                $q->where('status', '!=', 'cancelled')
                  ->where('status', '!=', 'rejected')
                  ->where(function ($query) use ($start, $end) {
                        // Check for any overlap
                        $query->where(function ($q) use ($start, $end) {
                            $q->where('start_time', '<', $end)
                              ->where('end_time', '>', $start);
                        });
                  });
            })
            ->exists();

        if ($hasConflict) {
            return back()->withErrors(['conflict' => 'This slot is already booked. Please choose another time.']);
        }

        // 4. CONFLICT CHECK - Parent Facility Level (for Equipment)
        if ($validType === 'equipment' && $item->facility_id) {
             $facilityConflict = BookingItem::where('bookingable_type', Facility::class)
                ->where('bookingable_id', $item->facility_id)
                ->whereHas('booking', function ($q) use ($start, $end) {
                    $q->where('status', '!=', 'cancelled')
                      ->where('status', '!=', 'rejected')
                      ->where(function ($query) use ($start, $end) {
                            $query->where(function ($q) use ($start, $end) {
                                $q->where('start_time', '<', $end)
                                  ->where('end_time', '>', $start);
                            });
                      });
                })
                ->exists();

             if ($facilityConflict) {
                 return back()->withErrors(['conflict' => 'The facility housing this equipment is booked during this time, so the equipment is unavailable.']);
             }
        }

        // Create Booking
        $booking = Booking::create([
            'user_id' => Auth::id(),
            'vendor_id' => $vendorId,
            'booking_reference' => 'BK-' . strtoupper(Str::random(8)),
            'start_time' => $startDateTime,
            'end_time' => $endDateTime,
            'status' => 'pending',
            'total_amount' => $price, // Simplified calculation
        ]);

        // Notify Vendor
        $vendor = \App\Models\Vendor::find($vendorId);
        if ($vendor) {
            $vendor->notify(new \App\Notifications\BookingCreated($booking));
        }

        // Create Booking Item
        BookingItem::create([
            'booking_id' => $booking->id,
            'bookingable_id' => $item->id,
            'bookingable_type' => $modelType,
            'price_at_booking' => $price,
        ]);

        // Send email confirmation
        \Illuminate\Support\Facades\Mail::to($request->user())->send(new \App\Mail\BookingConfirmation($booking));

        return redirect()->route('bookings')->with('success', 'Booking request sent successfully!');
    }
    public function pay(Booking $booking): RedirectResponse
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if ($booking->status !== 'approved') {
            return back()->withErrors(['status' => 'Booking must be approved before payment.']);
        }

        // Mock Payment Logic
        // In reality, this would interface with a gateway
        $booking->update(['status' => 'paid']);

        // TODO: Send Notification to Vendor & Admin?
        
        return back()->with('success', 'Payment successful! Booking confirmed.');
    }
}
