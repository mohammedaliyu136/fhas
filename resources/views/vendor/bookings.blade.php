@extends('layouts.vendor')

@section('content')
    <div class="flex items-center justify-between">
        <select class="flex h-10 w-40 rounded-md border border-input bg-background px-3 py-2 text-sm">
            <option value="today">Today</option>
            <option value="this-week" selected>This Week</option>
            <option value="this-month">This Month</option>
            <option value="all">All</option>
        </select>
        <div class="flex gap-2">
            <button
                class="inline-flex h-9 items-center justify-center rounded-md border border-input bg-background px-4 py-2 text-sm font-medium hover:bg-accent transition-colors">Rent
                Equipment</button>
            <button onclick="location.href='../index.html'"
                class="inline-flex h-9 items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90 transition-colors">Book
                new space</button>
        </div>
    </div>

    <h2 class="mt-6 text-lg font-bold text-foreground">Active Bookings</h2>

    <div class="mt-4 space-y-4">
        {{-- Mock Data Loop --}}
        @for ($i = 0; $i < 3; $i++)
            <div class="flex flex-col gap-4 rounded-xl border border-border bg-card p-4 sm:flex-row sm:items-center">
                <img src="{{ asset('vendor-assets/img/facility-hero.jpg') }}" alt="Facility"
                    class="h-16 w-16 rounded-lg object-cover" />
                <div class="flex-1 space-y-1">
                    <h3 class="font-bold text-foreground">Yoghurt Process Hub</h3>
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-muted-foreground">
                        <span class="flex items-center gap-1"><i data-lucide="map-pin" class="h-3 w-3"></i> Surulere,
                            Lagos</span>
                        <span class="flex items-center gap-1"><i data-lucide="calendar" class="h-3 w-3"></i> Nov 20,
                            2025</span>
                        <span class="flex items-center gap-1"><i data-lucide="clock" class="h-3 w-3"></i> 10:00 AM -
                            2:00 PM</span>
                    </div>
                </div>
                <div class="flex items-center gap-4 self-end sm:self-center">
                    <span class="font-bold text-foreground">₦25,000</span>
                    <span
                        class="inline-flex items-center rounded-full bg-yellow-100 px-2.5 py-0.5 text-xs font-semibold text-yellow-700">Pending</span>
                </div>
            </div>
        @endfor
    </div>
@endsection
