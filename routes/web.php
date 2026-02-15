<?php

use App\Http\Controllers\Settings;
use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('dashboard', [App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('bookings', [App\Http\Controllers\BookingController::class, 'index'])->name('bookings');
    Route::get('bookings/create', [App\Http\Controllers\BookingController::class, 'create'])->name('bookings.create');
    Route::post('bookings', [App\Http\Controllers\BookingController::class, 'store'])->name('bookings.store');
    Route::post('bookings/{booking}/pay', [App\Http\Controllers\BookingController::class, 'pay'])->name('bookings.pay');
    Route::get('history', [App\Http\Controllers\HistoryController::class, 'index'])->name('history');
    Route::get('settings', [App\Http\Controllers\SettingsController::class, 'index'])->name('settings');
    Route::get('settings/profile', [Settings\ProfileController::class, 'edit'])->name('settings.profile.edit');
    Route::put('settings/profile', [Settings\ProfileController::class, 'update'])->name('settings.profile.update');
    Route::delete('settings/profile', [Settings\ProfileController::class, 'destroy'])->name('settings.profile.destroy');

    // Search Routes
    Route::get('search', [App\Http\Controllers\SearchController::class, 'index'])->name('search');
    Route::get('facilities/{facility}', [App\Http\Controllers\SearchController::class, 'showFacility'])->name('search.facility');
    Route::get('equipment/{equipment}', [App\Http\Controllers\SearchController::class, 'showEquipment'])->name('search.equipment');
    Route::get('settings/password', [Settings\PasswordController::class, 'edit'])->name('settings.password.edit');
    Route::put('settings/password', [Settings\PasswordController::class, 'update'])->name('settings.password.update');
    Route::get('settings/appearance', [Settings\AppearanceController::class, 'edit'])->name('settings.appearance.edit');
    Route::put('settings/appearance', [Settings\AppearanceController::class, 'update'])->name('settings.appearance.update');
});

require __DIR__.'/auth.php';

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin,vendor,web')->group(function () {
        Route::get('login', [App\Http\Controllers\Admin\Auth\LoginController::class, 'create'])->name('login');
        Route::post('login', [App\Http\Controllers\Admin\Auth\LoginController::class, 'store']);
    });
    Route::post('logout', [App\Http\Controllers\Admin\Auth\LoginController::class, 'destroy'])->name('logout');

    Route::middleware('auth:admin')->group(function () {
        Route::get('dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        
        // Vendor Approval Routes
        Route::get('vendors', [App\Http\Controllers\Admin\VendorController::class, 'index'])->name('vendors.index');
        Route::post('vendors', [App\Http\Controllers\Admin\VendorController::class, 'store'])->name('vendors.store');
        Route::patch('vendors/{vendor}/approve', [App\Http\Controllers\Admin\VendorController::class, 'approve'])->name('vendors.approve');
        Route::patch('vendors/{vendor}/reject', [App\Http\Controllers\Admin\VendorController::class, 'reject'])->name('vendors.reject');
        Route::patch('vendors/{vendor}/update-password', [App\Http\Controllers\Admin\VendorController::class, 'updatePassword'])->name('vendors.update-password');

        // Listing Approval Routes
        Route::get('facilities', [App\Http\Controllers\Admin\ListingController::class, 'indexFacilities'])->name('facilities.index');
        Route::post('facilities', [App\Http\Controllers\Admin\ListingController::class, 'storeFacility'])->name('facilities.store');
        Route::patch('facilities/{facility}/approve', [App\Http\Controllers\Admin\ListingController::class, 'approveFacility'])->name('facilities.approve');
        Route::patch('facilities/{facility}/reject', [App\Http\Controllers\Admin\ListingController::class, 'rejectFacility'])->name('facilities.reject');

        Route::get('equipment', [App\Http\Controllers\Admin\ListingController::class, 'indexEquipment'])->name('equipment.index');
        Route::post('equipment', [App\Http\Controllers\Admin\ListingController::class, 'storeEquipment'])->name('equipment.store');
        Route::patch('equipment/{equipment}/approve', [App\Http\Controllers\Admin\ListingController::class, 'approveEquipment'])->name('equipment.approve');
        Route::patch('equipment/{equipment}/reject', [App\Http\Controllers\Admin\ListingController::class, 'rejectEquipment'])->name('equipment.reject');

        Route::get('bookings', [App\Http\Controllers\Admin\BookingController::class, 'index'])->name('bookings.index');
        Route::patch('bookings/{booking}/approve', [App\Http\Controllers\Admin\BookingController::class, 'approve'])->name('bookings.approve');
        Route::patch('bookings/{booking}/cancel', [App\Http\Controllers\Admin\BookingController::class, 'cancel'])->name('bookings.cancel');
        Route::patch('bookings/{booking}/complete', [App\Http\Controllers\Admin\BookingController::class, 'complete'])->name('bookings.complete');

        Route::get('customers', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('customers.index');
        Route::patch('customers/{user}', [App\Http\Controllers\Admin\UserController::class, 'update'])->name('customers.update');

        Route::get('settings/payments', [App\Http\Controllers\Admin\SettingController::class, 'payments'])->name('settings.payments');
        Route::patch('settings/payments', [App\Http\Controllers\Admin\SettingController::class, 'updatePayments'])->name('settings.update-payments');
    });
});

// Vendor Routes
Route::prefix('vendor')->name('vendor.')->group(function () {
    Route::middleware('guest:admin,vendor,web')->group(function () {
        Route::get('login', [App\Http\Controllers\Vendor\Auth\LoginController::class, 'create'])->name('login');
        Route::post('login', [App\Http\Controllers\Vendor\Auth\LoginController::class, 'store']);
        
        Route::get('register', [App\Http\Controllers\Vendor\Auth\RegisterController::class, 'create'])->name('register');
        Route::post('register', [App\Http\Controllers\Vendor\Auth\RegisterController::class, 'store']);
    });
    Route::post('logout', [App\Http\Controllers\Vendor\Auth\LoginController::class, 'destroy'])->name('logout');

    Route::middleware('auth:vendor')->group(function () {
        Route::get('dashboard', [App\Http\Controllers\Vendor\DashboardController::class, 'index'])->name('dashboard');
        Route::get('bookings', [App\Http\Controllers\Vendor\BookingController::class, 'index'])->name('bookings');
        Route::patch('bookings/{booking}/status', [App\Http\Controllers\Vendor\BookingController::class, 'updateStatus'])->name('bookings.update-status');
        Route::get('history', [App\Http\Controllers\Vendor\HistoryController::class, 'index'])->name('history');
        Route::resource('facilities', App\Http\Controllers\Vendor\FacilityController::class);
        Route::resource('equipment', App\Http\Controllers\Vendor\EquipmentController::class);
    });
});
