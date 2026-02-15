@extends('layouts.vendor')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-foreground">Bookings</h1>
        <div class="flex gap-2">
            <select class="h-9 rounded-md border border-input bg-background px-3 text-sm">
                <option>All Status</option>
                <option>Pending</option>
                <option>Approved</option>
                <option>Completed</option>
            </select>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="rounded-xl border border-border bg-card">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-muted/50 border-b border-border">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Reference</th>
                        <th class="px-6 py-4 font-semibold">Customer</th>
                        <th class="px-6 py-4 font-semibold">Item</th>
                        <th class="px-6 py-4 font-semibold">Date & Time</th>
                        <th class="px-6 py-4 font-semibold">Amount</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-muted/50 transition-colors">
                            <td class="px-6 py-4 font-medium">{{ $booking->booking_reference }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="h-8 w-8 rounded-full bg-primary/10 flex items-center justify-center text-xs font-bold text-primary">
                                        {{ substr($booking->user->name, 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="font-medium">{{ $booking->user->name }}</div>
                                        <div class="text-xs text-muted-foreground">{{ $booking->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                {{ $booking->items->first()->bookingable->name ?? 'Unknown Item' }}
                                <div class="text-xs text-muted-foreground">
                                    {{ class_basename($booking->items->first()->bookingable_type) }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div>{{ $booking->start_time->format('M j, Y') }}</div>
                                <div class="text-xs text-muted-foreground">
                                    {{ $booking->start_time->format('g:i A') }} - {{ $booking->end_time->format('g:i A') }}
                                </div>
                            </td>
                            <td class="px-6 py-4">₦{{ number_format($booking->total_amount) }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold
                                    {{ $booking->status === 'approved' ? 'bg-green-100 text-green-700' : 
                                      ($booking->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 
                                      ($booking->status === 'rejected' || $booking->status === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700')) }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    @if($booking->status === 'pending')
                                        <form action="{{ route('vendor.bookings.update-status', $booking) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="p-2 text-green-600 hover:bg-green-50 rounded-md transition-colors" title="Approve">
                                                <i data-lucide="check" class="h-4 w-4"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('vendor.bookings.update-status', $booking) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-md transition-colors" title="Reject">
                                                <i data-lucide="x" class="h-4 w-4"></i>
                                            </button>
                                        </form>
                                    @endif
                                    <!-- View Details (Optional, skipping for brevity in V1 unless requested) -->
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-muted-foreground">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <i data-lucide="calendar" class="h-8 w-8 text-muted-foreground/50"></i>
                                    <p>No bookings found.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
