@extends('layouts.customer')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-foreground">My Bookings</h1>
        <p class="text-muted-foreground">Manage your upcoming facility and equipment reservations.</p>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($bookings->isEmpty())
        <div class="flex flex-col items-center justify-center py-12 text-center text-muted-foreground bg-card rounded-xl border border-border">
            <i data-lucide="calendar-x" class="h-12 w-12 mb-4 text-muted-foreground/50"></i>
            <p class="text-lg font-medium">No active bookings</p>
            <p class="text-sm">You haven't made any bookings yet.</p>
            <a href="{{ route('search') }}"
                class="mt-4 inline-flex h-9 items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90 transition-colors">
                Find a Space
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($bookings as $booking)
                <div class="flex flex-col gap-4 rounded-xl border border-border bg-card p-4 sm:flex-row sm:items-center">
                    <div class="h-16 w-16 flex-shrink-0 overflow-hidden rounded-lg bg-muted">
                        @if (isset($booking->items->first()->bookingable->photos) && count($booking->items->first()->bookingable->photos) > 0)
                            <img src="{{ Storage::url($booking->items->first()->bookingable->photos[0]) }}"
                                alt="Item" class="h-full w-full object-cover">
                        @else
                            <div class="h-full w-full flex items-center justify-center bg-gray-200">
                                <i data-lucide="calendar" class="h-6 w-6 text-gray-400"></i>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center justify-between">
                            <h3 class="font-semibold text-foreground">
                                {{ $booking->items->first()->bookingable->name ?? 'Unknown Item' }}
                            </h3>
                            <span
                                class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold
                                {{ $booking->status === 'approved'
                                    ? 'bg-green-100 text-green-700'
                                    : ($booking->status === 'pending'
                                        ? 'bg-yellow-100 text-yellow-700'
                                        : ($booking->status === 'rejected' || $booking->status === 'cancelled'
                                            ? 'bg-red-100 text-red-700'
                                            : 'bg-gray-100 text-gray-700')) }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </div>
                        <p class="text-sm text-muted-foreground">Order ID: {{ $booking->booking_reference }}</p>
                        <div class="mt-2 flex flex-wrap gap-4 text-xs text-muted-foreground">
                            <div class="flex items-center gap-1">
                                <i data-lucide="calendar" class="h-3.5 w-3.5"></i>
                                {{ $booking->start_time->format('M j, Y') }}
                            </div>
                            <div class="flex items-center gap-1">
                                <i data-lucide="clock" class="h-3.5 w-3.5"></i>
                                {{ $booking->start_time->format('g:i A') }} -
                                {{ $booking->end_time->format('g:i A') }}
                            </div>
                            <div class="flex items-center gap-1">
                                <i data-lucide="credit-card" class="h-3.5 w-3.5"></i>
                                ₦{{ number_format($booking->total_amount) }}
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-2 sm:flex-col">
                        <button class="inline-flex h-8 items-center justify-center rounded-md border border-input bg-background px-3 text-xs font-medium hover:bg-accent transition-colors">
                            View Details
                        </button>
                        @if ($booking->status === 'approved')
                            <form action="{{ route('bookings.pay', $booking) }}" method="POST">
                                @csrf
                                <button type="submit" class="inline-flex h-8 items-center justify-center rounded-md bg-green-600 px-3 text-xs font-medium text-white hover:bg-green-700 transition-colors">
                                    Pay Now
                                </button>
                            </form>
                        @endif
                        @if ($booking->status === 'pending')
                            <!-- Cancellation logic would go here -->
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
