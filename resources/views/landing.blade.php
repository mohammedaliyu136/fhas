<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>foodcap - Scale Your Business The Smarter Way</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Playfair+Display:wght@700;800;900&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        border: "hsl(30 15% 90%)",
                        input: "hsl(30 15% 85%)",
                        ring: "hsl(0 68% 32%)",
                        background: "hsl(0 0% 100%)",
                        foreground: "hsl(0 0% 12%)",
                        primary: {
                            DEFAULT: "hsl(0 68% 32%)",
                            foreground: "hsl(0 0% 100%)",
                        },
                        secondary: {
                            DEFAULT: "hsl(30 30% 96%)",
                            foreground: "hsl(0 0% 12%)",
                        },
                        muted: {
                            DEFAULT: "hsl(30 20% 95%)",
                            foreground: "hsl(0 0% 45%)",
                        },
                        accent: {
                            DEFAULT: "hsl(30 30% 96%)",
                            foreground: "hsl(0 0% 12%)",
                        },
                        popover: {
                            DEFAULT: "hsl(0 0% 100%)",
                            foreground: "hsl(0 0% 12%)",
                        },
                        card: {
                            DEFAULT: "hsl(0 0% 100%)",
                            foreground: "hsl(0 0% 12%)",
                        }
                    },
                    borderRadius: {
                        lg: "0.5rem",
                        md: "calc(0.5rem - 2px)",
                        sm: "calc(0.5rem - 4px)",
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-background text-foreground font-dm-sans overflow-x-hidden">

    <!-- Navbar -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-border">
        <div class="max-w-7xl mx-auto flex items-center justify-between px-4 md:px-8 h-16">
            <a href="#" class="flex items-center">
                <img src="{{ asset('images/logo.png') }}" alt="Foodcapx" class="h-48 w-auto">
            </a>

            <nav class="hidden md:flex items-center gap-8">
                <a href="#facilities" class="text-sm font-medium text-foreground/70 hover:text-primary transition-colors">Facilities</a>
                <a href="#equipment" class="text-sm font-medium text-foreground/70 hover:text-primary transition-colors">Equipment</a>
                <a href="#how-it-works" class="text-sm font-medium text-foreground/70 hover:text-primary transition-colors">How It Works</a>
                <a href="#contact" class="text-sm font-medium text-foreground/70 hover:text-primary transition-colors">Contact</a>
            </nav>

            <div class="hidden md:flex items-center gap-3">
                <div class="relative group">
                    <button class="text-sm font-medium px-4 py-2 hover:bg-muted rounded-md transition-colors flex items-center gap-1">
                        Log In <i data-lucide="chevron-down" class="h-4 w-4"></i>
                    </button>
                    <div class="absolute right-0 top-full mt-1 w-48 bg-white border border-border rounded-md shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50 p-1">
                        <a href="{{ route('login') }}" class="block px-4 py-2 text-sm text-foreground hover:bg-muted rounded-sm">Customer Login</a>
                        <a href="{{ route('vendor.login') }}" class="block px-4 py-2 text-sm text-foreground hover:bg-muted rounded-sm">Vendor Login</a>
                        <a href="{{ route('admin.login') }}" class="block px-4 py-2 text-sm text-foreground hover:bg-muted rounded-sm">Admin Login</a>
                    </div>
                </div>
                <a href="{{ route('register.account-type') }}" class="bg-primary text-white text-sm font-medium px-6 py-2 rounded-full hover:opacity-90 transition-opacity">Sign Up</a>
            </div>

            <button id="menu-button" class="md:hidden p-2" aria-label="Toggle menu" aria-expanded="false">
                <i data-lucide="menu" id="menu-icon" class="h-5 w-5"></i>
                <i data-lucide="x" id="close-icon" class="h-5 w-5 hidden"></i>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-border bg-white px-4 pb-4">
            <nav class="flex flex-col gap-3 pt-3">
                <a href="#facilities" class="text-sm font-medium text-foreground/70 hover:text-primary py-1">Facilities</a>
                <a href="#equipment" class="text-sm font-medium text-foreground/70 hover:text-primary py-1">Equipment</a>
                <a href="#how-it-works" class="text-sm font-medium text-foreground/70 hover:text-primary py-1">How It Works</a>
                <a href="#contact" class="text-sm font-medium text-foreground/70 hover:text-primary py-1">Contact</a>
            </nav>
            <div class="flex flex-col gap-2 mt-4 border-t border-border pt-4">
                <span class="text-xs font-semibold text-muted-foreground px-1">Log In</span>
                <div class="grid grid-cols-1 gap-2">
                    <a href="{{ route('login') }}" class="text-center text-sm font-medium px-4 py-2 bg-muted/50 hover:bg-muted rounded-md transition-colors">Customer Login</a>
                    <a href="{{ route('vendor.login') }}" class="text-center text-sm font-medium px-4 py-2 bg-muted/50 hover:bg-muted rounded-md transition-colors">Vendor Login</a>
                    <a href="{{ route('admin.login') }}" class="text-center text-sm font-medium px-4 py-2 bg-muted/50 hover:bg-muted rounded-md transition-colors">Admin Login</a>
                </div>
                <a href="{{ route('register.account-type') }}" class="text-center bg-primary text-white text-sm font-medium px-6 py-2.5 rounded-full hover:opacity-90 transition-opacity mt-2">Sign Up</a>
            </div>
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section class="relative overflow-hidden bg-[hsl(30,25%,97%)]">
            <div class="absolute inset-0 opacity-[0.06]" style="background-image: url(&quot;data:image/svg+xml,%3Csvg width='200' height='200' viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M30 40c5-10 15-15 25-10s10 20 0 25-20 5-25-5z' fill='none' stroke='%238B2020' stroke-width='1.5'/%3E%3Ccircle cx='80' cy='30' r='12' fill='none' stroke='%238B2020' stroke-width='1.5'/%3E%3Cpath d='M120 50c0-15 20-15 20 0s-20 15-20 0z' fill='none' stroke='%238B2020' stroke-width='1.5'/%3E%3Cpath d='M160 30l10 20h-20z' fill='none' stroke='%238B2020' stroke-width='1.5'/%3E%3Crect x='20' y='100' width='15' height='20' rx='3' fill='none' stroke='%238B2020' stroke-width='1.5'/%3E%3Ccircle cx='70' cy='110' r='8' fill='none' stroke='%238B2020' stroke-width='1.5'/%3E%3Cpath d='M110 90c10 0 15 10 10 18s-15 8-18 0 0-18 8-18z' fill='none' stroke='%238B2020' stroke-width='1.5'/%3E%3Cpath d='M160 100c5 0 10 5 10 12s-5 10-10 10-10-5-10-12 5-10 10-10z' fill='none' stroke='%238B2020' stroke-width='1.5'/%3E%3Cpath d='M40 160c8-5 18 0 18 10s-10 15-18 10-8-15 0-20z' fill='none' stroke='%238B2020' stroke-width='1.5'/%3E%3Ccircle cx='100' cy='170' r='10' fill='none' stroke='%238B2020' stroke-width='1.5'/%3E%3Cpath d='M150 155l15 5-10 15z' fill='none' stroke='%238B2020' stroke-width='1.5'/%3E%3C/svg%3E&quot;); background-size: 200px 200px;"></div>
            
            <div class="relative max-w-7xl mx-auto px-4 md:px-8 py-14 md:py-20">
                <div class="grid md:grid-cols-2 gap-8 items-center">
                    <div class="space-y-5">
                        <span class="inline-block text-xs font-semibold tracking-wider text-primary uppercase bg-primary/10 px-3 py-1.5 rounded-full">
                            Plan, Process, Grow, Progress
                        </span>
                        <h1 class="text-4xl md:text-5xl lg:text-[3.5rem] font-bold text-foreground leading-[1.15]">
                            Scale Your Business The Smarter Way
                        </h1>
                        <p class="text-base text-muted-foreground max-w-md leading-relaxed">
                            Access certified food processing facilities and grow without heavy capital and scale. Whether a small business/person trying to building a catering business.
                        </p>
                        <div class="flex flex-wrap gap-3 pt-1">
                            <button class="bg-primary text-white text-sm font-medium px-7 h-11 rounded-full hover:opacity-90 transition-opacity">Book Equipment</button>
                            <button class="border border-primary text-primary text-sm font-medium px-7 h-11 rounded-full hover:bg-primary hover:text-white transition-all">List Facilities</button>
                        </div>
                    </div>

                    <div class="relative flex justify-center md:justify-end">
                        <div class="absolute top-2 right-0 md:right-2 z-10 bg-white rounded-full px-4 py-2 shadow-md text-xs font-medium text-foreground flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-primary"></span>
                            Certified Facilities
                        </div>
                        <div class="absolute top-14 right-0 md:right-2 z-10 bg-white rounded-full px-4 py-2 shadow-md text-xs font-medium text-foreground">
                            Pay as you use
                        </div>
                        <img src="{{ asset('assets/hero-collage.png') }}" alt="Food processing facility collage" class="w-full max-w-md md:max-w-lg object-contain">
                    </div>
                </div>
            </div>
        </section>

        <!-- Facilities Section -->
        <section id="facilities" class="py-16 md:py-20 bg-background">
            <div class="max-w-7xl mx-auto px-4 md:px-8">
                <div class="text-center mb-10">
                    <span class="text-xs font-semibold tracking-wider text-primary uppercase mb-2 inline-block">Our Facilities</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-foreground mb-2">Featured Facilities</h2>
                    <p class="text-sm text-muted-foreground max-w-lg mx-auto">Browse Certified commercial kitchens and processing facilities near you</p>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @forelse($facilities as $facility)
                        <div class="rounded-xl border border-border bg-card overflow-hidden hover:shadow-lg transition-shadow group">
                            <div class="relative overflow-hidden">
                                @if(isset($facility->photos) && count($facility->photos) > 0)
                                    <img src="{{ Storage::url($facility->photos[0]) }}" alt="{{ $facility->name }}" class="w-full h-44 object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-44 bg-gray-200 flex items-center justify-center">
                                        <i data-lucide="image" class="h-8 w-8 text-gray-400"></i>
                                    </div>
                                @endif
                                <span class="absolute top-3 left-3 bg-primary/90 text-white text-[10px] px-3 py-1 font-bold rounded-full">Safe & Pay</span>
                            </div>
                            <div class="p-4 space-y-2.5">
                                <div class="flex items-center justify-between">
                                    <h3 class="font-semibold text-base text-foreground">{{ $facility->name }}</h3>
                                    <span class="flex items-center gap-1 text-xs text-muted-foreground">
                                        <i data-lucide="star" class="h-3.5 w-3.5 fill-yellow-400 text-yellow-400"></i>
                                        4.8 <span class="text-muted-foreground/60">★★★★</span>
                                    </span>
                                </div>
                                <div class="flex items-center gap-1 text-xs text-muted-foreground">
                                    <i data-lucide="map-pin" class="h-3 w-3"></i>
                                    {{ $facility->location }}
                                </div>
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="text-[10px] px-2.5 py-0.5 rounded-full border border-border text-muted-foreground">{{ $facility->type }}</span>
                                </div>
                                <div class="flex items-center justify-between pt-1">
                                    <span class="text-lg font-bold text-foreground">₦{{ number_format($facility->base_price) }}</span>
                                    <a href="{{ route('search.facility', $facility) }}" class="bg-primary text-white text-xs h-8 px-4 rounded-full hover:opacity-90 transition-opacity flex items-center justify-center">Book Now</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-3 text-center py-10">
                            <p class="text-muted-foreground">No featured facilities at the moment.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- Equipment Section -->
        <section id="equipment" class="py-16 md:py-20 bg-muted/50">
            <div class="max-w-7xl mx-auto px-4 md:px-8">
                <div class="text-center mb-10">
                    <h2 class="text-3xl md:text-4xl font-bold text-foreground mb-2">Rent Equipment On-Demand</h2>
                    <p class="text-sm text-muted-foreground max-w-lg mx-auto">Access Professional-grade equipment without the capital investment</p>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-5">
                    @forelse($equipment as $item)
                        <a href="{{ route('search.equipment', $item) }}" class="rounded-xl border border-border bg-card overflow-hidden hover:shadow-lg transition-shadow group cursor-pointer block">
                            <div class="overflow-hidden bg-muted/50 p-3 relative">
                                @if(isset($item->photos) && count($item->photos) > 0)
                                    <img src="{{ Storage::url($item->photos[0]) }}" alt="{{ $item->name }}" class="w-full h-32 md:h-40 object-contain group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-32 md:h-40 bg-gray-200 flex items-center justify-center">
                                        <i data-lucide="wrench" class="h-8 w-8 text-gray-400"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="p-3 space-y-1">
                                <h3 class="font-semibold text-sm text-foreground truncate">{{ $item->name }}</h3>
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-primary text-sm">₦{{ number_format($item->price) }}<span class="text-xs font-normal text-muted-foreground">/{{ $item->pricing_model }}</span></span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="col-span-4 text-center py-10">
                            <p class="text-muted-foreground">No featured equipment available.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- Benefits Section -->
        <section class="py-16 md:py-20 bg-background">
            <div class="max-w-7xl mx-auto px-4 md:px-8">
                <div class="text-center mb-10">
                    <span class="text-xs font-semibold tracking-wider text-primary uppercase mb-2 inline-block">What we offer</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-foreground mb-2">Rent Equipment On-Demand</h2>
                    <p class="text-sm text-muted-foreground max-w-lg mx-auto">Access Professional-grade equipment, without the capital investment.</p>
                </div>

                <div class="grid md:grid-cols-2 gap-10 md:gap-14 items-center">
                    <div class="space-y-6">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 h-5 w-5 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                <i data-lucide="check" class="h-3 w-3 text-primary"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-foreground text-base mb-0.5">Book And Use Same Day</h3>
                                <p class="text-sm text-muted-foreground leading-relaxed">Find a facility near you, make payment, and start producing immediately.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 h-5 w-5 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                <i data-lucide="check" class="h-3 w-3 text-primary"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-foreground text-base mb-0.5">Immediate Access To Equipment</h3>
                                <p class="text-sm text-muted-foreground leading-relaxed">Get instant access to verified food processing equipment when you need it.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 h-5 w-5 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                <i data-lucide="check" class="h-3 w-3 text-primary"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-foreground text-base mb-0.5">Scale Easily</h3>
                                <p class="text-sm text-muted-foreground leading-relaxed">Increase production on demand, by using new machines or long-term commitments.</p>
                            </div>
                        </div>
                        <button class="bg-primary text-white text-sm font-medium px-6 py-2.5 rounded-full hover:opacity-90 transition-opacity mt-2">Get Started</button>
                    </div>

                    <div class="relative">
                        <div class="bg-primary/5 rounded-2xl p-2">
                            <img src="{{ asset('assets/benefits-image.jpg') }}" alt="Food processing team collaborating" class="rounded-xl w-full object-cover aspect-[4/3]">
                            <div class="absolute bottom-8 right-8 bg-primary text-white rounded-lg px-3 py-2 text-xs font-medium shadow-lg">
                                Your quality has been verified
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Certified Section -->
        <section class="py-16 md:py-20 bg-background">
            <div class="max-w-7xl mx-auto px-4 md:px-8">
                <div class="grid md:grid-cols-2 gap-10 md:gap-14 items-center">
                    <div class="relative">
                        <div class="bg-muted rounded-2xl p-2">
                            <img src="{{ asset('assets/certified-image.jpg') }}" alt="Certified food safety inspector" class="rounded-xl w-full object-cover aspect-[4/3]">
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 h-5 w-5 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                <i data-lucide="check" class="h-3 w-3 text-primary"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-foreground text-base mb-0.5">Certified Providers</h3>
                                <p class="text-sm text-muted-foreground leading-relaxed">Work with certified facilities that meet quality and safety standards.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 h-5 w-5 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                <i data-lucide="check" class="h-3 w-3 text-primary"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-foreground text-base mb-0.5">Maintenance</h3>
                                <p class="text-sm text-muted-foreground leading-relaxed">All equipment is regularly serviced, so you can focus on production.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 h-5 w-5 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                <i data-lucide="check" class="h-3 w-3 text-primary"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-foreground text-base mb-0.5">Insurance</h3>
                                <p class="text-sm text-muted-foreground leading-relaxed">Production is protected with coverage that reduces operational risk.</p>
                            </div>
                        </div>
                        <button class="border border-primary text-primary text-sm font-medium px-6 py-2.5 rounded-full hover:bg-primary hover:text-white transition-all mt-2">Get Started</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- How It Works Section -->
        <section id="how-it-works" class="py-16 md:py-20 bg-primary">
            <div class="max-w-7xl mx-auto px-4 md:px-8 text-center text-white">
                <span class="text-xs font-semibold tracking-wider text-white/80 uppercase mb-2 inline-block">HOW IT WORKS</span>
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-2">Get Started In Four Simple Steps.</h2>
                <p class="text-sm text-white/70 max-w-lg mx-auto mb-14">Get access to our services and resources with these four easy steps.</p>

                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-8">
                    <div class="text-left space-y-3 bg-white/10 rounded-2xl p-6 border border-white/10 hover:bg-white/20 transition-colors">
                        <span class="text-6xl md:text-7xl font-bold text-white/20 leading-none block font-serif">1</span>
                        <h3 class="text-base font-bold text-white">Find A Facility</h3>
                        <p class="text-xs text-white/70 leading-relaxed">Browse our verified list of food processing facilities and equipment to find what you need.</p>
                    </div>
                    <div class="text-left space-y-3 bg-white/10 rounded-2xl p-6 border border-white/10 hover:bg-white/20 transition-colors">
                        <span class="text-6xl md:text-7xl font-bold text-white/20 leading-none block font-serif">2</span>
                        <h3 class="text-base font-bold text-white">Book & Pay</h3>
                        <p class="text-xs text-white/70 leading-relaxed">Select your preferred date, make a secure payment, and your booking is confirmed instantly.</p>
                    </div>
                    <div class="text-left space-y-3 bg-white/10 rounded-2xl p-6 border border-white/10 hover:bg-white/20 transition-colors">
                        <span class="text-6xl md:text-7xl font-bold text-white/20 leading-none block font-serif">3</span>
                        <h3 class="text-base font-bold text-white">Get Access</h3>
                        <p class="text-xs text-white/70 leading-relaxed">Get instant access to your booked facility or equipment and start production.</p>
                    </div>
                    <div class="text-left space-y-3 bg-white/10 rounded-2xl p-6 border border-white/10 hover:bg-white/20 transition-colors">
                        <span class="text-6xl md:text-7xl font-bold text-white/20 leading-none block font-serif">4</span>
                        <h3 class="text-base font-bold text-white">Produce & Scale</h3>
                        <p class="text-xs text-white/70 leading-relaxed">Start producing and scale your food business with professional-grade resources.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="py-16 md:py-20 bg-background">
            <div class="max-w-7xl mx-auto px-4 md:px-8">
                <div class="text-center mb-10">
                    <h2 class="text-3xl md:text-4xl font-bold text-foreground mb-2">Get In Touch</h2>
                    <p class="text-sm text-muted-foreground max-w-lg mx-auto">We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
                </div>

                <div class="grid md:grid-cols-5 gap-10 md:gap-12">
                    <div class="md:col-span-2 space-y-5">
                        <h3 class="text-lg font-bold text-foreground">Contact Information</h3>
                        <div class="space-y-5">
                            <div class="flex items-start gap-3">
                                <div class="h-8 w-8 rounded-full bg-primary/10 flex items-center justify-center shrink-0 mt-0.5">
                                    <i data-lucide="map-pin" class="h-3.5 w-3.5 text-primary"></i>
                                </div>
                                <div>
                                    <span class="text-xs font-semibold text-foreground block mb-0.5">Address</span>
                                    <span class="text-xs text-muted-foreground whitespace-pre-line leading-relaxed">3 Odi Ajakaiye Rd, Lagos State, 101233, Nigeria</span>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="h-8 w-8 rounded-full bg-primary/10 flex items-center justify-center shrink-0 mt-0.5">
                                    <i data-lucide="mail" class="h-3.5 w-3.5 text-primary"></i>
                                </div>
                                <div>
                                    <span class="text-xs font-semibold text-foreground block mb-0.5">Email</span>
                                    <span class="text-xs text-muted-foreground whitespace-pre-line leading-relaxed">info@foodcap.com<br>support@foodcap.com</span>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="h-8 w-8 rounded-full bg-primary/10 flex items-center justify-center shrink-0 mt-0.5">
                                    <i data-lucide="phone" class="h-3.5 w-3.5 text-primary"></i>
                                </div>
                                <div>
                                    <span class="text-xs font-semibold text-foreground block mb-0.5">Phone</span>
                                    <span class="text-xs text-muted-foreground whitespace-pre-line leading-relaxed">+234 817 424 6827<br>Mon to Fri, 09:00-17:00</span>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="h-8 w-8 rounded-full bg-primary/10 flex items-center justify-center shrink-0 mt-0.5">
                                    <i data-lucide="clock" class="h-3.5 w-3.5 text-primary"></i>
                                </div>
                                <div>
                                    <span class="text-xs font-semibold text-foreground block mb-0.5">Office</span>
                                    <span class="text-xs text-muted-foreground whitespace-pre-line leading-relaxed">Monday to Friday<br>09:00 to 17:00</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form class="md:col-span-3 space-y-4" onsubmit="event.preventDefault()">
                        <div class="grid sm:grid-cols-2 gap-3">
                            <div>
                                <label class="text-xs font-medium text-foreground mb-1 block">Full Name</label>
                                <input type="text" placeholder="First Name" class="w-full h-9 px-3 text-sm rounded-md border border-input bg-background focus:outline-none focus:ring-1 focus:ring-ring">
                            </div>
                            <div>
                                <label class="text-xs font-medium text-foreground mb-1 block">Email Address</label>
                                <input type="email" placeholder="Email Address" class="w-full h-9 px-3 text-sm rounded-md border border-input bg-background focus:outline-none focus:ring-1 focus:ring-ring">
                            </div>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-3">
                            <div>
                                <label class="text-xs font-medium text-foreground mb-1 block">Phone Number</label>
                                <input type="tel" placeholder="Phone Number" class="w-full h-9 px-3 text-sm rounded-md border border-input bg-background focus:outline-none focus:ring-1 focus:ring-ring">
                            </div>
                            <div>
                                <label class="text-xs font-medium text-foreground mb-1 block">Business Type</label>
                                <input type="text" placeholder="Business Type" class="w-full h-9 px-3 text-sm rounded-md border border-input bg-background focus:outline-none focus:ring-1 focus:ring-ring">
                            </div>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-foreground mb-1 block">Subject</label>
                            <input type="text" placeholder="Subject" class="w-full h-9 px-3 text-sm rounded-md border border-input bg-background focus:outline-none focus:ring-1 focus:ring-ring">
                        </div>
                        <div>
                            <label class="text-xs font-medium text-foreground mb-1 block">Message</label>
                            <textarea placeholder="Your Message" rows="4" class="w-full p-3 text-sm rounded-md border border-input bg-background focus:outline-none focus:ring-1 focus:ring-ring"></textarea>
                        </div>
                        <button type="submit" class="bg-primary text-white text-sm font-medium px-8 py-2.5 rounded-full hover:opacity-90 transition-opacity">Send Message</button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-[#262626] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 md:px-8">
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-10">
                <div class="space-y-3">
                    <a href="#" class="flex items-center mb-4">
                        <img src="{{ asset('images/logo.png') }}" alt="Foodcapx" class="h-20 w-auto brightness-0 invert">
                    </a>
                    <p class="text-xs text-white/40 leading-relaxed">
                        Connecting Food producers with facilities & Equipment, Processing facilities and shared kitchens for food entrepreneurs, producers, and small businesses.
                    </p>
                    <div class="flex gap-2 pt-1">
                        <a href="#" class="h-7 w-7 rounded-full bg-white/10 flex items-center justify-center hover:bg-primary transition-colors">
                            <i data-lucide="facebook" class="h-3.5 w-3.5"></i>
                        </a>
                        <a href="#" class="h-7 w-7 rounded-full bg-white/10 flex items-center justify-center hover:bg-primary transition-colors">
                            <i data-lucide="twitter" class="h-3.5 w-3.5"></i>
                        </a>
                        <a href="#" class="h-7 w-7 rounded-full bg-white/10 flex items-center justify-center hover:bg-primary transition-colors">
                            <i data-lucide="instagram" class="h-3.5 w-3.5"></i>
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="font-semibold mb-3 text-sm text-white/80">Platform</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-xs text-white/40 hover:text-primary transition-colors">Find Facilities</a></li>
                        <li><a href="#" class="text-xs text-white/40 hover:text-primary transition-colors">Rent Equipment</a></li>
                        <li><a href="#" class="text-xs text-white/40 hover:text-primary transition-colors">List Your Facility</a></li>
                        <li><a href="#" class="text-xs text-white/40 hover:text-primary transition-colors">How it Works</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold mb-3 text-sm text-white/80">Support</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-xs text-white/40 hover:text-primary transition-colors">Help Center</a></li>
                        <li><a href="#" class="text-xs text-white/40 hover:text-primary transition-colors">Safety Info</a></li>
                        <li><a href="#" class="text-xs text-white/40 hover:text-primary transition-colors">Cancellation Policy</a></li>
                        <li><a href="#" class="text-xs text-white/40 hover:text-primary transition-colors">Terms of Service</a></li>
                        <li><a href="#" class="text-xs text-white/40 hover:text-primary transition-colors">Privacy Policy</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold mb-3 text-sm text-white/80">Contact</h4>
                    <ul class="space-y-2 text-xs text-white/40">
                        <li>+234 901 345 245</li>
                        <li>info@foodcap.com</li>
                        <li>Lagos State !</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/10 pt-5 text-center">
                <p class="text-[10px] text-white/30">
                    © <span id="year"></span> foodcap. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <!-- Custom JS -->
    <script src="{{ asset('js/main.js') }}"></script>
    <script>
        // Initialize Lucide icons
        lucide.createIcons();
        // Set dynamic year
        document.getElementById('year').textContent = new Date().getFullYear();
    </script>
</body>
</html>
