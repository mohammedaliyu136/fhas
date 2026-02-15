@extends('layouts.customer')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-foreground">Order History</h1>
        <p class="text-muted-foreground">View your past bookings and transactions.</p>
    </div>

    <div class="rounded-xl border border-border bg-card">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-muted/50 border-b border-border">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Order ID</th>
                        <th class="px-6 py-4 font-semibold">Item</th>
                        <th class="px-6 py-4 font-semibold">Date</th>
                        <th class="px-6 py-4 font-semibold">Amount</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse($pastBookings as $booking)
                        <tr class="hover:bg-muted/50 transition-colors">
                            <td class="px-6 py-4 font-medium">{{ $booking->booking_reference }}</td>
                            <td class="px-6 py-4">
                                {{ $booking->items->first()->bookingable->name ?? 'Unknown Item' }}
                                <div class="text-xs text-muted-foreground">
                                    {{ class_basename($booking->items->first()->bookingable_type) }}
                                </div>
                            </td>
                            <td class="px-6 py-4">{{ $booking->start_time->format('M j, Y') }}</td>
                            <td class="px-6 py-4">₦{{ number_format($booking->total_amount) }}</td>
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold
                                    {{ $booking->status === 'completed'
                                        ? 'bg-green-100 text-green-700'
                                        : ($booking->status === 'cancelled' || $booking->status === 'rejected'
                                            ? 'bg-red-100 text-red-700'
                                            : 'bg-gray-100 text-gray-700') }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <button class="text-primary hover:underline">View Receipt</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-muted-foreground">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <i data-lucide="history" class="h-8 w-8 text-muted-foreground/50"></i>
                                    <p>No history found.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
