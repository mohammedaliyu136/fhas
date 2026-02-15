@extends('layouts.admin')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Dashboard</h1>
            <p class="text-sm text-muted-foreground">Overview of your rental business</p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <!-- Total Vendors -->
            <div class="rounded-lg border bg-card text-card-foreground shadow-sm transition-shadow hover:shadow-md">
                <div class="flex items-center gap-4 p-5">
                    <div class="rounded-xl bg-primary/10 p-3 text-primary">
                        <i data-lucide="building-2" class="h-6 w-6"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">Total Vendors</p>
                        <p class="text-2xl font-bold tracking-tight">{{ $totalVendors }}</p>
                        <p class="text-xs text-muted-foreground">{{ $pendingVendors }} pending approval</p>
                    </div>
                </div>
            </div>

            <!-- Facilities -->
            <div class="rounded-lg border bg-card text-card-foreground shadow-sm transition-shadow hover:shadow-md">
                <div class="flex items-center gap-4 p-5">
                    <div class="rounded-xl bg-emerald-500/10 p-3 text-emerald-600">
                        <i data-lucide="warehouse" class="h-6 w-6"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">Facilities</p>
                        <p class="text-2xl font-bold tracking-tight">{{ $totalFacilities }}</p>
                        <p class="text-xs text-muted-foreground">{{ $totalFacilities - $pendingFacilities }} available</p>
                    </div>
                </div>
            </div>

            <!-- Equipment -->
            <div class="rounded-lg border bg-card text-card-foreground shadow-sm transition-shadow hover:shadow-md">
                <div class="flex items-center gap-4 p-5">
                    <div class="rounded-xl bg-amber-500/10 p-3 text-amber-600">
                        <i data-lucide="wrench" class="h-6 w-6"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">Equipment</p>
                        <p class="text-2xl font-bold tracking-tight">{{ $totalEquipment }}</p>
                        <p class="text-xs text-muted-foreground">{{ $totalEquipment - $pendingEquipment }} available</p>
                    </div>
                </div>
            </div>

            <!-- Active Bookings -->
            <div class="rounded-lg border bg-card text-card-foreground shadow-sm transition-shadow hover:shadow-md">
                <div class="flex items-center gap-4 p-5">
                    <div class="rounded-xl bg-blue-500/10 p-3 text-blue-600">
                        <i data-lucide="calendar-days" class="h-6 w-6"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">Active Bookings</p>
                        <p class="text-2xl font-bold tracking-tight">{{ $activeBookings }}</p>
                        <p class="text-xs text-muted-foreground">{{ $pendingBookings }} pending confirmation</p>
                    </div>
                </div>
            </div>

            <!-- Customers -->
            <div class="rounded-lg border bg-card text-card-foreground shadow-sm transition-shadow hover:shadow-md">
                <div class="flex items-center gap-4 p-5">
                    <div class="rounded-xl bg-violet-500/10 p-3 text-violet-600">
                        <i data-lucide="users" class="h-6 w-6"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">Customers</p>
                        <p class="text-2xl font-bold tracking-tight">{{ $totalUsers }}</p>
                        <p class="text-xs text-muted-foreground">{{ $totalRentals }} total rentals</p>
                    </div>
                </div>
            </div>

            <!-- Revenue -->
            <div class="rounded-lg border bg-card text-card-foreground shadow-sm transition-shadow hover:shadow-md">
                <div class="flex items-center gap-4 p-5" x-data>
                    <div class="rounded-xl bg-primary/10 p-3 text-primary">
                        <i data-lucide="dollar-sign" class="h-6 w-6"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">Revenue</p>
                        <p class="text-2xl font-bold tracking-tight" :class="'text-primary'">${{ number_format($totalRevenue, 2) }}</p>
                        <p class="text-xs text-muted-foreground">from confirmed bookings</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Recent Bookings -->
            <div class="rounded-lg border bg-card text-card-foreground shadow-sm">
                <div class="p-6">
                    <h3 class="mb-4 flex items-center justify-between font-semibold">
                        <div class="flex items-center gap-2">
                            <i data-lucide="clock" class="h-4 w-4"></i> Recent Bookings
                        </div>
                        <a href="{{ route('admin.bookings.index') }}" class="text-xs text-primary hover:underline">View All</a>
                    </h3>
                    <div class="space-y-3">
                        @forelse($recentBookings as $booking)
                            @php
                                $firstItem = $booking->items->first();
                                $statusColors = [
                                    'pending' => 'text-amber-600',
                                    'confirmed' => 'text-emerald-600',
                                    'completed' => 'text-blue-600',
                                    'cancelled' => 'text-destructive',
                                ];
                            @endphp
                            <div class="flex items-center justify-between rounded-lg border bg-secondary/30 p-3">
                                <div>
                                    <p class="text-sm font-medium">{{ $firstItem ? $firstItem->bookingable->name : 'N/A' }}</p>
                                    <p class="text-xs text-muted-foreground">{{ $booking->user->name }} · {{ $booking->created_at->format('Y-m-d') }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-semibold">${{ number_format($booking->total_amount, 2) }}</p>
                                    <span class="text-xs capitalize {{ $statusColors[$booking->status] ?? '' }}">{{ $booking->status }}</span>
                                </div>
                            </div>
                        @empty
                            <p class="text-center py-4 text-sm text-muted-foreground">No recent bookings found.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Top Customers -->
            <div class="rounded-lg border bg-card text-card-foreground shadow-sm">
                <div class="p-6">
                    <h3 class="mb-4 flex items-center justify-between font-semibold">
                        <div class="flex items-center gap-2">
                            <i data-lucide="trending-up" class="h-4 w-4"></i> Top Customers
                        </div>
                        <a href="{{ route('admin.customers.index') }}" class="text-xs text-primary hover:underline">View All</a>
                    </h3>
                    <div class="space-y-3">
                        @forelse($topCustomers as $customer)
                            <div class="flex items-center justify-between rounded-lg border bg-secondary/30 p-3">
                                <div>
                                    <p class="text-sm font-medium">{{ $customer->name }}</p>
                                    <p class="text-xs text-muted-foreground">{{ $customer->email }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-semibold">${{ number_format($customer->total_spent ?? 0, 2) }}</p>
                                    <p class="text-xs text-muted-foreground">{{ $customer->bookings_count }} bookings</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-center py-4 text-sm text-muted-foreground">No customer data available.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
