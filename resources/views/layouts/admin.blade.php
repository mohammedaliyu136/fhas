<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Food Advisory</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: ["class"],
            theme: {
                container: {
                    center: true,
                    padding: "2rem",
                    screens: {
                        "2xl": "1400px",
                    },
                },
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
                        sidebar: {
                            DEFAULT: "hsl(var(--sidebar-background))",
                            foreground: "hsl(var(--sidebar-foreground))",
                            primary: "hsl(var(--sidebar-primary))",
                            "primary-foreground": "hsl(var(--sidebar-primary-foreground))",
                            accent: "hsl(var(--sidebar-accent))",
                            "accent-foreground": "hsl(var(--sidebar-accent-foreground))",
                            border: "hsl(var(--sidebar-border))",
                            ring: "hsl(var(--sidebar-ring))",
                        },
                    },
                    borderRadius: {
                        lg: "var(--radius)",
                        md: "calc(var(--radius) - 2px)",
                        sm: "calc(var(--radius) - 4px)",
                    },
                },
            },
        }
    </script>
    <style>
        :root {
            --background: 0 0% 100%;
            --foreground: 222.2 84% 4.9%;

            --card: 0 0% 100%;
            --card-foreground: 222.2 84% 4.9%;

            --popover: 0 0% 100%;
            --popover-foreground: 222.2 84% 4.9%;

            --primary: 348 59% 28%; /* Brand Color: rgb(114, 29, 46) */
            --primary-foreground: 210 40% 98%;

            --secondary: 0 0% 96.1%;
            --secondary-foreground: 348 59% 28%;

            --muted: 0 0% 96.1%;
            --muted-foreground: 348 10% 46.9%;

            --accent: 348 59% 96.1%;
            --accent-foreground: 348 59% 28%;

            --destructive: 0 84.2% 60.2%;
            --destructive-foreground: 210 40% 98%;

            --border: 348 10% 91.4%;
            --input: 348 10% 91.4%;
            --ring: 348 59% 28%;

            --radius: 0.75rem;

            --sidebar-background: 348 59% 28%;
            --sidebar-foreground: 348 20% 95%;
            --sidebar-primary: 348 59% 20%;
            --sidebar-primary-foreground: 0 0% 100%;
            --sidebar-accent: 348 59% 22%;
            --sidebar-accent-foreground: 0 0% 100%;
            --sidebar-border: 348 59% 24%;
            --sidebar-ring: 348 59% 100%;
        }

        .dark {
            --background: 222.2 84% 4.9%;
            --foreground: 210 40% 98%;

            --card: 222.2 84% 4.9%;
            --card-foreground: 210 40% 98%;

            --popover: 222.2 84% 4.9%;
            --popover-foreground: 210 40% 98%;

            --primary: 210 40% 98%;
            --primary-foreground: 222.2 47.4% 11.2%;

            --secondary: 217.2 32.6% 17.5%;
            --secondary-foreground: 210 40% 98%;

            --muted: 217.2 32.6% 17.5%;
            --muted-foreground: 215 20.2% 65.1%;

            --accent: 217.2 32.6% 17.5%;
            --accent-foreground: 210 40% 98%;

            --destructive: 0 62.8% 30.6%;
            --destructive-foreground: 210 40% 98%;

            --border: 217.2 32.6% 17.5%;
            --input: 217.2 32.6% 17.5%;
            --ring: 212.7 26.8% 83.9%;
            --sidebar-background: 240 5.9% 10%;
            --sidebar-foreground: 240 4.8% 95.9%;
            --sidebar-primary: 224.3 76.3% 48%;
            --sidebar-primary-foreground: 0 0% 100%;
            --sidebar-accent: 240 3.7% 15.9%;
            --sidebar-accent-foreground: 240 4.8% 95.9%;
            --sidebar-border: 240 3.7% 15.9%;
            --sidebar-ring: 217.2 91.2% 59.8%;
        }

        * {
            border-color: hsl(var(--border));
        }

        body {
            background-color: hsl(var(--background));
            color: hsl(var(--foreground));
        }
    </style>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-background text-foreground antialiased">
    <div class="flex min-h-screen w-full">
        <!-- Sidebar -->
        <aside class="w-64 border-r bg-sidebar text-sidebar-foreground hidden md:block border-primary/20">
            <div class="flex h-14 items-center border-b px-4 py-3 border-primary/20">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                    <img src="{{ asset('images/logo.png') }}" alt="Foodcapx" class="h-10 w-auto brightness-0 invert">
                </a>
            </div>
            <div class="px-2 py-2">
                <nav class="space-y-1">
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-2 rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-sidebar-accent text-sidebar-accent-foreground' : 'hover:bg-sidebar-accent/50 hover:text-sidebar-accent-foreground' }}">
                        <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.vendors.index') }}"
                        class="flex items-center gap-2 rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('admin.vendors.*') ? 'bg-sidebar-accent text-sidebar-accent-foreground' : 'hover:bg-sidebar-accent/50 hover:text-sidebar-accent-foreground' }}">
                        <i data-lucide="building-2" class="h-4 w-4"></i>
                        <span>Vendors</span>
                    </a>
                    <a href="{{ route('admin.facilities.index') }}"
                        class="flex items-center gap-2 rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('admin.facilities.*') ? 'bg-sidebar-accent text-sidebar-accent-foreground' : 'hover:bg-sidebar-accent/50 hover:text-sidebar-accent-foreground' }}">
                        <i data-lucide="warehouse" class="h-4 w-4"></i>
                        <span>Facilities</span>
                    </a>
                    <a href="{{ route('admin.equipment.index') }}"
                        class="flex items-center gap-2 rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('admin.equipment.*') ? 'bg-sidebar-accent text-sidebar-accent-foreground' : 'hover:bg-sidebar-accent/50 hover:text-sidebar-accent-foreground' }}">
                        <i data-lucide="wrench" class="h-4 w-4"></i>
                        <span>Equipment</span>
                    </a>
                    <a href="{{ route('admin.bookings.index') }}"
                        class="flex items-center gap-2 rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('admin.bookings.*') ? 'bg-sidebar-accent text-sidebar-accent-foreground' : 'hover:bg-sidebar-accent/50 hover:text-sidebar-accent-foreground' }}">
                        <i data-lucide="calendar-days" class="h-4 w-4"></i>
                        <span>Bookings</span>
                    </a>
                    <a href="{{ route('admin.customers.index') }}"
                        class="flex items-center gap-2 rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('admin.customers.*') ? 'bg-sidebar-accent text-sidebar-accent-foreground' : 'hover:bg-sidebar-accent/50 hover:text-sidebar-accent-foreground' }}">
                        <i data-lucide="users" class="h-4 w-4"></i>
                        <span>Customers</span>
                    </a>
                    <a href="{{ route('admin.settings.payments') }}"
                        class="flex items-center gap-2 rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('admin.settings.payments') ? 'bg-sidebar-accent text-sidebar-accent-foreground' : 'hover:bg-sidebar-accent/50 hover:text-sidebar-accent-foreground' }}">
                        <i data-lucide="credit-card" class="h-4 w-4"></i>
                        <span>Payments</span>
                    </a>
                </nav>
            </div>
        </aside>

        <div class="flex flex-1 flex-col">
            <header class="sticky top-0 z-10 flex h-14 items-center bg-primary text-primary-foreground px-4 justify-between shadow-sm">
                <button class="md:hidden p-2 rounded-md hover:bg-white/10 text-primary-foreground">
                    <i data-lucide="menu" class="h-5 w-5"></i>
                </button>
                <div class="flex items-center gap-4 ml-auto">
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button class="flex items-center gap-2 outline-none focus:outline-none">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white/20 text-white text-xs font-bold border border-white/30 transition-transform duration-200" :class="{ 'scale-110 border-white/60': open }">
                                {{ Auth::guard('admin')->user() ? substr(Auth::guard('admin')->user()->name, 0, 1) : 'A' }}
                            </span>
                        </button>
                        
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                             x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                             class="absolute right-0 mt-0 w-48 origin-top-right rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none z-50 pt-2"
                             style="display: none;">
                            
                            <div class="px-4 py-2 border-b mb-1">
                                <p class="text-xs text-muted-foreground">Signed in as</p>
                                <p class="text-sm font-medium text-slate-900 truncate">{{ Auth::guard('admin')->user()->name ?? 'Admin' }}</p>
                            </div>

                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 transition-colors">
                                <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
                                <span>Dashboard</span>
                            </a>

                            <div class="border-t my-1"></div>

                            <form method="POST" action="{{ route('admin.logout') }}">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-2 px-4 py-2 text-sm text-destructive hover:bg-destructive/5 transition-colors">
                                    <i data-lucide="log-out" class="h-4 w-4"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>
            <main class="flex-1 overflow-auto p-4 md:p-6" id="main-content">
                @yield('content')
            </main>
        </div>
    </div>
    <script>
        lucide.createIcons();
    </script>
</body>

</html>
