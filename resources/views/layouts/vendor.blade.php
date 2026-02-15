<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Dashboard - foodcap</title>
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
    <link rel="stylesheet" href="{{ asset('dashboard-assets/css/style.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="min-h-screen bg-background text-foreground font-sans">

    <div class="flex min-h-screen w-full" x-data="{ sidebarOpen: false }">
        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 z-50 w-64 transform border-r bg-background transition-transform duration-300 ease-in-out md:relative md:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            <div class="flex h-14 items-center border-b px-4 py-3">
                <a href="{{ route('vendor.dashboard') }}" class="flex items-center gap-2">
                    <img src="{{ asset('images/logo.png') }}" alt="Foodcapx" class="h-10 w-auto">
                </a>
                <button class="ml-auto md:hidden" @click="sidebarOpen = false">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>
            <div class="px-2 py-2">
                <nav class="space-y-1">
                    <a href="{{ route('vendor.dashboard') }}"
                        class="flex items-center gap-2 rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('vendor.dashboard') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:bg-muted hover:text-foreground' }}">
                        <i data-lucide="layout-grid" class="h-4 w-4"></i>
                        <span>Overview</span>
                    </a>
                    <a href="{{ route('vendor.bookings') }}"
                        class="flex items-center gap-2 rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('vendor.bookings') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:bg-muted hover:text-foreground' }}">
                        <i data-lucide="calendar" class="h-4 w-4"></i>
                        <span>Bookings</span>
                    </a>
                    <a href="{{ route('vendor.facilities.index') }}"
                        class="flex items-center gap-2 rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('vendor.facilities.*') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:bg-muted hover:text-foreground' }}">
                        <i data-lucide="building-2" class="h-4 w-4"></i>
                        <span>Facilities</span>
                    </a>
                    <a href="{{ route('vendor.equipment.index') }}"
                        class="flex items-center gap-2 rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('vendor.equipment.*') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:bg-muted hover:text-foreground' }}">
                        <i data-lucide="wrench" class="h-4 w-4"></i>
                        <span>Equipment</span>
                    </a>
                    <a href="{{ route('vendor.history') }}"
                        class="flex items-center gap-2 rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('vendor.history') ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:bg-muted hover:text-foreground' }}">
                        <i data-lucide="history" class="h-4 w-4"></i>
                        <span>History</span>
                    </a>
                    <a href="#"
                        class="flex items-center gap-2 rounded-md px-3 py-2 text-sm font-medium text-muted-foreground hover:bg-muted hover:text-foreground">
                        <i data-lucide="settings" class="h-4 w-4"></i>
                        <span>Settings</span>
                    </a>
                </nav>
            </div>
        </aside>

        <div class="flex flex-1 flex-col">
            <header class="sticky top-0 z-10 flex h-14 items-center bg-primary text-primary-foreground px-4 justify-between shadow-sm">
                <button class="md:hidden p-2 rounded-md hover:bg-white/10 text-primary-foreground" @click="sidebarOpen = !sidebarOpen">
                    <i data-lucide="menu" class="h-5 w-5"></i>
                </button>
                <div class="flex items-center gap-4 ml-auto">
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button class="flex items-center gap-2 outline-none focus:outline-none">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white/20 text-white text-xs font-bold border border-white/30 transition-transform duration-200" :class="{ 'scale-110 border-white/60': open }">
                                {{ Auth::guard('vendor')->user() ? substr(Auth::guard('vendor')->user()->name, 0, 1) : 'V' }}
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
                                <p class="text-sm font-medium text-slate-900 truncate">{{ Auth::guard('vendor')->user()->name ?? 'Vendor' }}</p>
                            </div>

                            <a href="{{ route('vendor.dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-100 transition-colors">
                                <i data-lucide="layout-grid" class="h-4 w-4"></i>
                                <span>Dashboard</span>
                            </a>

                            <div class="border-t my-1"></div>

                            <form method="POST" action="{{ route('vendor.logout') }}">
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
