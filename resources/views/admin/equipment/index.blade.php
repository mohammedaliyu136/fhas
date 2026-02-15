@extends('layouts.admin')

@section('content')
    <div class="space-y-4" x-data="{ activeTab: 'all', showEquipmentModal: false }">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Equipment</h1>
                <p class="text-sm text-muted-foreground">Manage rentable tools and machinery</p>
            </div>
            <button @click="showEquipmentModal = true"
                class="inline-flex items-center justify-center rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-10 px-4 py-2">
                <i data-lucide="plus" class="mr-2 h-4 w-4"></i> Add Equipment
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
                    class="ml-1.5 rounded-full bg-amber-500/15 px-2 py-0.5 text-xs text-amber-700">{{ $pendingEquipment->count() }}</span>
            </button>
            <button @click="activeTab = 'approved'"
                :class="activeTab === 'approved' ? 'bg-background text-foreground shadow-sm' : 'hover:bg-background/50 hover:text-foreground'"
                class="inline-flex items-center justify-center whitespace-nowrap rounded-lg px-3 py-1.5 text-sm font-medium ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50">
                Approved <span
                    class="ml-1.5 rounded-full bg-emerald-500/15 px-2 py-0.5 text-xs text-emerald-700">{{ $approvedEquipment->total() }}</span>
            </button>
        </div>

        <!-- Content Area -->
        <div class="rounded-lg border bg-card text-card-foreground shadow-sm">
            <!-- All Equipment Table -->
            <div x-show="activeTab === 'all'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                @if($allEquipment->count() > 0)
                <div class="p-4 border-b">
                    <h3 class="font-semibold text-lg">All Equipment</h3>
                </div>
                <div class="relative w-full overflow-auto">
                    <table class="w-full caption-bottom text-sm">
                        <thead class="[&_tr]:border-b">
                            <tr class="border-b transition-colors hover:bg-muted/50 bg-muted/50">
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Name</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Vendor</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Type</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Condition</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Price</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Status</th>
                                <th class="h-12 px-4 align-middle font-medium text-muted-foreground text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="[&_tr:last-child]:border-0">
                            @foreach($allEquipment as $item)
                            <tr class="border-b transition-colors hover:bg-muted/30">
                                <td class="p-4 align-middle font-medium">{{ $item->name }}</td>
                                <td class="p-4 align-middle">{{ $item->vendor->business_name ?? 'N/A' }}</td>
                                <td class="p-4 align-middle">
                                    <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition-colors bg-secondary text-secondary-foreground">
                                        {{ $item->type }}
                                    </div>
                                </td>
                                <td class="p-4 align-middle text-muted-foreground">{{ $item->condition }}</td>
                                <td class="p-4 align-middle text-muted-foreground">${{ $item->price }} / {{ $item->pricing_model }}</td>
                                <td class="p-4 align-middle">
                                    @if($item->is_approved)
                                        <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold bg-emerald-500 text-white shadow">Approved</div>
                                    @else
                                        <div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold bg-amber-500 text-white shadow">Pending</div>
                                    @endif
                                </td>
                                <td class="p-4 align-middle text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        @if(!$item->is_approved)
                                        <form action="{{ route('admin.equipment.approve', $item) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="inline-flex items-center justify-center rounded-md text-emerald-600 hover:bg-emerald-100 h-8 w-8" title="Approve">
                                                <i data-lucide="check" class="h-4 w-4"></i>
                                            </button>
                                        </form>
                                        @endif
                                        <form action="{{ route('admin.equipment.reject', $item) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="inline-flex items-center justify-center rounded-md text-destructive hover:bg-destructive/10 h-8 w-8" title="Reject / Delete">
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
                    {{ $allEquipment->appends(['activeTab' => 'all'])->links() }}
                </div>
                @else
                    <div class="p-8 text-center text-muted-foreground">No equipment found.</div>
                @endif
            </div>

            <!-- Pending Equipment Table -->
            <div x-show="activeTab === 'pending'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                @if($pendingEquipment->count() > 0)
                <div class="p-4 border-b">
                     <h3 class="font-semibold text-lg flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                        Pending Approval
                    </h3>
                </div>
                <div class="relative w-full overflow-auto">
                    <table class="w-full caption-bottom text-sm">
                        <thead class="[&_tr]:border-b">
                            <tr class="border-b transition-colors hover:bg-muted/50 bg-muted/50">
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Name</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Vendor</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Type</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Price</th>
                                <th class="h-12 px-4 align-middle font-medium text-muted-foreground text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="[&_tr:last-child]:border-0">
                            @foreach($pendingEquipment as $item)
                            <tr class="border-b transition-colors hover:bg-muted/30">
                                <td class="p-4 align-middle font-medium">{{ $item->name }}</td>
                                <td class="p-4 align-middle">{{ $item->vendor->business_name ?? 'N/A' }}</td>
                                <td class="p-4 align-middle">{{ $item->type }}</td>
                                <td class="p-4 align-middle">${{ $item->price }} / {{ $item->pricing_model }}</td>
                                <td class="p-4 align-middle text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <form action="{{ route('admin.equipment.approve', $item) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="inline-flex items-center justify-center rounded-md text-emerald-600 hover:bg-emerald-100 h-8 w-8" title="Approve">
                                                <i data-lucide="check" class="h-4 w-4"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.equipment.reject', $item) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="inline-flex items-center justify-center rounded-md text-destructive hover:bg-destructive/10 h-8 w-8" title="Reject">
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
                @else
                    <div class="p-8 text-center text-muted-foreground">No pending equipment found.</div>
                @endif
            </div>

            <!-- Approved Equipment Table -->
            <div x-show="activeTab === 'approved'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                @if($approvedEquipment->count() > 0)
                <div class="p-4 border-b">
                    <h3 class="font-semibold text-lg flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        Approved Equipment
                    </h3>
                </div>
                <div class="relative w-full overflow-auto">
                    <table class="w-full caption-bottom text-sm">
                        <thead class="[&_tr]:border-b">
                            <tr class="border-b transition-colors hover:bg-muted/50 bg-muted/50">
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Name</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Vendor</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Type</th>
                                <th class="h-12 px-4 text-left align-middle font-medium text-muted-foreground">Price</th>
                                <th class="h-12 px-4 align-middle font-medium text-muted-foreground text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="[&_tr:last-child]:border-0">
                            @foreach($approvedEquipment as $item)
                            <tr class="border-b transition-colors hover:bg-muted/30">
                                <td class="p-4 align-middle font-medium">{{ $item->name }}</td>
                                <td class="p-4 align-middle">{{ $item->vendor->business_name ?? 'N/A' }}</td>
                                <td class="p-4 align-middle">{{ $item->type }}</td>
                                <td class="p-4 align-middle">${{ $item->price }} / {{ $item->pricing_model }}</td>
                                <td class="p-4 align-middle text-right">
                                    <form action="{{ route('admin.equipment.reject', $item) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex items-center justify-center rounded-md text-destructive hover:bg-destructive/10 h-8 w-8" title="Unapprove">
                                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-4">
                    {{ $approvedEquipment->appends(['activeTab' => 'approved'])->links() }}
                </div>
                @else
                    <div class="p-8 text-center text-muted-foreground">No approved equipment found.</div>
                @endif
            </div>
        </div>

        <!-- Equipment Modal -->
        <div x-show="showEquipmentModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-background/80 backdrop-blur-sm">
            <div class="fixed inset-0" @click="showEquipmentModal = false"></div>
            <div class="z-50 grid w-full max-w-lg gap-4 border bg-card p-6 shadow-lg sm:rounded-lg max-h-[90vh] overflow-y-auto">
                <div class="flex flex-col space-y-1.5 text-center sm:text-left">
                    <h2 class="text-lg font-semibold">Equipment Details</h2>
                    <p class="text-sm text-muted-foreground">Add new equipment to the platform.</p>
                </div>
                
                <form action="{{ route('admin.equipment.store') }}" method="POST">
                    @csrf
                    <div class="grid gap-4 py-4">
                         <div class="space-y-1">
                            <label class="text-sm font-medium">Name</label>
                            <input name="name" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus:ring-2 focus:ring-ring" placeholder="Tractor / Milling Machine" required />
                        </div>
                         <div class="space-y-1">
                            <label class="text-sm font-medium">Type</label>
                            <select name="type" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus:ring-2 focus:ring-ring">
                                <option>Processing</option>
                                <option>Storage</option>
                                <option>Packaging</option>
                                <option>Farming</option>
                                <option>Transportation</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div class="space-y-1">
                            <label class="text-sm font-medium">Vendor</label>
                            <select name="vendor_id" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus:ring-2 focus:ring-ring" required>
                                <option value="" disabled selected>Select a vendor</option>
                                @foreach($vendors as $vendor)
                                    <option value="{{ $vendor->id }}">{{ $vendor->business_name }} ({{ $vendor->name }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="text-sm font-medium">Price</label>
                                <input name="price" type="number" step="0.01" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus:ring-2 focus:ring-ring" placeholder="0.00" required />
                            </div>
                            <div class="space-y-1">
                                <label class="text-sm font-medium">Pricing Model</label>
                                <select name="pricing_model" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus:ring-2 focus:ring-ring">
                                    <option value="hour">Per Hour</option>
                                    <option value="day">Per Day</option>
                                </select>
                            </div>
                        </div>
                        <div class="space-y-1">
                            <label class="text-sm font-medium">Condition</label>
                            <select name="condition" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm focus:ring-2 focus:ring-ring">
                                <option value="Excellent">Excellent</option>
                                <option value="Good">Good</option>
                                <option value="Fair">Fair</option>
                                <option value="Needs Repair">Needs Repair</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="flex flex-col-reverse sm:flex-row sm:justify-end sm:space-x-2">
                        <button type="button" @click="showEquipmentModal = false" class="inline-flex items-center justify-center rounded-md border border-input bg-background px-4 py-2 text-sm font-medium hover:bg-accent mt-2 sm:mt-0">Cancel</button>
                        <button type="submit" class="inline-flex items-center justify-center rounded-md bg-primary text-primary-foreground px-4 py-2 text-sm font-medium hover:bg-primary/90">Save Equipment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
