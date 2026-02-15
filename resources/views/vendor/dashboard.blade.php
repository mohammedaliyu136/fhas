@extends('layouts.vendor')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-foreground">Dashboard</h1>
        <p class="text-muted-foreground">Welcome back, {{ Auth::guard('vendor')->user()->name }}</p>
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Stats Card 1 -->
        <div class="rounded-xl border border-border bg-card p-6">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10 text-primary">
                    <i data-lucide="package" class="h-6 w-6"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-muted-foreground">Active Bookings</p>
                    <h3 class="text-2xl font-bold text-foreground">{{ $activeBookingsCount }}</h3>
                </div>
            </div>
        </div>

        <!-- Stats Card 2 -->
        <div class="rounded-xl border border-border bg-card p-6">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-green-500/10 text-green-500">
                    <i data-lucide="credit-card" class="h-6 w-6"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-muted-foreground">Total Revenue</p>
                    <h3 class="text-2xl font-bold text-foreground">₦{{ number_format($totalRevenue) }}</h3>
                </div>
            </div>
        </div>

        <!-- Stats Card 3 -->
        <div class="rounded-xl border border-border bg-card p-6">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-blue-500/10 text-blue-500">
                    <i data-lucide="building-2" class="h-6 w-6"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-muted-foreground">Facilities</p>
                    <h3 class="text-2xl font-bold text-foreground">{{ $totalFacilities }}</h3>
                </div>
            </div>
        </div>

        <!-- Stats Card 4 -->
        <div class="rounded-xl border border-border bg-card p-6">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-orange-500/10 text-orange-500">
                    <i data-lucide="wrench" class="h-6 w-6"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-muted-foreground">Equipment</p>
                    <h3 class="text-2xl font-bold text-foreground">{{ $totalEquipment }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Recent Activity -->
        <div class="rounded-xl border border-border bg-card p-6">
            <h2 class="mb-4 text-lg font-bold text-foreground">Recent Bookings</h2>
            <div class="space-y-4">
                @forelse($recentBookings as $booking)
                    <div class="flex items-center justify-between rounded-lg border border-border p-4">
                        <div class="flex items-center gap-4">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-muted">
                                <i data-lucide="user" class="h-5 w-5 text-muted-foreground"></i>
                            </div>
                            <div>
                                <p class="font-medium text-foreground">{{ $booking->user->name }}</p>
                                <p class="text-sm text-muted-foreground">
                                    {{ $booking->items->first()->bookingable->name ?? 'Item' }}</p>
                            </div>
                        </div>
                        <span
                            class="text-sm font-medium {{ $booking->status === 'approved' ? 'text-green-600' : ($booking->status === 'pending' ? 'text-yellow-600' : 'text-muted-foreground') }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted-foreground">No recent bookings</div>
                @endforelse
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="rounded-xl border border-border bg-card p-6">
            <h2 class="mb-4 text-lg font-bold text-foreground">Quick Actions</h2>
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('vendor.facilities.create') }}"
                    class="flex flex-col items-center justify-center gap-2 rounded-lg border border-border bg-background p-4 hover:bg-accent transition-colors">
                    <i data-lucide="plus-circle" class="h-6 w-6 text-primary"></i>
                    <span class="text-sm font-medium">Add Facility</span>
                </a>
                <a href="{{ route('vendor.equipment.create') }}"
                    class="flex flex-col items-center justify-center gap-2 rounded-lg border border-border bg-background p-4 hover:bg-accent transition-colors">
                    <i data-lucide="plus-square" class="h-6 w-6 text-primary"></i>
                    <span class="text-sm font-medium">Add Equipment</span>
                </a>
            </div>
        </div>
    </div>
@endsection
