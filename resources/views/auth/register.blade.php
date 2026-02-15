<x-layouts.auth
    :title="__('Register')"
    panelTitle="Create Your Account"
    panelDesc="Start booking kitchen spaces and equipment"
    :showTabs="true"
>
    <div class="space-y-4">
        <div class="text-center">
            <h2 class="text-xl font-bold text-foreground">Create Account</h2>
            <p class="text-sm text-muted-foreground">Welcome, get started with your account</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div class="space-y-1.5">
                <label class="text-sm font-semibold">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus
                    placeholder="Enter your full name"
                    class="flex h-10 w-full rounded-md border border-input bg-muted/50 px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2" />
                @error('name')
                    <span class="text-xs text-destructive">{{ $message }}</span>
                @enderror
            </div>

            <div class="space-y-1.5">
                <label class="text-sm font-semibold">Phone Number</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                    placeholder="+234 8000 0000"
                    class="flex h-10 w-full rounded-md border border-input bg-muted/50 px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2" />
                @error('phone')
                    <span class="text-xs text-destructive">{{ $message }}</span>
                @enderror
            </div>

            <div class="space-y-1.5">
                <label class="text-sm font-semibold">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    placeholder="Enter your email address"
                    class="flex h-10 w-full rounded-md border border-input bg-muted/50 px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2" />
                @error('email')
                    <span class="text-xs text-destructive">{{ $message }}</span>
                @enderror
            </div>

            <div class="space-y-1.5">
                <label class="text-sm font-semibold">Password</label>

                {{-- If you want the show/hide toggle, easiest is Alpine; otherwise keep it simple --}}
                <input type="password" name="password" required
                    placeholder="Enter password"
                    class="flex h-10 w-full rounded-md border border-input bg-muted/50 px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2" />

                @error('password')
                    <span class="text-xs text-destructive">{{ $message }}</span>
                @enderror
            </div>

            {{-- IMPORTANT: Use a real password_confirmation input (hidden hacks can break validation) --}}
            <div class="space-y-1.5">
                <label class="text-sm font-semibold">Confirm Password</label>
                <input type="password" name="password_confirmation" required
                    placeholder="Confirm password"
                    class="flex h-10 w-full rounded-md border border-input bg-muted/50 px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2" />
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="terms" id="terms" required
                    class="h-4 w-4 rounded border-gray-300 text-primary focus:ring-primary" />
                <label for="terms" class="text-sm text-muted-foreground">
                    I agree to foodcap <a href="#" class="text-primary hover:underline">Terms</a> and
                    <a href="#" class="text-primary hover:underline">Privacy</a>
                </label>
            </div>

            <button type="submit"
                class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-md bg-primary px-8 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90">
                Continue <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </button>

            <div class="text-center mt-4">
                <a href="{{ route('register.account-type') }}" class="text-sm font-medium text-foreground hover:underline">Change Account Type</a>
            </div>
        </form>
    </div>
</x-layouts.auth>
