<x-layouts.auth
    :title="__('Reset Password')"
    panelTitle="Reset Password"
    panelDesc="Choose a new password"
>
    <div class="space-y-4">
        <div class="text-center">
            <h2 class="text-xl font-bold text-foreground">{{ __('Reset Password') }}</h2>
            <p class="text-sm text-muted-foreground">{{ __('Enter your email and new password below.') }}</p>
        </div>

        <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ request()->route('token') }}">

            <div class="space-y-1.5">
                <label class="text-sm font-semibold">Email Address</label>
                <input type="email" name="email" required
                    value="{{ old('email', request('email')) }}"
                    placeholder="your@email.com"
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

            <div class="space-y-1.5">
                <label class="text-sm font-semibold">Confirm Password</label>
                <input type="password" name="password_confirmation" required
                    placeholder="••••••••"
                    class="flex h-10 w-full rounded-md border border-input bg-muted/50 px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2" />
            </div>

            <button type="submit"
                class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-md bg-primary px-8 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90">
                {{ __('Reset Password') }}
            </button>
        </form>

        <div class="text-center">
            <a href="{{ route('login') }}" class="text-sm text-primary hover:underline font-medium">
                {{ __('Back to login') }}
            </a>
        </div>
    </div>
</x-layouts.auth>
