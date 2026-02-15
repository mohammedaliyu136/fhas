<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Facility;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class HistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create or Find Vendor
        $vendor = Vendor::firstOrCreate(
            ['email' => 'vendor@foodcap.com'],
            [
                'name' => 'FoodCap Vendor',
                'password' => Hash::make('password'),
                'phone' => '1234567890',
                'business_name' => 'FoodCap Kitchens',
            ]
        );

        // 2. Create or Find Customer
        $user = User::firstOrCreate(
            ['email' => 'customer@foodcap.com'],
            [
                'name' => 'FoodCap Customer',
                'password' => Hash::make('password'),
            ]
        );

        // 3. Create Facility
        $facility = Facility::firstOrCreate(
            ['name' => 'FoodCap Kitchen', 'vendor_id' => $vendor->id],
            [
                'description' => 'Main Kitchen for testing',
                'location' => 'Lagos',
                'base_price' => 500,
                'type' => 'Kitchen',
                'capacity' => 20,
                'is_active' => true,
            ]
        );

        // 4. Create Completed Booking
        $booking = Booking::create([
            'user_id' => $user->id,
            'vendor_id' => $vendor->id,
            'booking_reference' => 'QA-TEST-002',
            'start_time' => now()->subDays(2),
            'end_time' => now()->subDays(2)->addHours(4),
            'status' => 'completed',
            'total_amount' => 2000,
        ]);

        BookingItem::create([
            'booking_id' => $booking->id,
            'bookingable_id' => $facility->id,
            'bookingable_type' => Facility::class,
            'price_at_booking' => 500,
        ]);

        $this->command->info('History Seeder Run Successfully!');
        $this->command->info('Booking Created: ' . $booking->booking_reference);
    }
}
