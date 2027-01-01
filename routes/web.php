<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandlordAccountController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Frontend\PropertyController as FrontendPropertyController;
use App\Http\Controllers\Frontend\BookingController as FrontendBookingController;
use App\Http\Controllers\Frontend\FavoriteController as FrontendFavoriteController;
use App\Http\Controllers\Frontend\InquiryController as FrontendInquiryController;
use App\Http\Controllers\Frontend\ReportController as FrontendReportController;

use App\Http\Controllers\Landlord\DashboardController as LandlordDashboardController;
use App\Http\Controllers\Landlord\PropertyController as LandlordPropertyController;
use App\Http\Controllers\Landlord\BookingController as LandlordBookingController;
use App\Http\Controllers\Landlord\InquiryController as LandlordInquiryController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PropertyController as AdminPropertyController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;

use App\Http\Controllers\HomeController;


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
| Guests can browse approved rental properties without logging in.
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/properties', [FrontendPropertyController::class, 'index'])
    ->name('properties.index');

Route::get('/properties/{slug}/quote', [FrontendPropertyController::class, 'quote'])
    ->middleware('throttle:60,1')->name('properties.quote');

Route::get('/properties/{slug}', [FrontendPropertyController::class, 'show'])
    ->name('properties.show');


/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
| Login is required for booking, favorites, inquiries and reports.
*/

Route::get('/list-property', [LandlordAccountController::class, 'start'])->name('list-property');

Route::middleware(['auth', 'tenant'])->group(function () {
    Route::get('/become-landlord', [LandlordAccountController::class, 'edit'])->name('landlord.upgrade');
    Route::post('/become-landlord', [LandlordAccountController::class, 'update'])->name('landlord.upgrade.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{notification}', [NotificationController::class, 'update'])->name('notifications.update');

    
    Route::get('/dashboard', function () {
    /** @var \App\Models\User $user */
    $user = Auth::user();
    return redirect()->route($user->accountRoute());})->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // Bookings made by the logged-in user
    Route::get('/my-bookings', [FrontendBookingController::class, 'index'])
        ->name('bookings.index');

    Route::post('/properties/{property}/book', [FrontendBookingController::class, 'store'])
        ->name('bookings.store');

    Route::get('/my-bookings/{booking}', [FrontendBookingController::class, 'show'])
        ->name('bookings.show');

    Route::delete('/my-bookings/{booking}', [FrontendBookingController::class, 'destroy'])
        ->name('bookings.destroy');


    // Favorites
    Route::get('/my-favorites', [FrontendFavoriteController::class, 'index'])
        ->name('favorites.index');

    Route::post('/properties/{property}/favorite', [FrontendFavoriteController::class, 'toggle'])
        ->name('favorites.toggle');


    // Inquiries
    Route::get('/my-inquiries', [FrontendInquiryController::class, 'index'])
        ->name('inquiries.index');

    Route::post('/properties/{property}/inquiry', [FrontendInquiryController::class, 'store'])
        ->name('inquiries.store');


    // Report a property
    Route::post('/properties/{property}/report', [FrontendReportController::class, 'store'])
        ->name('reports.store');

});


/*
|--------------------------------------------------------------------------
| Landlord Routes
|--------------------------------------------------------------------------
| Logged-in users who own properties can manage their listings.
*/

Route::middleware(['auth', 'landlord'])
    ->prefix('landlord')
    ->name('landlord.')
    ->group(function () {

        Route::get('/dashboard', [LandlordDashboardController::class, 'index'])
            ->name('dashboard');

        // Property management
        Route::resource('/properties', LandlordPropertyController::class);

        // Manage booking requests
        Route::get('/bookings', [LandlordBookingController::class, 'index'])
            ->name('bookings.index');

        Route::get('/bookings/{booking}', [LandlordBookingController::class, 'show'])
            ->name('bookings.show');

        Route::patch('/bookings/{booking}', [LandlordBookingController::class, 'update'])
            ->name('bookings.update');

        // Manage tenant inquiries
        Route::get('/inquiries', [LandlordInquiryController::class, 'index'])
            ->name('inquiries.index');

        Route::get('/inquiries/{inquiry}', [LandlordInquiryController::class, 'show'])
            ->name('inquiries.show');

        Route::patch('/inquiries/{inquiry}', [LandlordInquiryController::class, 'update'])
            ->name('inquiries.update');

});


/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
| Only administrators can access these pages.
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // Manage property listings
        Route::get('/properties', [AdminPropertyController::class, 'index'])
            ->name('properties.index');

        Route::get('/properties/{property}', [AdminPropertyController::class, 'show'])
            ->name('properties.show');

        Route::patch('/properties/{property}', [AdminPropertyController::class, 'update'])
            ->name('properties.update');

        Route::delete('/properties/{property}', [AdminPropertyController::class, 'destroy'])
            ->name('properties.destroy');


        // Manage users
        Route::get('/users', [AdminUserController::class, 'index'])
            ->name('users.index');

        Route::get('/users/{user}', [AdminUserController::class, 'show'])
            ->name('users.show');

        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])
            ->name('users.destroy');


        // Manage reports
        Route::get('/reports', [AdminReportController::class, 'index'])
            ->name('reports.index');

        Route::get('/reports/{report}', [AdminReportController::class, 'show'])
            ->name('reports.show');

        Route::patch('/reports/{report}', [AdminReportController::class, 'update'])
            ->name('reports.update');

        Route::delete('/reports/{report}', [AdminReportController::class, 'destroy'])
            ->name('reports.destroy');

});


/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
| These will be provided by Laravel Breeze.
*/

require __DIR__.'/auth.php';
