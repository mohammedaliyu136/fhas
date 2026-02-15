@extends('layouts.vendor')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-6 flex items-center gap-4">
            <a href="{{ route('vendor.equipment.index') }}"
                class="inline-flex h-9 w-9 items-center justify-center rounded-md border border-input bg-background hover:bg-accent transition-colors">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
            </a>
            <h1 class="text-2xl font-bold text-foreground">Add New Equipment</h1>
        </div>

        <div class="rounded-xl border border-border bg-card p-6">
            <form action="{{ route('vendor.equipment.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="space-y-2">
                    <label class="text-sm font-medium leading-none" for="name">Equipment Name</label>
                    <input type="text" id="name" name="name" required
                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                        placeholder="e.g. Industrial Mixer">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-sm font-medium leading-none" for="type">Type</label>
                        <select id="type" name="type" required
                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                            <option value="">Select Type</option>
                            <option value="Mixer">Mixer</option>
                            <option value="Oven">Oven</option>
                            <option value="Freezer">Freezer</option>
                            <option value="Packaging">Packaging</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium leading-none" for="facility_id">Located In Facility
                            (Optional)</label>
                        <select id="facility_id" name="facility_id"
                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                            <option value="">None (Independent)</option>
                            @foreach ($facilities as $facility)
                                <option value="{{ $facility->id }}">{{ $facility->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-sm font-medium leading-none" for="capacity">Capacity (Optional)</label>
                        <input type="text" id="capacity" name="capacity"
                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                            placeholder="e.g. 50L">
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium leading-none" for="condition">Condition (Optional)</label>
                        <input type="text" id="condition" name="condition"
                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                            placeholder="e.g. New, Used - Good">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-sm font-medium leading-none" for="price">Price</label>
                        <input type="number" id="price" name="price" required min="0" step="0.01"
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
                    <label class="text-sm font-medium leading-none" for="photos">Photos</label>
                    <input type="file" id="photos" name="photos[]" multiple accept="image/*"
                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm file:border-0 file:bg-transparent file:text-sm file:font-medium">
                    <p class="text-[10px] text-muted-foreground">Upload up to 5 images.</p>
                </div>

                <div class="flex items-center space-x-2">
                    <input type="checkbox" id="is_featured" name="is_featured" value="1"
                        class="h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary">
                    <label for="is_featured" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
                        Feature this listing (Appear on Home Page)
                    </label>
                </div>

                <div class="pt-4 flex justify-end">
                    <button type="submit"
                        class="inline-flex h-10 items-center justify-center rounded-md bg-primary px-8 text-sm font-medium text-primary-foreground hover:bg-primary/90 transition-colors">
                        Add Equipment
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
