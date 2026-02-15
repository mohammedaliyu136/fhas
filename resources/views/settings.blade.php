@extends('layouts.customer')

@section('content')
    <h1 class="text-xl font-bold text-foreground">Settings</h1>
    <p class="text-sm text-muted-foreground">Manage your account preferences</p>

    <!-- Profile -->
    <section class="mt-6 rounded-xl border border-border bg-card p-6">
        <h2 class="text-lg font-semibold text-foreground">Profile Information</h2>
        <hr class="my-4 border-border" />
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="space-y-1.5">
                <label class="text-sm font-medium">First Name</label>
                <input type="text" value="{{ Auth::user()->name }}"
                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" />
            </div>
            <div class="space-y-1.5">
                <label class="text-sm font-medium">Last Name</label>
                <input type="text" value=""
                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" />
            </div>
            <div class="space-y-1.5">
                <label class="text-sm font-medium">Email</label>
                <input type="email" value="{{ Auth::user()->email }}"
                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" />
            </div>
            <div class="space-y-1.5">
                <label class="text-sm font-medium">Phone Number</label>
                <input type="text" value=""
                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" />
            </div>
        </div>
        <div class="mt-4 flex justify-end">
            <button
                class="inline-flex h-9 items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90 transition-colors">Save
                Changes</button>
        </div>
    </section>

    <!-- Notifications -->
    <section class="mt-6 rounded-xl border border-border bg-card p-6">
        <h2 class="text-lg font-semibold text-foreground">Notifications</h2>
        <hr class="my-4 border-border" />
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-foreground">Email notifications</p>
                    <p class="text-xs text-muted-foreground">Receive booking confirmations and updates via email</p>
                </div>
                <input type="checkbox" checked class="h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary" />
            </div>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-foreground">SMS notifications</p>
                    <p class="text-xs text-muted-foreground">Get text alerts for upcoming bookings</p>
                </div>
                <input type="checkbox" checked class="h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary" />
            </div>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-foreground">Promotional emails</p>
                    <p class="text-xs text-muted-foreground">Receive offers and facility recommendations</p>
                </div>
                <input type="checkbox" checked class="h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary" />
            </div>
        </div>
    </section>

    <!-- Security -->
    <section class="mt-6 rounded-xl border border-border bg-card p-6">
        <h2 class="text-lg font-semibold text-foreground">Security</h2>
        <hr class="my-4 border-border" />
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="space-y-1.5">
                <label class="text-sm font-medium">Current Password</label>
                <input type="password" placeholder="••••••••"
                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" />
            </div>
            <div class="space-y-1.5">
                <label class="text-sm font-medium">New Password</label>
                <input type="password" placeholder="••••••••"
                    class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm" />
            </div>
        </div>
        <div class="mt-4 flex justify-end">
            <button
                class="inline-flex h-9 items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90 transition-colors">Update
                Password</button>
        </div>
    </section>

    <!-- Danger Zone -->
    <section class="mt-6 rounded-xl border border-red-200 bg-red-50 p-6">
        <h2 class="text-lg font-semibold text-red-700">Danger Zone</h2>
        <hr class="my-4 border-red-200" />
        <p class="text-sm text-red-600">
            Once you delete your account, there is no going back. Please be certain.
        </p>
        <div class="mt-4">
            <button
                class="inline-flex h-9 items-center justify-center rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 transition-colors">Delete
                Account</button>
        </div>
    </section>
@endsection
