@extends('layouts.vendor')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-foreground">My Equipment</h1>
        <a href="{{ route('vendor.equipment.create') }}"
            class="inline-flex h-9 items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90 transition-colors">
            <i data-lucide="plus" class="mr-2 h-4 w-4"></i> Add Equipment
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="rounded-xl border border-border bg-card">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-muted/50 border-b border-border">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Name</th>
                        <th class="px-6 py-4 font-semibold">Type</th>
                        <th class="px-6 py-4 font-semibold">Facility</th>
                        <th class="px-6 py-4 font-semibold">Price</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse($equipment as $item)
                        <tr class="hover:bg-muted/50 transition-colors">
                            <td class="px-6 py-4 font-medium">{{ $item->name }}</td>
                            <td class="px-6 py-4">{{ $item->type }}</td>
                            <td class="px-6 py-4 text-muted-foreground">
                                {{ $item->facility ? $item->facility->name : '-' }}
                            </td>
                            <td class="px-6 py-4">₦{{ number_format($item->price) }} / {{ $item->pricing_model }}</td>
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $item->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $item->is_active ? 'Active' : 'Inactive' }}
                                </span>
                                @if($item->is_featured)
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold bg-purple-100 text-purple-700 ml-1">
                                        Featured
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('vendor.equipment.edit', $item) }}"
                                        class="p-2 text-muted-foreground hover:text-primary transition-colors">
                                        <i data-lucide="edit-2" class="h-4 w-4"></i>
                                    </a>
                                    <form action="{{ route('vendor.equipment.destroy', $item) }}" method="POST"
                                        onsubmit="return confirm('Are you sure? This cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="p-2 text-muted-foreground hover:text-destructive transition-colors">
                                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-muted-foreground">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <i data-lucide="wrench" class="h-8 w-8 text-muted-foreground/50"></i>
                                    <p>No equipment found.</p>
                                    <a href="{{ route('vendor.equipment.create') }}" class="text-primary hover:underline">Add your
                                        first equipment</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
