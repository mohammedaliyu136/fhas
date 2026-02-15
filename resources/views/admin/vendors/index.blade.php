@extends('layouts.admin')

@section('content')
    <div class="space-y-4" x-data="{ 
        activeTab: 'pending', 
        showVendorModal: false,
        resetModalOpen: false, 
        selectedVendor: { id: null, name: '' },
        openResetModal(vendor) {
            this.selectedVendor = vendor;
            this.resetModalOpen = true;
        }
    }">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Vendors</h1>
                <p class="text-sm text-muted-foreground">Manage vendor relationships</p>
            </div>
            <button @click="showVendorModal = true"
                class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2">
                <i data-lucide="plus" class="mr-2 h-4 w-4"></i> Add Vendor
            </button>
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

        <div class="w-full">
             <!-- Tabs / Filters -->
            <div class="flex items-center p-1 rounded-xl bg-muted text-muted-foreground w-fit mb-4">
                 <button @click="activeTab = 'pending'"
                    :class="activeTab === 'pending' ? 'bg-background text-foreground shadow-sm' : 'hover:bg-background/50 hover:text-foreground'"
                    class="inline-flex items-center justify-center whitespace-nowrap rounded-lg px-3 py-1.5 text-sm font-medium ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50">
                    Pending <span
                        class="ml-1.5 rounded-full bg-amber-500/15 px-2 py-0.5 text-xs text-amber-700">{{ $pendingVendors->total() }}</span>
                </button>
                <button @click="activeTab = 'approved'"
                    :class="activeTab === 'approved' ? 'bg-background text-foreground shadow-sm' : 'hover:bg-background/50 hover:text-foreground'"
                    class="inline-flex items-center justify-center whitespace-nowrap rounded-lg px-3 py-1.5 text-sm font-medium ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50">
                    Approved <span
                        class="ml-1.5 rounded-full bg-emerald-500/15 px-2 py-0.5 text-xs text-emerald-700">{{ $approvedVendors->total() }}</span>
                </button>
            </div>

            <!-- Content Area -->
            <div class="rounded-lg border bg-card text-card-foreground shadow-sm">
                
                <!-- Pending Vendors Table -->
                <div x-show="activeTab === 'pending'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                     @if($pendingVendors->count() > 0)
                    <div class="relative w-full overflow-auto">
                        <table class="w-full caption-bottom text-sm">
                            <thead class="[&_tr]:border-b">
                                <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted bg-muted/50">
                                    <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Business Name</th>
                                    <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Contact</th>
                                    <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Email</th>
                                    <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Registered</th>
                                    <th class="h-12 px-4 align-middle font-medium text-muted-foreground text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="[&_tr:last-child]:border-0">
                                @foreach($pendingVendors as $vendor)
                                <tr class="border-b transition-colors hover:bg-muted/30 data-[state=selected]:bg-muted">
                                    <td class="p-4 align-middle font-medium">{{ $vendor->business_name }}</td>
                                    <td class="p-4 align-middle">{{ $vendor->name }}</td>
                                    <td class="p-4 align-middle text-muted-foreground">{{ $vendor->email }}</td>
                                     <td class="p-4 align-middle text-muted-foreground">{{ $vendor->created_at->format('M d, Y') }}</td>
                                    <td class="p-4 align-middle text-right">
                                        <div class="flex items-center justify-end gap-1">
                                             <form action="{{ route('admin.vendors.approve', $vendor) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:bg-emerald-100 hover:text-emerald-700 h-8 w-8 text-emerald-600" title="Approve">
                                                    <i data-lucide="check" class="h-4 w-4"></i>
                                                </button>
                                             </form>
                                             <form action="{{ route('admin.vendors.reject', $vendor) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:bg-destructive/10 hover:text-destructive h-8 w-8 text-destructive" title="Reject">
                                                    <i data-lucide="trash-2" class="h-4 w-4"></i>
                                                </button>
                                             </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="p-4 border-t">
                        {{ $pendingVendors->links() }}
                    </div>
                    @else
                        <div class="p-8 text-center text-muted-foreground">
                            No pending vendors found.
                        </div>
                    @endif
                </div>

                <!-- Approved Vendors Table -->
                <div x-show="activeTab === 'approved'" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                     @if($approvedVendors->count() > 0)
                    <div class="relative w-full overflow-auto">
                        <table class="w-full caption-bottom text-sm">
                            <thead class="[&_tr]:border-b">
                                <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted bg-muted/50">
                                    <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Business Name</th>
                                    <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Contact</th>
                                    <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Email</th>
                                    <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Status</th>
                                    <th class="h-12 px-4 align-middle font-medium text-muted-foreground text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="[&_tr:last-child]:border-0">
                                @foreach($approvedVendors as $vendor)
                                <tr class="border-b transition-colors hover:bg-muted/30 data-[state=selected]:bg-muted">
                                    <td class="p-4 align-middle font-medium">{{ $vendor->business_name }}</td>
                                    <td class="p-4 align-middle">{{ $vendor->name }}</td>
                                    <td class="p-4 align-middle text-muted-foreground">{{ $vendor->email }}</td>
                                    <td class="p-4 align-middle">
                                        <div
                                            class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-primary text-primary-foreground hover:bg-primary/80 capitalize">
                                            approved
                                        </div>
                                    </td>
                                    <td class="p-4 align-middle text-right">
                                        <div class="flex items-center justify-end gap-1">
                                            <button 
                                                @click="openResetModal({ id: {{ $vendor->id }}, name: '{{ addslashes($vendor->business_name) }}' })"
                                                class="inline-flex items-center justify-center rounded-md text-sm font-medium hover:bg-accent h-8 w-8" title="Reset Password">
                                                <i data-lucide="key-round" class="h-4 w-4 text-slate-600"></i>
                                            </button>
                                            <form action="{{ route('admin.vendors.reject', $vendor) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:bg-destructive/10 hover:text-destructive h-8 w-8 text-destructive" title="Revoke Approval">
                                                    <i data-lucide="ban" class="h-4 w-4"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                     <div class="p-4 border-t">
                        {{ $approvedVendors->links() }}
                    </div>
                     @else
                        <div class="p-8 text-center text-muted-foreground">
                            No approved vendors found.
                        </div>
                    @endif
                </div>

            </div>
        </div>

        {{-- Vendor creation Modal --}}
        <div x-show="showVendorModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" x-cloak>
            <div class="z-50 w-full max-w-lg bg-white rounded-lg shadow-xl overflow-hidden" @click.away="showVendorModal = false">
                <div class="px-6 py-4 border-b flex items-center justify-between bg-primary text-primary-foreground">
                    <h2 class="text-lg font-semibold tracking-tight">Add New Vendor</h2>
                    <button @click="showVendorModal = false" class="hover:bg-white/10 p-1 rounded-md transition-colors">
                        <i data-lucide="x" class="h-5 w-5"></i>
                    </button>
                </div>
                
                <form action="{{ route('admin.vendors.store') }}" method="POST" class="p-6">
                    @csrf
                    <div class="grid gap-4 py-4">
                        <div class="space-y-1">
                            <label class="text-sm font-medium leading-none">Business Name</label>
                            <input name="business_name" required class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus-visible:outline-none focus:ring-2 focus:ring-ring" placeholder="Acme Corp" />
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="text-sm font-medium leading-none">Contact Name</label>
                                <input name="contact_name" required class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus-visible:outline-none focus:ring-2 focus:ring-ring" placeholder="Jane Doe" />
                            </div>
                            <div class="space-y-1">
                                <label class="text-sm font-medium leading-none">Email</label>
                                <input name="email" type="email" required class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus-visible:outline-none focus:ring-2 focus:ring-ring" placeholder="jane@acme.com" />
                            </div>
                        </div>
                         <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="text-sm font-medium leading-none">Phone</label>
                                <input name="phone" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus-visible:outline-none focus:ring-2 focus:ring-ring" placeholder="(555) 000-0000" />
                            </div>
                            <div class="space-y-1">
                                <label class="text-sm font-medium leading-none">Category</label>
                                <select name="category" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus-visible:outline-none focus:ring-2 focus:ring-ring">
                                    <option>Technology</option>
                                    <option>Event Services</option>
                                    <option>Logistics</option>
                                    <option>Catering</option>
                                    <option>Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex justify-end gap-3 pt-4 border-t">
                        <button type="button" @click="showVendorModal = false" class="px-4 py-2 border rounded-md text-sm font-medium hover:bg-gray-50 transition-colors">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-primary text-primary-foreground rounded-md text-sm font-medium hover:bg-primary/90 transition-colors">
                            Save Vendor
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Reset Password Modal --}}
        <div x-show="resetModalOpen" 
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50"
             x-cloak
             @keydown.escape.window="resetModalOpen = false">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-md overflow-hidden" @click.away="resetModalOpen = false">
                <div class="px-6 py-4 border-b flex items-center justify-between bg-primary text-primary-foreground">
                    <h3 class="text-lg font-semibold">Reset Vendor Password</h3>
                    <button @click="resetModalOpen = false" class="hover:bg-white/10 p-1 rounded-md">
                        <i data-lucide="x" class="h-5 w-5"></i>
                    </button>
                </div>
                
                <form :action="'{{ url('admin/vendors') }}/' + selectedVendor.id + '/update-password'" method="POST" class="p-6 space-y-4">
                    @csrf
                    @method('PATCH')
                    
                    <div>
                        <p class="text-sm text-muted-foreground mb-4">
                            Updating password for <span class="font-semibold text-foreground" x-text="selectedVendor.name"></span>
                        </p>
                    </div>

                    <div class="space-y-2">
                        <label for="password" class="text-sm font-medium">New Password</label>
                        <input type="password" id="password" name="password" required
                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus-visible:outline-none focus:ring-2 focus:ring-ring">
                        @error('password')
                            <p class="text-sm font-medium text-destructive">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="password_confirmation" class="text-sm font-medium">Confirm New Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus-visible:outline-none focus:ring-2 focus:ring-ring">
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
