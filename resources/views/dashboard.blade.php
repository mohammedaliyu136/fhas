@extends('layouts.customer')

@section('content')
    <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-bold text-foreground">Welcome back, {{ Auth::user()->name }}</h1>
            <p class="text-sm text-muted-foreground">Here's what's happening with your account.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('search', ['type' => 'equipment']) }}"
                class="inline-flex h-9 items-center justify-center rounded-md border border-input bg-background px-4 py-2 text-sm font-medium transition-colors hover:bg-accent hover:text-accent-foreground">Rent
                Equipment</a>
            <a href="{{ route('search', ['type' => 'facility']) }}"
                class="inline-flex h-9 items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90">Book
                space</a>
        </div>
    </div>

    <!-- Stats -->
    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-border bg-card p-4">
            <div class="flex items-center justify-between">
                <span class="text-sm text-muted-foreground">Active Bookings</span>
                <i data-lucide="calendar" class="h-5 w-5 text-muted-foreground"></i>
            </div>
            <p class="mt-2 text-2xl font-bold text-foreground">{{ $activeBookingsCount }}</p>
        </div>
        <div class="rounded-xl border border-border bg-card p-4">
            <div class="flex items-center justify-between">
                <span class="text-sm text-muted-foreground">Total spent</span>
                <i data-lucide="dollar-sign" class="h-5 w-5 text-muted-foreground"></i>
            </div>
            <p class="mt-2 text-2xl font-bold text-foreground">₦{{ number_format($totalSpent) }}</p>
        </div>
        <!-- You can respond with more stats if available, or keep placeholders -->
    </div>

    <!-- Recent Activity -->
    <div class="mt-8">
        <h2 class="text-lg font-bold text-foreground mb-4">Recent Activity</h2>
        <div class="rounded-xl border border-border bg-card p-6">
            <div class="space-y-4">
                @forelse($recentActivity as $booking)
                    <div class="flex items-center justify-between rounded-lg border border-border p-4">
                        <div class="flex items-center gap-4">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-muted">
                                @if ($booking->items->first()->bookingable_type === 'App\Models\Facility')
                                    <i data-lucide="building-2" class="h-5 w-5 text-muted-foreground"></i>
                                @else
                                    <i data-lucide="wrench" class="h-5 w-5 text-muted-foreground"></i>
                                @endif
                            </div>
                            <div>
                                <p class="font-medium text-foreground">
                                    {{ $booking->items->first()->bookingable->name ?? 'Booking' }}</p>
                                <p class="text-sm text-muted-foreground">{{ $booking->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <span
                            class="text-sm font-medium 
                        {{ $booking->status === 'approved' ? 'text-green-600' : ($booking->status === 'pending' ? 'text-yellow-600' : 'text-muted-foreground') }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted-foreground">No recent activity</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
