@extends('layouts.vendor')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-6 flex items-center gap-4">
            <a href="{{ route('vendor.facilities.index') }}"
                class="inline-flex h-9 w-9 items-center justify-center rounded-md border border-input bg-background hover:bg-accent transition-colors">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
            </a>
            <h1 class="text-2xl font-bold text-foreground">Add New Facility</h1>
        </div>

        <div class="rounded-xl border border-border bg-card p-6">
            <form action="{{ route('vendor.facilities.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="space-y-2">
                    <label class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
                        for="name">Facility Name</label>
                    <input type="text" id="name" name="name" required
                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                        placeholder="e.g. Lagos Cold Storage A">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-sm font-medium leading-none" for="type">Type</label>
                        <select id="type" name="type" required
                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2">
                            <option value="">Select Type</option>
                            <option value="Cold Storage">Cold Storage</option>
                            <option value="Dry Storage">Dry Storage</option>
                            <option value="Kitchen">Kitchen</option>
                            <option value="Processing">Processing</option>
                            <option value="Warehouse">Warehouse</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium leading-none" for="location">Location</label>
                        <input type="text" id="location" name="location" required
                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                            placeholder="e.g. Ikeja, Lagos">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium leading-none" for="description">Description</label>
                    <textarea id="description" name="description" rows="4" required
                        class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                        placeholder="Describe your facility, amenities, etc."></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-sm font-medium leading-none" for="base_price">Base Price</label>
                        <input type="number" id="base_price" name="base_price" required min="0" step="0.01"
                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                            placeholder="0.00">
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium leading-none" for="pricing_model">Pricing Model</label>
                        <select id="pricing_model" name="pricing_model" required
                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                            <option value="hour">Per Hour</option>
                            <option value="day">Per Day</option>
                            <option value="session">Per Session</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium leading-none" for="rules">Rules (Optional)</label>
                    <textarea id="rules" name="rules" rows="3"
                        class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                        placeholder="e.g. No smoking, 24h notice required"></textarea>
                </div>

                <div class="flex items-center space-x-2">
                    <input type="checkbox" id="is_featured" name="is_featured" value="1"
                        class="h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary">
                    <label for="is_featured" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
                        Feature this listing (Appear on Home Page)
                    </label>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium leading-none" for="photos">Photos</label>
                    <input type="file" id="photos" name="photos[]" multiple accept="image/*"
                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm file:border-0 file:bg-transparent file:text-sm file:font-medium">
                    <p class="text-[10px] text-muted-foreground">Upload up to 5 images.</p>
                </div>

                <div class="pt-4 flex justify-end">
                    <button type="submit"
                        class="inline-flex h-10 items-center justify-center rounded-md bg-primary px-8 text-sm font-medium text-primary-foreground hover:bg-primary/90 transition-colors">
                        Create Facility
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
