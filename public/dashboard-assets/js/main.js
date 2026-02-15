const facilitiesData = [
    {
        name: "Yoghurt Process Hub",
        location: "Surulere",
        distance: "2.3 miles",
        rating: 4.8,
        reviews: 124,
        capacity: 8,
        price: 5000,
        available: true,
        type: "Processing"
    },
    {
        name: "Lagos Cold Storage",
        location: "Ikeja",
        distance: "5.1 miles",
        rating: 4.5,
        reviews: 89,
        capacity: 20,
        price: 12000,
        available: true,
        type: "Storage"
    },
    {
        name: "Abuja Grains Mill",
        location: "Gwarinpa",
        distance: "3.4 miles",
        rating: 4.9,
        reviews: 210,
        capacity: 15,
        price: 8500,
        available: true,
        type: "Processing"
    },
    {
        name: "Kano Spice Factory",
        location: "City Center",
        distance: "1.2 miles",
        rating: 4.7,
        reviews: 56,
        capacity: 10,
        price: 4500,
        available: false,
        type: "Factory"
    }
];

function createFacilityCard(facility) {
    const card = document.createElement('div');
    card.className = "min-w-[240px] overflow-hidden rounded-xl border border-border bg-card shadow-sm hover:shadow-md transition-shadow";
    
    card.innerHTML = `
        <div class="relative h-48">
            <img src="assets/facility-hero.jpg" alt="${facility.name}" class="h-full w-full object-cover" />
            <div class="absolute left-3 top-3 flex gap-2">
                ${facility.available ? '<span class="inline-flex items-center rounded-full bg-green-600 px-2.5 py-0.5 text-xs font-semibold text-white">Available</span>' : '<span class="inline-flex items-center rounded-full bg-red-600 px-2.5 py-0.5 text-xs font-semibold text-white">Full</span>'}
                <span class="inline-flex items-center rounded-full bg-primary px-2.5 py-0.5 text-xs font-semibold text-primary-foreground">${facility.type}</span>
            </div>
        </div>
        <div class="p-4">
            <h3 class="font-semibold text-foreground">${facility.name}</h3>
            <div class="mt-1 flex items-center gap-1 text-xs text-muted-foreground">
                <i data-lucide="map-pin" class="h-3 w-3"></i>
                <span>${facility.location} · ${facility.distance}</span>
            </div>
            <div class="mt-2 flex items-center gap-3 text-xs text-muted-foreground">
                <span class="flex items-center gap-1">
                    <i data-lucide="star" class="h-3 w-3 fill-yellow-400 text-yellow-400"></i>
                    ${facility.rating}(${facility.reviews})
                </span>
                <span class="flex items-center gap-1">
                    <i data-lucide="users" class="h-3 w-3"></i>
                    Up to ${facility.capacity}
                </span>
            </div>
            <div class="mt-3 flex items-center justify-between">
                <div>
                    <span class="text-lg font-bold text-foreground">₦${facility.price.toLocaleString()}</span>
                    <span class="text-xs text-muted-foreground"> Per day</span>
                </div>
                <a href="pages/facility-detail.html" class="inline-flex h-8 items-center justify-center rounded-md border border-primary px-3 text-xs font-medium text-primary transition-colors hover:bg-primary hover:text-primary-foreground">
                    Book Now
                </a>
            </div>
        </div>
    `;
    return card;
}

function renderFacilities() {
    const grid = document.getElementById('facilities-grid');
    const nearYouGrid = document.getElementById('near-you-grid');
    
    if (grid) {
        grid.innerHTML = '';
        facilitiesData.forEach(f => {
            grid.appendChild(createFacilityCard(f));
        });
    }
    
    if (nearYouGrid) {
        nearYouGrid.innerHTML = '';
        // Just reuse for demo
        facilitiesData.slice().reverse().forEach(f => {
            nearYouGrid.appendChild(createFacilityCard(f));
        });
    }
    
    // Re-initialize icons for newly added elements
    if (window.lucide) {
        window.lucide.createIcons();
    }
}

// Initial render
document.addEventListener('DOMContentLoaded', renderFacilities);
