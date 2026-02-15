<x-layouts.auth
    :title="__('Vendor Login')"
    panelTitle="Vendor Portal"
    panelDesc="Manage your kitchen listings and bookings"
    role="vendor"
    :showTabs="true"
    loginRoute="vendor.login"
    registerRoute="vendor.register"
>
    <div class="space-y-4">
        <div class="text-center">
            <p class="text-sm text-muted-foreground">Sign in to your vendor account</p>
        </div>

        <form method="POST" action="{{ route('vendor.login') }}" class="space-y-4">
            @csrf

            <div class="space-y-1.5">
                <label class="text-sm font-semibold">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    placeholder="vendor@foodcap.com"
                    class="flex h-10 w-full rounded-md border border-input bg-muted/50 px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2" />
                @error('email')
                    <span class="text-xs text-destructive">{{ $message }}</span>
                @enderror
            </div>

            <div class="space-y-1.5">
                <label class="text-sm font-semibold">Password</label>
                <input type="password" name="password" required
                    placeholder="••••••••"
                    class="flex h-10 w-full rounded-md border border-input bg-muted/50 px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2" />
                @error('password')
                    <span class="text-xs text-destructive">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex items-center justify-between">
                <label class="inline-flex items-center gap-2 text-sm text-muted-foreground">
                    <input type="checkbox" name="remember"
                        class="h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary" />
                    Remember me
                </label>
            </div>

            <button type="submit"
                class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-md bg-primary px-8 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90">
                Sign In <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </button>

            <div class="space-y-2 text-center text-sm">
                <p class="text-muted-foreground">
                    Want to list your kitchen? 
                    <a href="#" class="font-medium text-primary hover:underline">Contact Support</a>
                </p>
            </div>
        </form>
    </div>
</x-layouts.auth>
