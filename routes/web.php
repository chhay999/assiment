<?php

use App\Http\Controllers\Backend\BookingController as BackendBookingController;
use App\Http\Controllers\Backend\PropertyController;
use App\Http\Controllers\Backend\RoomController as BackendRoomController;
use App\Http\Controllers\Backend\RoomTypeController;
use App\Http\Controllers\Backend\ServiceController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// Pages
Route::get(
    '/',
    [
        PageController::class,
        'home',
    ]
)->name('pages.home');

Route::get('/about', [PageController::class, 'about'])->name('pages.about');
Route::get('/services', [PageController::class, 'services'])->name('pages.services');
Route::get('/contact', [PageController::class, 'contactForm'])->name('pages.contact_form');
Route::post('/contact', [PageController::class, 'contact'])->name('pages.contact');
Route::get('/thank-you', [PageController::class, 'thankYou'])->name('pages.thank_you');

// Room page
Route::get('/rooms', [RoomController::class, 'index'])->name('pages.room_index');
Route::get('/rooms/{bookableRoom}', [RoomController::class, 'show'])->name('pages.room_show');

// Category route
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

// Customer booking routes

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/rooms/{bookableRoom}/book', [BookingController::class, 'create'])->name('bookings.create');
    Route::get('/rooms/{bookableRoom}/availability', [BookingController::class, 'availability'])
        ->middleware('throttle:60,1')
        ->name('bookings.availability');
    Route::post('/rooms/{bookableRoom}/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/my-bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/my-bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::patch('/my-bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
});

// Backend Routes

Route::middleware(['auth', 'role:admin'])->prefix('backend')->group(function () {
    Route::resource('services', ServiceController::class);
    Route::resource('room-types', RoomTypeController::class);
    Route::resource('users', UserController::class)->only(['index', 'update']);
    Route::get('bookings', [BackendBookingController::class, 'index'])->name('backend.bookings.index');
});

Route::middleware(['auth', 'role:property_owner'])->prefix('backend')->group(function () {
    Route::get('booking-requests', [BackendBookingController::class, 'requests'])->name('backend.bookings.requests');
    Route::get('booking-history', [BackendBookingController::class, 'history'])->name('backend.bookings.history');
    Route::patch('bookings/{booking}/approve', [BackendBookingController::class, 'approve'])->name('backend.bookings.approve');
    Route::patch('bookings/{booking}/decline', [BackendBookingController::class, 'decline'])->name('backend.bookings.decline');
});

Route::middleware(['auth', 'role:admin,property_owner'])->prefix('backend')->group(function () {
    Route::resource('properties', PropertyController::class)->except('show');
    Route::resource('rooms', BackendRoomController::class);
    Route::get('bookings/{booking}', [BackendBookingController::class, 'show'])->name('backend.bookings.show');
});
