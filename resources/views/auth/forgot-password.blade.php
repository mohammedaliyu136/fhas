<x-layouts.auth
    :title="__('Forgot Password')"
    panelTitle="Forgot Password"
    panelDesc="We’ll email you a reset link"
>
    <div class="space-y-4">
        <div class="text-center">
            <h2 class="text-xl font-bold text-foreground">{{ __('Forgot Password') }}</h2>
            <p class="text-sm text-muted-foreground">{{ __('Enter your email to receive a password reset link') }}</p>
        </div>

        @if (session('status'))
            <div class="rounded-md border border-border bg-muted p-3 text-sm text-foreground">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <div class="space-y-1.5">
                <label class="text-sm font-semibold">Email Address</label>
                <input type="email" name="email" required
                    placeholder="your@email.com"
                    class="flex h-10 w-full rounded-md border border-input bg-muted/50 px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2" />
                @error('email')
                    <span class="text-xs text-destructive">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit"
                class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-md bg-primary px-8 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90">
                {{ __('Send Password Reset Link') }}
            </button>
        </form>

        <div class="text-center">
            <a href="{{ route('login') }}" class="text-sm text-primary hover:underline font-medium">
                {{ __('Back to login') }}
            </a>
        </div>
    </div>
</x-layouts.auth>
