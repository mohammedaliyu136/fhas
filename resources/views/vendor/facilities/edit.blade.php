@extends('layouts.vendor')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-6 flex items-center gap-4">
            <a href="{{ route('vendor.facilities.index') }}"
                class="inline-flex h-9 w-9 items-center justify-center rounded-md border border-input bg-background hover:bg-accent transition-colors">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
            </a>
            <h1 class="text-2xl font-bold text-foreground">Edit Facility</h1>
        </div>

        <div class="rounded-xl border border-border bg-card p-6">
            <form action="{{ route('vendor.facilities.update', $facility) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="space-y-2">
                    <label class="text-sm font-medium leading-none" for="name">Facility Name</label>
                    <input type="text" id="name" name="name" required value="{{ $facility->name }}"
                        class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-sm font-medium leading-none" for="type">Type</label>
                        <select id="type" name="type" required
                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                            <option value="Cold Storage" {{ $facility->type == 'Cold Storage' ? 'selected' : '' }}>Cold Storage
                            </option>
                            <option value="Dry Storage" {{ $facility->type == 'Dry Storage' ? 'selected' : '' }}>Dry Storage
                            </option>
                            <option value="Kitchen" {{ $facility->type == 'Kitchen' ? 'selected' : '' }}>Kitchen</option>
                            <option value="Processing" {{ $facility->type == 'Processing' ? 'selected' : '' }}>Processing
                            </option>
                            <option value="Warehouse" {{ $facility->type == 'Warehouse' ? 'selected' : '' }}>Warehouse
                            </option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium leading-none" for="location">Location</label>
                        <input type="text" id="location" name="location" required value="{{ $facility->location }}"
                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium leading-none" for="description">Description</label>
                    <textarea id="description" name="description" rows="4" required
                        class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm">{{ $facility->description }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-sm font-medium leading-none" for="base_price">Base Price</label>
                        <input type="number" id="base_price" name="base_price" required min="0" step="0.01"
                            value="{{ $facility->base_price }}"
                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium leading-none" for="pricing_model">Pricing Model</label>
                        <select id="pricing_model" name="pricing_model" required
                            class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm">
                            <option value="hour" {{ $facility->pricing_model == 'hour' ? 'selected' : '' }}>Per Hour
                            </option>
                            <option value="day" {{ $facility->pricing_model == 'day' ? 'selected' : '' }}>Per Day
                            </option>
                            <option value="session" {{ $facility->pricing_model == 'session' ? 'selected' : '' }}>Per
                                Session</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium leading-none" for="rules">Rules (Optional)</label>
                    <textarea id="rules" name="rules" rows="3"
                        class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm">{{ $facility->rules }}</textarea>
                </div>

                <div class="flex items-center space-x-2">
                    <input type="checkbox" id="is_featured" name="is_featured" value="1"
                        class="h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary"
                        {{ $facility->is_featured ? 'checked' : '' }}>
                    <label for="is_featured" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
                        Feature this listing (Appear on Home Page)
                    </label>
                </div>

                <div class="pt-4 flex justify-end">
                    <button type="submit"
                        class="inline-flex h-10 items-center justify-center rounded-md bg-primary px-8 text-sm font-medium text-primary-foreground hover:bg-primary/90 transition-colors">
                        Update Facility
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
