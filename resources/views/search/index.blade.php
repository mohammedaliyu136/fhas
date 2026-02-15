@extends('layouts.customer')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-foreground">Find Facilities & Equipment</h1>
        <p class="text-muted-foreground">Search for the perfect space or tools for your food business.</p>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-4">
        <!-- Filters -->
        <div class="lg:col-span-1">
            <div class="rounded-xl border border-border bg-card p-4 space-y-4">
                <form action="{{ route('search') }}" method="GET">
                    <div class="space-y-4">
                        <div>
                            <label class="text-sm font-medium mb-1 block">Keywords</label>
                            <input type="text" name="q" value="{{ request('q') }}"
                                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                                placeholder="Search...">
                        </div>

                        <div>
                            <label class="text-sm font-medium mb-1 block">Type</label>
                            <select name="type"
                                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                                <option value="all" {{ request('type') == 'all' ? 'selected' : '' }}>All</option>
                                <option value="facility" {{ request('type') == 'facility' ? 'selected' : '' }}>Facilities
                                </option>
                                <option value="equipment" {{ request('type') == 'equipment' ? 'selected' : '' }}>Equipment
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="text-sm font-medium mb-1 block">Location</label>
                            <input type="text" name="location" value="{{ request('location') }}"
                                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                                placeholder="e.g. Lagos">
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="text-sm font-medium mb-1 block">Start Date</label>
                                <input type="date" name="start_date" value="{{ request('start_date') }}"
                                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label class="text-sm font-medium mb-1 block">End Date</label>
                                <input type="date" name="end_date" value="{{ request('end_date') }}"
                                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="text-sm font-medium mb-1 block">Min Price</label>
                                <input type="number" name="min_price" value="{{ request('min_price') }}"
                                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                                    placeholder="Min">
                            </div>
                            <div>
                                <label class="text-sm font-medium mb-1 block">Max Price</label>
                                <input type="number" name="max_price" value="{{ request('max_price') }}"
                                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                                    placeholder="Max">
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full inline-flex h-10 items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90 transition-colors">
                            Search
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Results -->
        <div class="lg:col-span-3">
            @if ($results->isEmpty())
                <div class="flex flex-col items-center justify-center py-12 text-center text-muted-foreground">
                    <i data-lucide="search-x" class="h-12 w-12 mb-4 text-muted-foreground/50"></i>
                    <p class="text-lg font-medium">No results found</p>
                    <p class="text-sm">Try adjusting your filters or search terms.</p>
                </div>
            @else
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($results as $result)
                        <div class="group overflow-hidden rounded-xl border border-border bg-card transition-all hover:shadow-md">
                            <div class="aspect-video w-full bg-muted relative">
                                <!-- Placeholder or Actual Image -->
                                @if (isset($result->photos) && count($result->photos) > 0)
                                    <img src="{{ Storage::url($result->photos[0]) }}" alt="{{ $result->name }}"
                                        class="h-full w-full object-cover transition-transform group-hover:scale-105">
                                @else
                                    <div class="flex h-full w-full items-center justify-center bg-secondary">
                                        <i data-lucide="{{ $result instanceof \App\Models\Facility ? 'building-2' : 'wrench' }}"
                                            class="h-8 w-8 text-muted-foreground"></i>
                                    </div>
                                @endif
                                <div class="absolute top-2 right-2">
                                    <span
                                        class="inline-flex items-center rounded-full bg-background/90 px-2 py-1 text-xs font-medium text-foreground backdrop-blur-sm">
                                        {{ $result instanceof \App\Models\Facility ? 'Facility' : 'Equipment' }}
                                    </span>
                                </div>
                            </div>
                            <div class="p-4">
                                <h3 class="font-semibold text-foreground group-hover:text-primary transition-colors">
                                    {{ $result->name }}</h3>
                                <div class="mt-1 flex items-center text-sm text-muted-foreground">
                                    <i data-lucide="map-pin" class="mr-1 h-3.5 w-3.5"></i>
                                    {{ $result instanceof \App\Models\Facility ? $result->location : ($result->facility ? $result->facility->location : 'Independent') }}
                                </div>
                                <div class="mt-4 flex items-center justify-between">
                                    <p class="font-medium text-primary">
                                        ₦{{ number_format($result instanceof \App\Models\Facility ? $result->base_price : $result->price) }}
                                        <span
                                            class="text-xs text-muted-foreground font-normal">/{{ $result->pricing_model }}</span>
                                    </p>
                                    <a href="{{ $result instanceof \App\Models\Facility ? route('search.facility', $result) : route('search.equipment', $result) }}"
                                        class="inline-flex h-8 items-center justify-center rounded-md border border-input bg-background px-3 text-xs font-medium hover:bg-accent transition-colors">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
