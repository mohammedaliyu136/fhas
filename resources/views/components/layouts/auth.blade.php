@props([
    'title' => 'Authentication',
    'panelTitle' => 'Welcome',
    'panelDesc' => 'Sign in or create an account',
    'showTabs' => false,
    'role' => 'customer', // 'customer', 'vendor', 'admin'
    'loginRoute' => 'login',
    'registerRoute' => 'register',
])

@php
    // ... features array logic remains same ...
    $features = [
        'customer' => [
            [
                'icon' => 'search',
                'title' => 'Find Perfect Spaces',
                'desc' => 'Browse hundreds of verified kitchen and equipment across Nigeria',
            ],
            [
                'icon' => 'calendar-check',
                'title' => 'Instant Booking',
                'desc' => 'Book by the hour, day, or month with flexible scheduling',
            ],
            [
                'icon' => 'shield-check',
                'title' => 'Safe Payments',
                'desc' => 'Secure payment processing with multiple payment options.',
            ],
        ],
        'vendor' => [
            [
                'icon' => 'store',
                'title' => 'List Your Space',
                'desc' => 'Monetize your unused kitchen usage and reach new customers.',
            ],
            [
                'icon' => 'bar-chart-3',
                'title' => 'Track Earnings',
                'desc' => 'Real-time analytics and reporting on your bookings and revenue.',
            ],
            [
                'icon' => 'users',
                'title' => 'Reach Customers',
                'desc' => 'Connect with thousands of food businesses looking for space.',
            ],
        ],
        'admin' => [
            [
                'icon' => 'layout-dashboard',
                'title' => 'Platform Overview',
                'desc' => 'Monitor all activity, bookings, and revenue in one place.',
            ],
            [
                'icon' => 'shield-alert',
                'title' => 'Security & Safety',
                'desc' => 'Monitor compliance and verification for all users.',
            ],
            [
                'icon' => 'settings',
                'title' => 'System Configuration',
                'desc' => 'Manage global settings, payments, and platform configurations.',
            ],
        ],
    ];

    $currentFeatures = $features[$role] ?? $features['customer'];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Authentication' }} - foodcap</title>

    {{-- If you're using Vite/Tailwind already, REMOVE the CDN script below and use @vite --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        border: "hsl(var(--border))",
                        input: "hsl(var(--input))",
                        ring: "hsl(var(--ring))",
                        background: "hsl(var(--background))",
                        foreground: "hsl(var(--foreground))",
                        primary: {
                            DEFAULT: "hsl(var(--primary))",
                            foreground: "hsl(var(--primary-foreground))",
                        },
                        secondary: {
                            DEFAULT: "hsl(var(--secondary))",
                            foreground: "hsl(var(--secondary-foreground))",
                        },
                        destructive: {
                            DEFAULT: "hsl(var(--destructive))",
                            foreground: "hsl(var(--destructive-foreground))",
                        },
                        muted: {
                            DEFAULT: "hsl(var(--muted))",
                            foreground: "hsl(var(--muted-foreground))",
                        },
                        accent: {
                            DEFAULT: "hsl(var(--accent))",
                            foreground: "hsl(var(--accent-foreground))",
                        },
                        popover: {
                            DEFAULT: "hsl(var(--popover))",
                            foreground: "hsl(var(--popover-foreground))",
                        },
                        card: {
                            DEFAULT: "hsl(var(--card))",
                            foreground: "hsl(var(--card-foreground))",
                        },
                    },
                    borderRadius: {
                        lg: "var(--radius)",
                        md: "calc(var(--radius) - 2px)",
                        sm: "calc(var(--radius) - 4px)",
                    }
                }
            }
        }
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    {{-- Put your CSS where you want; if you use Vite, prefer @vite('resources/css/app.css') --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <script src="https://unpkg.com/lucide@latest"></script>

    @stack('head')
</head>

<body class="min-h-screen bg-background text-foreground font-sans">
    <div class="flex min-h-screen p-6 gap-3 justify-center">

        {{-- Left — Branding Panel --}}
        <div class="hidden w-1/3 lg:flex items-center justify-center">
            <div class="w-full h-full rounded-3xl bg-primary p-12 flex flex-col justify-center">
                <div class="mb-6 text-4xl">👨‍🍳</div>

                <h1 id="panel-title" class="text-3xl font-bold text-primary-foreground">
                    {{ $panelTitle ?? 'Welcome' }}
                </h1>
                <p id="panel-desc" class="mt-2 text-sm text-primary-foreground/70">
                    {{ $panelDesc ?? 'Sign in or create an account' }}
                </p>

                <div class="mt-10 space-y-6">
                    @foreach ($currentFeatures as $feature)
                        <div class="flex items-start gap-3">
                            <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl bg-primary-foreground/20">
                                <i data-lucide="{{ $feature['icon'] }}" class="h-5 w-5 text-primary-foreground"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-primary-foreground">{{ $feature['title'] }}</h3>
                                <p class="text-sm text-primary-foreground/60">{{ $feature['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>

        {{-- Right — Form --}}
        <div class="flex w-full items-center px-6 lg:w-1/3">
            <div class="w-full max-w-md space-y-6 rounded-2xl border border-border bg-card p-8 shadow-sm">

                {{-- Brand --}}                
                <div class="flex justify-center mb-6">
                    <a href="{{ route('home') }}" class="inline-block">
                        <img src="{{ asset('images/logo.png') }}" alt="Foodcap" class="h-36 w-auto">
                    </a>
                </div>

                {{-- Optional tabs --}}
                @if($showTabs)
                    <div class="flex rounded-lg border border-border overflow-hidden">
                        <a href="{{ route($registerRoute) }}"
                           class="flex-1 py-2.5 text-center text-sm font-medium transition-colors
                           {{ request()->routeIs($registerRoute) ? 'border-b-2 border-primary text-foreground' : 'text-muted-foreground hover:bg-muted' }}">
                            Sign Up
                        </a>
                        <a href="{{ route($loginRoute) }}"
                           class="flex-1 py-2.5 text-center text-sm font-medium transition-colors
                           {{ request()->routeIs($loginRoute) ? 'border-b-2 border-primary text-foreground' : 'text-muted-foreground hover:bg-muted' }}">
                            Sign In
                        </a>
                    </div>
                @endif

                {{-- Page content --}}
                {{ $slot }}

            </div>
        </div>

    </div>

    <script>
        lucide.createIcons();
    </script>

    @stack('scripts')
</body>
</html>
