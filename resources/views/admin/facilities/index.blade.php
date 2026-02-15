@extends('layouts.admin')

@section('content')
    <div class="space-y-4" x-data="{ activeTab: 'all', showFacilityModal: false }">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Facilities</h1>
                <p class="text-sm text-muted-foreground">Manage rentable spaces and venues</p>
            </div>
            <button @click="showFacilityModal = true"
                class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2">
                <i data-lucide="plus" class="mr-2 h-4 w-4"></i> Add Facility
            </button>
        </div>

        <div class="flex items-center p-1 rounded-xl bg-muted text-muted-foreground w-fit mb-4">
            <button @click="activeTab = 'all'"
                :class="activeTab === 'all' ? 'bg-background text-foreground shadow-sm' : 'hover:bg-background/50 hover:text-foreground'"
                class="inline-flex items-center justify-center whitespace-nowrap rounded-lg px-3 py-1.5 text-sm font-medium ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50">
                All
            </button>
            <button @click="activeTab = 'pending'"
                :class="activeTab === 'pending' ? 'bg-background text-foreground shadow-sm' : 'hover:bg-background/50 hover:text-foreground'"
                class="inline-flex items-center justify-center whitespace-nowrap rounded-lg px-3 py-1.5 text-sm font-medium ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50">
                Pending <span
                    class="ml-1.5 rounded-full bg-amber-500/15 px-2 py-0.5 text-xs text-amber-700">{{ $pendingFacilities->count() }}</span>
            </button>
            <button @click="activeTab = 'approved'"
                :class="activeTab === 'approved' ? 'bg-background text-foreground shadow-sm' : 'hover:bg-background/50 hover:text-foreground'"
                class="inline-flex items-center justify-center whitespace-nowrap rounded-lg px-3 py-1.5 text-sm font-medium ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50">
                Approved <span
                    class="ml-1.5 rounded-full bg-emerald-500/15 px-2 py-0.5 text-xs text-emerald-700">{{ $approvedFacilities->total() }}</span>
            </button>
        </div>

        <!-- Content Area -->
        <div class="rounded-lg border bg-card text-card-foreground shadow-sm">
            <!-- All Facilities Table -->
            <div x-show="activeTab === 'all'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                @if($allFacilities->count() > 0)
                <div class="p-4 border-b">
                    <h3 class="font-semibold text-lg flex items-center gap-2">
                        All Facilities
                    </h3>
                </div>
                <div class="relative w-full overflow-auto">
                    <table class="w-full caption-bottom text-sm">
                        <thead class="[&_tr]:border-b">
                            <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted bg-muted/50">
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Name</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Vendor</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Type</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Price</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Status</th>
                                <th class="h-12 px-4 align-middle font-medium text-muted-foreground text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="[&_tr:last-child]:border-0">
                            @foreach($allFacilities as $facility)
                            <tr class="border-b transition-colors hover:bg-muted/30 data-[state=selected]:bg-muted">
                                <td class="p-4 align-middle font-medium">{{ $facility->name }}</td>
                                <td class="p-4 align-middle">{{ $facility->vendor->business_name ?? 'N/A' }}</td>
                                <td class="p-4 align-middle">
                                    <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-secondary text-secondary-foreground hover:bg-secondary/80">
                                        {{ $facility->type }}
                                    </div>
                                </td>
                                <td class="p-4 align-middle text-muted-foreground">${{ $facility->base_price }} / {{ $facility->pricing_model }}</td>
                                <td class="p-4 align-middle">
                                    @if($facility->is_approved)
                                        <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-emerald-500 text-white shadow hover:bg-emerald-500/80">Approved</div>
                                    @else
                                        <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-amber-500 text-white shadow hover:bg-amber-500/80">Pending</div>
                                    @endif
                                </td>
                                <td class="p-4 align-middle text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        @if(!$facility->is_approved)
                                        <form action="{{ route('admin.facilities.approve', $facility) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:bg-emerald-100 hover:text-emerald-700 h-8 w-8 text-emerald-600" title="Approve">
                                                <i data-lucide="check" class="h-4 w-4"></i>
                                            </button>
                                        </form>
                                        @endif
                                        <form action="{{ route('admin.facilities.reject', $facility) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:bg-destructive/10 hover:text-destructive h-8 w-8 text-destructive" title="Reject / Delete">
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
                <div class="p-4">
                    {{ $allFacilities->appends(['activeTab' => 'all'])->links() }}
                </div>
                @else
                    <div class="p-8 text-center text-muted-foreground">
                        No facilities found.
                    </div>
                @endif
            </div>

            <!-- Pending Facilities Table -->
            <div x-show="activeTab === 'pending'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                @if($pendingFacilities->count() > 0)
                <div class="p-4 border-b">
                     <h3 class="font-semibold text-lg flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                        Pending Approval
                    </h3>
                </div>
                <div class="relative w-full overflow-auto">
                    <table class="w-full caption-bottom text-sm">
                        <thead class="[&_tr]:border-b">
                            <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted bg-muted/50">
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Name</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Vendor</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Type</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Price</th>
                                <th class="h-12 px-4 align-middle font-medium text-muted-foreground text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="[&_tr:last-child]:border-0">
                            @foreach($pendingFacilities as $facility)
                            <tr class="border-b transition-colors hover:bg-muted/30 data-[state=selected]:bg-muted">
                                <td class="p-4 align-middle font-medium">{{ $facility->name }}</td>
                                <td class="p-4 align-middle">{{ $facility->vendor->business_name ?? 'N/A' }}</td>
                                <td class="p-4 align-middle">
                                    <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-secondary text-secondary-foreground hover:bg-secondary/80">
                                        {{ $facility->type }}
                                    </div>
                                </td>
                                <td class="p-4 align-middle text-muted-foreground">${{ $facility->base_price }} / {{ $facility->pricing_model }}</td>
                                <td class="p-4 align-middle text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <form action="{{ route('admin.facilities.approve', $facility) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:bg-emerald-100 hover:text-emerald-700 h-8 w-8 text-emerald-600" title="Approve">
                                                <i data-lucide="check" class="h-4 w-4"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.facilities.reject', $facility) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:bg-destructive/10 hover:text-destructive h-8 w-8 text-destructive" title="Reject">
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
                @elseif(request()->query('activeTab') === 'pending')
                    <div class="p-8 text-center text-muted-foreground">
                        No pending facilities found.
                    </div>
                @endif
            </div>

            <!-- Approved Facilities Table -->
            <div x-show="activeTab === 'approved'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                @if($approvedFacilities->count() > 0)
                <div class="p-4 border-b border-t bg-muted/20">
                    <h3 class="font-semibold text-lg flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Approved Facilities
                    </h3>
                </div>
                <div class="relative w-full overflow-auto">
                    <table class="w-full caption-bottom text-sm">
                        <thead class="[&_tr]:border-b">
                            <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted bg-muted/50">
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Name</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Vendor</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Type</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Price</th>
                                <th class="h-12 px-4 align-middle font-medium text-muted-foreground text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="[&_tr:last-child]:border-0">
                            @foreach($approvedFacilities as $facility)
                            <tr class="border-b transition-colors hover:bg-muted/30 data-[state=selected]:bg-muted">
                                <td class="p-4 align-middle font-medium">{{ $facility->name }}</td>
                                <td class="p-4 align-middle">{{ $facility->vendor->business_name ?? 'N/A' }}</td>
                                <td class="p-4 align-middle">
                                    <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent bg-secondary text-secondary-foreground hover:bg-secondary/80">
                                        {{ $facility->type }}
                                    </div>
                                </td>
                                <td class="p-4 align-middle text-muted-foreground">${{ $facility->base_price }} / {{ $facility->pricing_model }}</td>
                                <td class="p-4 align-middle text-right">
                                    <div class="flex items-center justify-end gap-1">
                                         <form action="{{ route('admin.facilities.reject', $facility) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 hover:bg-destructive/10 hover:text-destructive h-8 w-8 text-destructive" title="Reject / Unapprove">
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
                <div class="p-4">
                    {{ $approvedFacilities->appends(['activeTab' => 'approved'])->links() }}
                </div>
                @else
                    <div class="p-8 text-center text-muted-foreground">
                        No approved facilities found.
                    </div>
                @endif
            </div>
        </div>

        <!-- Facility Modal -->
        <div x-show="showFacilityModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-background/80 backdrop-blur-sm"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            
            <div class="fixed inset-0" @click="showFacilityModal = false"></div>

            <div class="z-50 grid w-full max-w-lg gap-4 border bg-card p-6 shadow-lg duration-200 sm:rounded-lg max-h-[90vh] overflow-y-auto"
                 x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
                
                <div class="flex flex-col space-y-1.5 text-center sm:text-left">
                    <h2 class="text-lg font-semibold leading-none tracking-tight">Facility Details</h2>
                    <p class="text-sm text-muted-foreground">Add new facility information.</p>
                </div>
                
                <form action="{{ route('admin.facilities.store') }}" method="POST">
                    @csrf
                    <div class="grid gap-4 py-4">
                         <div class="space-y-1">
                            <label class="text-sm font-medium leading-none">Name</label>
                            <input name="name" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2" placeholder="Grand Hall" required />
                        </div>
                         <div class="space-y-1">
                            <label class="text-sm font-medium leading-none">Type</label>
                            <select name="type" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2">
                                <option>Conference Room</option>
                                <option>Studio</option>
                                <option>Theater</option>
                                <option>Hall</option>
                                <option>Coworking Desk</option>
                                <option>Private Office</option>
                                <option>Meeting Room</option>
                                <option>Classroom</option>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="text-sm font-medium leading-none">Vendor</label>
                            <select name="vendor_id" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2" required>
                                <option value="" disabled selected>Select a vendor</option>
                                @foreach($vendors as $vendor)
                                    <option value="{{ $vendor->id }}">{{ $vendor->business_name }} ({{ $vendor->name }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="text-sm font-medium leading-none">Location</label>
                            <input name="location" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2" placeholder="Main Building, Floor 1" required />
                        </div>
                        <div class="space-y-1">
                            <label class="text-sm font-medium leading-none">Description</label>
                            <textarea name="description" class="flex min-h-[80px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2" placeholder="Describe the facility..." required></textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="text-sm font-medium leading-none">Price</label>
                                <input name="price" type="number" step="0.01" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2" placeholder="0.00" required />
                            </div>
                            <div class="space-y-1">
                                <label class="text-sm font-medium leading-none">Pricing Model</label>
                                <select name="pricing_model" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2">
                                    <option value="hour">Per Hour</option>
                                    <option value="day">Per Day</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-col-reverse sm:flex-row sm:justify-end sm:space-x-2">
                        <button type="button" @click="showFacilityModal = false" class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-10 px-4 py-2 mt-2 sm:mt-0">
                            Cancel
                        </button>
                        <button type="submit" class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2">
                            Save Changes
                        </button>
                    </div>
                </form>
                
                <button @click="showFacilityModal = false" class="absolute right-4 top-4 rounded-sm opacity-70 ring-offset-background transition-opacity hover:opacity-100 focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2">
                    <i data-lucide="x" class="h-4 w-4"></i>
                    <span class="sr-only">Close</span>
                </button>
            </div>
        </div>

    </div>
@endsection
