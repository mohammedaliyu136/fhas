@extends('layouts.customer')

@section('content')
    <div class="max-w-4xl mx-auto">
        <a href="{{ url()->previous() }}" class="inline-flex items-center text-sm text-muted-foreground hover:text-primary mb-4">
            <i data-lucide="arrow-left" class="mr-1 h-4 w-4"></i> Back to search
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <div class="rounded-xl overflow-hidden border border-border bg-card">
                    <div class="aspect-video w-full bg-muted relative">
                        <!-- Placeholder or Actual Image -->
                        @if (isset($facility->photos) && count($facility->photos) > 0)
                            <img src="{{ Storage::url($facility->photos[0]) }}" alt="{{ $facility->name }}"
                                class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-secondary">
                                <i data-lucide="building-2" class="h-16 w-16 text-muted-foreground"></i>
                            </div>
                        @endif
                    </div>
                </div>

                <div>
                    <h1 class="text-3xl font-bold text-foreground">{{ $facility->name }}</h1>
                    <div class="flex items-center gap-4 mt-2 text-muted-foreground">
                        <div class="flex items-center gap-1">
                            <i data-lucide="map-pin" class="h-4 w-4"></i>
                            {{ $facility->location }}
                        </div>
                        <div class="flex items-center gap-1">
                            <i data-lucide="tag" class="h-4 w-4"></i>
                            {{ $facility->type }}
                        </div>
                    </div>
                </div>

                <div class="prose prose-sm max-w-none text-muted-foreground">
                    <h3 class="text-foreground">Description</h3>
                    <p>{{ $facility->description }}</p>

                    @if ($facility->rules)
                        <h3 class="text-foreground mt-4">House Rules</h3>
                        <p>{{ $facility->rules }}</p>
                    @endif
                </div>

                <!-- Linked Equipment Section -->
                @if ($facility->equipment->count() > 0)
                    <div class="mt-8">
                        <h3 class="text-lg font-semibold text-foreground mb-4">Available Equipment</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach ($facility->equipment as $equip)
                                <div class="border border-border rounded-lg p-4 flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-foreground">{{ $equip->name }}</p>
                                        <p class="text-xs text-muted-foreground">{{ $equip->type }}</p>
                                    </div>
                                    <a href="{{ route('search.equipment', $equip) }}"
                                        class="text-sm text-primary hover:underline">View</a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar / Booking Card -->
            <div class="lg:col-span-1">
                <div class="sticky top-6 rounded-xl border border-border bg-card p-6 shadow-sm">
                    <div class="mb-4">
                        <p class="text-muted-foreground text-sm">Price starts from</p>
                        <p class="text-2xl font-bold text-primary">₦{{ number_format($facility->base_price) }}</p>
                        <p class="text-sm text-muted-foreground">per {{ $facility->pricing_model }}</p>
                    </div>

                    <form action="{{ route('bookings.create') }}" method="GET" class="space-y-4">
                        <input type="hidden" name="type" value="facility">
                        <input type="hidden" name="id" value="{{ $facility->id }}">

                        <div class="space-y-2">
                            <label class="text-sm font-medium">Select Date</label>
                            <input type="date" name="date" required
                                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div class="space-y-2">
                                <label class="text-sm font-medium">Start Time</label>
                                <input type="time" name="start_time" required
                                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-medium">End Time</label>
                                <input type="time" name="end_time" required
                                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full inline-flex h-10 items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90 transition-colors">
                            Request to Book
                        </button>
                    </form>

                    <div class="mt-4 text-center">
                        <p class="text-xs text-muted-foreground">You won't be charged yet</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
