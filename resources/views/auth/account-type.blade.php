<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Account Type - foodcap</title>
    
    {{-- Tailwind CSS --}}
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
    
    {{-- Fonts & Icons --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="min-h-screen bg-background text-foreground font-sans">

    <!-- Top bar -->
    <div class="flex items-center justify-between border-b border-border px-6 py-4 bg-card">
        <a href="{{ route('home') }}" class="flex items-center gap-1 text-sm text-muted-foreground hover:text-foreground">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Back to home
        </a>
        <a href="{{ route('home') }}" class="text-xl font-bold text-primary">
            <img src="{{ asset('images/logo.png') }}" alt="foodcap" class="h-8 w-auto">
        </a>
        <div class="w-24"></div>
    </div>

    <!-- Content -->
    <div class="mx-auto max-w-4xl px-4 py-12 text-center">
        <h1 class="text-3xl font-bold text-primary">Access Your Workspace</h1>
        <p class="mt-2 text-foreground">
            Select how you'll be using foodcap to get the best experience
        </p>

        <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2">
            <!-- Renter Card -->
            <div id="card-renter" onclick="select('renter')"
                class="cursor-pointer rounded-2xl border-2 border-border bg-card p-8 text-left transition-all hover:border-primary/50 group">
                <div
                    class="mb-6 flex h-12 w-12 items-center justify-center rounded-xl bg-muted group-[.selected]:bg-primary-foreground/20">
                    <i data-lucide="user" class="h-6 w-6"></i>
                </div>
                <h2 class="text-xl font-bold">Facility & Equipment Renter</h2>
                <p class="mt-1 text-sm text-muted-foreground group-[.selected]:text-primary-foreground/70">
                    I need to rent kitchen space or equipment for my food business
                </p>
                <ul class="mt-6 space-y-3">
                    <li class="flex items-center gap-2 text-sm">
                        <i data-lucide="check-circle-2"
                            class="h-4 w-4 flex-shrink-0 text-primary group-[.selected]:text-primary-foreground"></i>
                        Browse available kitchen and equipment.
                    </li>
                    <li class="flex items-center gap-2 text-sm">
                        <i data-lucide="check-circle-2"
                            class="h-4 w-4 flex-shrink-0 text-primary group-[.selected]:text-primary-foreground"></i>
                        Book space by hour or day
                    </li>
                    <li class="flex items-center gap-2 text-sm">
                        <i data-lucide="check-circle-2"
                            class="h-4 w-4 flex-shrink-0 text-primary group-[.selected]:text-primary-foreground"></i>
                        Secure online payment
                    </li>
                </ul>
                <div class="mt-6 border-t border-border pt-4 text-sm group-[.selected]:border-primary-foreground/20">
                    300+ entrepreneurs finding spaces
                </div>
            </div>

            <!-- Owner Card -->
            <div id="card-owner" onclick="select('owner')"
                class="cursor-pointer rounded-2xl border-2 border-border bg-card p-8 text-left transition-all hover:border-primary/50 group">
                <div
                    class="mb-6 flex h-12 w-12 items-center justify-center rounded-xl bg-muted group-[.selected]:bg-primary-foreground/20">
                    <i data-lucide="building" class="h-6 w-6"></i>
                </div>
                <h2 class="text-xl font-bold">Facility & Equipment Owner</h2>
                <p class="mt-1 text-sm text-muted-foreground group-[.selected]:text-primary-foreground/70">
                    I need to list my kitchen space or equipment for rent
                </p>
                <ul class="mt-6 space-y-3">
                    <li class="flex items-center gap-2 text-sm">
                        <i data-lucide="check-circle-2"
                            class="h-4 w-4 flex-shrink-0 text-primary group-[.selected]:text-primary-foreground"></i>
                        List unlimited spaces and equipment.
                    </li>
                    <li class="flex items-center gap-2 text-sm">
                        <i data-lucide="check-circle-2"
                            class="h-4 w-4 flex-shrink-0 text-primary group-[.selected]:text-primary-foreground"></i>
                        Set your own pricing and availability.
                    </li>
                    <li class="flex items-center gap-2 text-sm">
                        <i data-lucide="check-circle-2"
                            class="h-4 w-4 flex-shrink-0 text-primary group-[.selected]:text-primary-foreground"></i>
                        Manage bookings and revenue
                    </li>
                </ul>
                <div class="mt-6 border-t border-border pt-4 text-sm group-[.selected]:border-primary-foreground/20">
                    200+ owners earning on foodcap
                </div>
            </div>
        </div>

        <div class="mt-8 flex justify-end">
            <button id="btn-continue" disabled
                class="inline-flex h-11 items-center justify-center gap-2 rounded-md bg-primary px-8 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90 disabled:opacity-50 disabled:cursor-not-allowed">
                Continue <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </button>
        </div>

        <p class="mt-4 text-sm text-muted-foreground">
            Don't worry! You can always change your account type later in settings
        </p>
    </div>

    <script>
        lucide.createIcons();

        let selected = null;
        const cardRenter = document.getElementById('card-renter');
        const cardOwner = document.getElementById('card-owner');
        const btnContinue = document.getElementById('btn-continue');

        function select(type) {
            selected = type;
            btnContinue.disabled = false;

            if (type === 'renter') {
                cardRenter.classList.add('selected', 'border-primary', 'bg-primary', 'text-primary-foreground');
                cardRenter.classList.remove('border-border', 'bg-card', 'text-foreground');

                cardOwner.classList.remove('selected', 'border-primary', 'bg-primary', 'text-primary-foreground');
                cardOwner.classList.add('border-border', 'bg-card', 'text-foreground');
            } else {
                cardOwner.classList.add('selected', 'border-primary', 'bg-primary', 'text-primary-foreground');
                cardOwner.classList.remove('border-border', 'bg-card', 'text-foreground');

                cardRenter.classList.remove('selected', 'border-primary', 'bg-primary', 'text-primary-foreground');
                cardRenter.classList.add('border-border', 'bg-card', 'text-foreground');
            }
        }

        btnContinue.addEventListener('click', () => {
            if (selected === 'renter') {
                window.location.href = "{{ route('register') }}";
            } else if (selected === 'owner') {
                window.location.href = "{{ route('vendor.register') }}";
            }
        });
    </script>
</body>
</html>
