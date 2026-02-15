@extends('layouts.admin')

@section('content')
    <div class="space-y-4" x-data="{ 
        resetModalOpen: false, 
        selectedCustomer: { id: null, name: '' },
        openResetModal(customer) {
            this.selectedCustomer = customer;
            this.resetModalOpen = true;
        }
    }">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Customers</h1>
                <p class="text-sm text-muted-foreground">Manage your rental customers</p>
            </div>
            {{-- Optional: Add Customer Button --}}
        </div>

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-md text-sm mb-4 flex items-center gap-2">
                <i data-lucide="check-circle" class="h-4 w-4"></i>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-destructive/10 border border-destructive/20 text-destructive px-4 py-3 rounded-md text-sm mb-4 flex items-center gap-2">
                <i data-lucide="alert-circle" class="h-4 w-4"></i>
                <span>Please check the form for errors.</span>
            </div>
        @endif

        <form action="{{ route('admin.customers.index') }}" method="GET" class="relative max-w-sm">
            <i data-lucide="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search customers..."
                class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 pl-9">
        </form>

        <div class="rounded-lg border bg-card text-card-foreground shadow-sm">
            <div class="relative w-full overflow-auto">
                <table class="w-full caption-bottom text-sm">
                    <thead class="[&_tr]:border-b">
                        <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted bg-muted/50">
                            <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Name</th>
                            <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground hidden md:table-cell">Email</th>
                            <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Bookings</th>
                            <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Total Spent</th>
                            <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Joined At</th>
                            <th class="h-12 px-4 align-middle font-medium text-muted-foreground text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="[&_tr:last-child]:border-0">
                        @forelse($customers as $customer)
                            <tr class="border-b transition-colors hover:bg-muted/30">
                                <td class="p-4 align-middle font-medium">{{ $customer->name }}</td>
                                <td class="p-4 align-middle hidden md:table-cell text-muted-foreground">{{ $customer->email }}</td>
                                <td class="p-4 align-middle">{{ $customer->bookings_count }}</td>
                                <td class="p-4 align-middle font-medium">${{ number_format($customer->total_spent ?? 0, 2) }}</td>
                                <td class="p-4 align-middle text-muted-foreground text-xs">{{ $customer->created_at->format('M d, Y') }}</td>
                                <td class="p-4 align-middle text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <button 
                                            @click="openResetModal({ id: {{ $customer->id }}, name: '{{ addslashes($customer->name) }}' })"
                                            class="inline-flex items-center justify-center rounded-md text-sm font-medium hover:bg-accent h-8 w-8" title="Reset Password">
                                            <i data-lucide="key-round" class="h-4 w-4 text-slate-600"></i>
                                        </button>
                                        <button class="inline-flex items-center justify-center rounded-md text-sm font-medium hover:bg-accent text-destructive/70 h-8 w-8" title="Delete">
                                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-muted-foreground">
                                    No customers found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($customers->hasPages())
                <div class="p-4 border-t">
                    {{ $customers->links() }}
                </div>
            @endif
        </div>

        {{-- Reset Password Modal --}}
        <div x-show="resetModalOpen" 
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50"
             x-cloak
             @keydown.escape.window="resetModalOpen = false">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-md overflow-hidden" @click.away="resetModalOpen = false">
                <div class="px-6 py-4 border-b flex items-center justify-between bg-primary text-primary-foreground">
                    <h3 class="text-lg font-semibold">Reset Password</h3>
                    <button @click="resetModalOpen = false" class="hover:bg-white/10 p-1 rounded-md">
                        <i data-lucide="x" class="h-5 w-5"></i>
                    </button>
                </div>
                
                <form :action="'{{ url('admin/customers') }}/' + selectedCustomer.id" method="POST" class="p-6 space-y-4">
                    @csrf
                    @method('PATCH')
                    
                    <div>
                        <p class="text-sm text-muted-foreground mb-4">
                            Updating password for <span class="font-semibold text-foreground" x-text="selectedCustomer.name"></span>
                        </p>
                    </div>

                    <div class="space-y-2">
                        <label for="password" class="text-sm font-medium">New Password</label>
                        <input type="password" id="password" name="password" required
                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                        @error('password')
                            <p class="text-sm font-medium text-destructive">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="password_confirmation" class="text-sm font-medium">Confirm New Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                    </div>

                    <div class="pt-4 flex gap-3">
                        <button type="button" @click="resetModalOpen = false"
                            class="flex-1 px-4 py-2 border rounded-md text-sm font-medium hover:bg-gray-50 transition-colors">
                            Cancel
                        </button>
                        <button type="submit"
                            class="flex-1 px-4 py-2 bg-primary text-primary-foreground rounded-md text-sm font-medium hover:bg-primary/90 transition-colors">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
