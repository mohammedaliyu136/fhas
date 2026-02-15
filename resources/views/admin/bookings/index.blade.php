@extends('layouts.admin')

@section('content')
    <div class="space-y-4" x-data="{ activeTab: '{{ request()->query('status', 'all') }}' }">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Bookings</h1>
            <p class="text-sm text-muted-foreground">Track and manage rental reservations</p>
        </div>

        <div class="flex items-center p-1 rounded-xl bg-muted text-muted-foreground w-fit mb-4 overflow-x-auto">
            <a href="{{ route('admin.bookings.index') }}"
                class="inline-flex items-center justify-center whitespace-nowrap rounded-lg px-3 py-1.5 text-sm font-medium transition-all {{ request()->query('status') === null ? 'bg-background text-foreground shadow-sm' : 'hover:bg-background/50 hover:text-foreground' }}">
                All <span class="ml-1.5 rounded-full bg-foreground/10 px-2 py-0.5 text-xs">{{ $counts['all'] }}</span>
            </a>
            <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}"
                class="inline-flex items-center justify-center whitespace-nowrap rounded-lg px-3 py-1.5 text-sm font-medium transition-all {{ request()->query('status') === 'pending' ? 'bg-background text-foreground shadow-sm' : 'hover:bg-background/50 hover:text-foreground' }}">
                Pending <span class="ml-1.5 rounded-full bg-amber-500/15 px-2 py-0.5 text-xs text-amber-700">{{ $counts['pending'] }}</span>
            </a>
            <a href="{{ route('admin.bookings.index', ['status' => 'confirmed']) }}"
                class="inline-flex items-center justify-center whitespace-nowrap rounded-lg px-3 py-1.5 text-sm font-medium transition-all {{ request()->query('status') === 'confirmed' ? 'bg-background text-foreground shadow-sm' : 'hover:bg-background/50 hover:text-foreground' }}">
                Confirmed <span class="ml-1.5 rounded-full bg-emerald-500/15 px-2 py-0.5 text-xs text-emerald-700">{{ $counts['confirmed'] }}</span>
            </a>
            <a href="{{ route('admin.bookings.index', ['status' => 'completed']) }}"
                class="inline-flex items-center justify-center whitespace-nowrap rounded-lg px-3 py-1.5 text-sm font-medium transition-all {{ request()->query('status') === 'completed' ? 'bg-background text-foreground shadow-sm' : 'hover:bg-background/50 hover:text-foreground' }}">
                Completed <span class="ml-1.5 rounded-full bg-foreground/10 px-2 py-0.5 text-xs">{{ $counts['completed'] }}</span>
            </a>
            <a href="{{ route('admin.bookings.index', ['status' => 'cancelled']) }}"
                class="inline-flex items-center justify-center whitespace-nowrap rounded-lg px-3 py-1.5 text-sm font-medium transition-all {{ request()->query('status') === 'cancelled' ? 'bg-background text-foreground shadow-sm' : 'hover:bg-background/50 hover:text-foreground' }}">
                Cancelled <span class="ml-1.5 rounded-full bg-destructive/15 px-2 py-0.5 text-xs text-destructive">{{ $counts['cancelled'] }}</span>
            </a>
        </div>

        <div class="rounded-lg border bg-card text-card-foreground shadow-sm">
            <div class="relative w-full overflow-auto">
                <table class="w-full caption-bottom text-sm">
                    <thead class="[&_tr]:border-b">
                        <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted bg-muted/50">
                            <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Reference</th>
                            <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Item</th>
                            <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Type</th>
                            <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground hidden md:table-cell">Customer</th>
                            <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground hidden md:table-cell">Dates</th>
                            <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground hidden lg:table-cell">Amount</th>
                            <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Status</th>
                            <th class="h-12 px-4 align-middle font-medium text-muted-foreground text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="[&_tr:last-child]:border-0">
                        @forelse($bookings as $booking)
                            @php
                                $firstItem = $booking->items->first();
                                $bookingable = $firstItem ? $firstItem->bookingable : null;
                                $itemType = $firstItem ? basename(str_replace('\\', '/', $firstItem->bookingable_type)) : 'N/A';
                            @endphp
                            <tr class="border-b transition-colors hover:bg-muted/30">
                                <td class="p-4 align-middle font-mono text-xs">{{ $booking->booking_reference }}</td>
                                <td class="p-4 align-middle font-medium">{{ $bookingable->name ?? 'N/A' }}</td>
                                <td class="p-4 align-middle">
                                    <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold bg-background/50 border-input capitalize font-normal">
                                        {{ $itemType }}
                                    </div>
                                </td>
                                <td class="p-4 align-middle hidden md:table-cell">
                                    <div class="flex flex-col">
                                        <span class="font-medium">{{ $booking->user->name }}</span>
                                        <span class="text-xs text-muted-foreground">{{ $booking->user->email }}</span>
                                    </div>
                                </td>
                                <td class="p-4 align-middle hidden md:table-cell text-muted-foreground text-xs">
                                    {{ $booking->start_time->format('Y-m-d') }} → {{ $booking->end_time->format('Y-m-d') }}
                                </td>
                                <td class="p-4 align-middle hidden lg:table-cell font-medium">
                                    ${{ number_format($booking->total_amount, 2) }}
                                </td>
                                <td class="p-4 align-middle">
                                    @php
                                        $statusClasses = [
                                            'pending' => 'bg-amber-500 text-white',
                                            'confirmed' => 'bg-emerald-500 text-white',
                                            'completed' => 'bg-blue-500 text-white',
                                            'cancelled' => 'bg-destructive text-white',
                                        ];
                                        $class = $statusClasses[$booking->status] ?? 'bg-secondary text-secondary-foreground';
                                    @endphp
                                    <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent {{ $class }} capitalize">
                                        {{ $booking->status }}
                                    </div>
                                </td>
                                <td class="p-4 align-middle text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        @if($booking->status === 'pending')
                                            <form action="{{ route('admin.bookings.approve', $booking) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex items-center justify-center rounded-md text-sm font-medium hover:bg-accent text-emerald-600 h-8 w-8" title="Confirm">
                                                    <i data-lucide="check" class="h-4 w-4"></i>
                                                </button>
                                            </form>
                                        @endif

                                        @if($booking->status === 'confirmed')
                                            <form action="{{ route('admin.bookings.complete', $booking) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex items-center justify-center rounded-md text-sm font-medium hover:bg-accent text-blue-600 h-8 w-8" title="Complete">
                                                    <i data-lucide="check-check" class="h-4 w-4"></i>
                                                </button>
                                            </form>
                                        @endif

                                        @if($booking->status !== 'cancelled' && $booking->status !== 'completed')
                                            <form action="{{ route('admin.bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Cancel this booking?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex items-center justify-center rounded-md text-sm font-medium hover:bg-accent text-destructive h-8 w-8" title="Cancel">
                                                    <i data-lucide="x" class="h-4 w-4"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="p-8 text-center text-muted-foreground">
                                    No bookings found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($bookings->hasPages())
                <div class="p-4 border-t">
                    {{ $bookings->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
