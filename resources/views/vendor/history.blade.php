@extends('layouts.vendor')

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-foreground">Order History</h1>
        <select class="flex h-10 w-36 rounded-md border border-input bg-background px-3 py-2 text-sm">
            <option value="all">All</option>
            <option value="in-progress">In Progress</option>
            <option value="pending">Pending</option>
            <option value="completed">Completed</option>
            <option value="cancelled">Cancelled</option>
        </select>
    </div>

    <div class="mt-6 overflow-hidden rounded-xl border border-border bg-card">
        <table class="w-full text-left text-sm">
            <thead class="bg-muted/50 border-b border-border">
                <tr>
                    <th class="px-4 py-3 font-semibold">Order ID</th>
                    <th class="px-4 py-3 font-semibold">Facility</th>
                    <th class="px-4 py-3 font-semibold">Date & Time</th>
                    <th class="px-4 py-3 font-semibold">Amount</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-4 py-3 font-semibold"></th>
                </tr>
            </thead>
            <tbody id="history-body">
                @php
                    $mockOrders = [
                        ['id' => 'LAG-YB-FCAPX-0001', 'facility' => 'Yoghurt Process Hub', 'location' => 'Lekki, Lagos', 'date' => 'Nov 18, 2025', 'time' => '9:00 AM - 5:00 PM', 'status' => 'In Progress', 'statusColor' => 'bg-blue-100 text-blue-700', 'amount' => '₦65,000'],
                        ['id' => 'LAG-YB-FCAPX-0002', 'facility' => 'Dry Storage Rooms', 'location' => 'Surulere, Lagos', 'date' => 'Nov 20, 2025', 'time' => '10:00 AM - 2:00 PM', 'status' => 'Pending', 'statusColor' => 'bg-yellow-100 text-yellow-700', 'amount' => '₦25,000'],
                        ['id' => 'LAG-YB-FCAPX-0003', 'facility' => 'Cooling Chamber A', 'location' => 'Ikeja, Lagos', 'date' => 'Nov 15, 2025', 'time' => '8:00 AM - 4:00 PM', 'status' => 'Completed', 'statusColor' => 'bg-green-100 text-green-700', 'amount' => '₦45,000'],
                        ['id' => 'LAG-YB-FCAPX-0006', 'facility' => 'Cold Room 2', 'location' => 'Lekki, Lagos', 'date' => 'Nov 8, 2025', 'time' => '6:00 AM - 6:00 PM', 'status' => 'Cancelled', 'statusColor' => 'bg-red-100 text-red-700', 'amount' => '₦80,000'],
                        ['id' => 'LAG-YB-FCAPX-0007', 'facility' => 'Dry Storage Rooms', 'location' => 'Surulere, Lagos', 'date' => 'Nov 5, 2025', 'time' => '9:00 AM - 5:00 PM', 'status' => 'Completed', 'statusColor' => 'bg-green-100 text-green-700', 'amount' => '₦65,000'],
                        ['id' => 'LAG-YB-FCAPX-0008', 'facility' => 'Yoghurt Process Hub', 'location' => 'Lekki, Lagos', 'date' => 'Nov 1, 2025', 'time' => '10:00 AM - 4:00 PM', 'status' => 'Completed', 'statusColor' => 'bg-green-100 text-green-700', 'amount' => '₦50,000'],
                    ];
                @endphp

                @foreach ($mockOrders as $order)
                    <tr class="border-b border-border hover:bg-muted/30 transition-colors">
                        <td class="px-4 py-3 font-medium text-muted-foreground whitespace-nowrap">#{{ $order['id'] }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-bold text-foreground">{{ $order['facility'] }}</div>
                            <div class="text-[10px] text-muted-foreground flex items-center gap-1">
                                <i data-lucide="map-pin" class="h-2 w-2"></i> {{ $order['location'] }}
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-foreground">{{ $order['date'] }}</div>
                            <div class="text-xs text-muted-foreground">{{ $order['time'] }}</div>
                        </td>
                        <td class="px-4 py-3 font-bold text-foreground">{{ $order['amount'] }}</td>
                        <td class="px-4 py-3">
                            <span
                                class="inline-flex items-center rounded-full {{ $order['statusColor'] }} px-2 py-0.5 text-[10px] font-semibold">{{ $order['status'] }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <button class="text-muted-foreground hover:text-foreground transition-colors">
                                <i data-lucide="more-horizontal" class="h-4 w-4"></i>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
