@extends('layouts.customer')

@section('content')
    <div class="max-w-xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-foreground">Confirm Booking Request</h1>
            <p class="text-muted-foreground">Please review the details below before submitting.</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-md bg-red-50 p-4 text-sm text-red-700">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-xl border border-border bg-card p-6">
            <div class="flex items-start gap-4 mb-6">
                <div class="h-20 w-20 rounded-lg bg-muted overflow-hidden">
                    @if (isset($item->photos) && count($item->photos) > 0)
                        <img src="{{ Storage::url($item->photos[0]) }}" alt="{{ $item->name }}"
                            class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full w-full items-center justify-center bg-secondary">
                            <i data-lucide="{{ $type == 'facility' ? 'building-2' : 'wrench' }}"
                                class="h-8 w-8 text-muted-foreground"></i>
                        </div>
                    @endif
                </div>
                <div>
                    <h3 class="font-semibold text-foreground">{{ $item->name }}</h3>
                    <p class="text-sm text-muted-foreground">{{ $type == 'facility' ? $item->location : $item->type }}
                    </p>
                    <div class="mt-1 inline-flex items-center rounded-full bg-primary/10 px-2 py-0.5 text-xs font-medium text-primary">
                        {{ ucfirst($type) }}
                    </div>
                </div>
            </div>

            <div class="space-y-4 border-t border-border pt-4">
                <div class="flex justify-between">
                    <span class="text-muted-foreground">Date</span>
                    <span class="font-medium">{{ \Carbon\Carbon::parse($date)->format('F j, Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-muted-foreground">Time</span>
                    <span class="font-medium">{{ \Carbon\Carbon::parse($startTime)->format('g:i A') }} -
                        {{ \Carbon\Carbon::parse($endTime)->format('g:i A') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-muted-foreground">Price Rate</span>
                    <span class="font-medium">₦{{ number_format($type == 'facility' ? $item->base_price : $item->price) }} /
                        {{ $item->pricing_model }}</span>
                </div>

                <div class="border-t border-border pt-4 flex justify-between items-center">
                    <span class="font-bold text-lg">Total Estimated</span>
                    <span class="font-bold text-xl text-primary">₦{{ number_format($totalAmount) }}</span>
                </div>
            </div>

            <form action="{{ route('bookings.store') }}" method="POST" class="mt-8">
                @csrf
                <input type="hidden" name="type" value="{{ $type }}">
                <input type="hidden" name="id" value="{{ $item->id }}">
                <input type="hidden" name="date" value="{{ $date }}">
                <input type="hidden" name="start_time" value="{{ $startTime }}">
                <input type="hidden" name="end_time" value="{{ $endTime }}">

                <button type="submit"
                    class="w-full inline-flex h-11 items-center justify-center rounded-md bg-primary px-4 py-2 text-base font-medium text-primary-foreground hover:bg-primary/90 transition-colors">
                    Confirm & Send Request
                </button>
                <a href="{{ url()->previous() }}" class="block text-center mt-4 text-sm text-muted-foreground hover:underline">
                    Cancel
                </a>
            </form>
        </div>
    </div>
@endsection
