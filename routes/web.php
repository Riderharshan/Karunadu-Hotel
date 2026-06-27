<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\BookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\ReviewController;

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/rooms', [HomeController::class, 'rooms'])->name('rooms');
Route::get('/rooms/{room}', [HomeController::class, 'roomDetail'])->name('rooms.show');
Route::get('/gallery', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'submitContact'])->name('contact.submit');
Route::get('/restaurant', [HomeController::class, 'restaurant'])->name('restaurant');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::post('/newsletter/subscribe', [HomeController::class, 'subscribeNewsletter'])->name('newsletter.subscribe');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout.get');
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('/profile/update', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/change-password', [AuthController::class, 'changePassword'])->name('profile.change-password');

    // Bookings
    Route::get('/book/{room}', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/book', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::get('/bookings/{booking}/payment', [BookingController::class, 'payment'])->name('bookings.payment');
    Route::post('/bookings/{booking}/payment', [BookingController::class, 'processPayment'])->name('bookings.payment.process');
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::get('/my-bookings', [BookingController::class, 'history'])->name('bookings.history');
    Route::get('/bookings/{booking}/invoice', [BookingController::class, 'downloadInvoice'])->name('bookings.invoice');
    Route::post('/bookings/{booking}/review', [BookingController::class, 'storeReview'])->name('bookings.review.store');

    // AJAX: Call Staff
    Route::post('/call-staff', [BookingController::class, 'callStaff'])->name('staff.call');

    // AJAX: Notifications
    Route::get('/recent-notifications', [BookingController::class, 'recentNotifications'])->name('notifications.recent_web');
    Route::post('/notifications/{notification}/read', [BookingController::class, 'markNotificationRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [BookingController::class, 'markAllNotificationsRead'])->name('notifications.read_all');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');
    Route::get('/staff-calls', [DashboardController::class, 'staffCalls'])->name('staff-calls.index');
    Route::post('/staff-calls/{call}/acknowledge', [DashboardController::class, 'acknowledgeCall'])->name('staff-calls.acknowledge');
    Route::post('/staff-calls/{call}/complete', [DashboardController::class, 'completeCall'])->name('staff-calls.complete');
    Route::get('/recent-notifications', [DashboardController::class, 'getRecentNotifications'])->name('notifications.recent');

    // Rooms
    Route::resource('rooms', RoomController::class);
    Route::delete('room-images/{image}', [RoomController::class, 'deleteImage'])->name('room-images.destroy');
    Route::post('room-images/{image}/set-primary', [RoomController::class, 'setPrimaryImage'])->name('room-images.set-primary');
    Route::get('room-types', [RoomController::class, 'types'])->name('room-types.index');
    Route::post('room-types', [RoomController::class, 'storeType'])->name('room-types.store');

    // Bookings
    Route::resource('bookings', AdminBookingController::class);
    Route::post('bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');
    Route::post('bookings/{booking}/payment', [AdminBookingController::class, 'addPayment'])->name('bookings.payment');
    Route::get('bookings/{booking}/invoice-pdf', [AdminBookingController::class, 'generateInvoicePdf'])->name('bookings.invoice-pdf');

    // Users/Customers
    Route::resource('users', UserController::class)->except(['create','store']);
    Route::post('users/{user}/status', [UserController::class, 'updateStatus'])->name('users.status');

    // Staff
    Route::resource('staff', StaffController::class);
    Route::get('staff-attendance', [StaffController::class, 'attendance'])->name('staff.attendance');
    Route::post('staff-attendance', [StaffController::class, 'markAttendance'])->name('staff.attendance.mark');

    // Reviews
    Route::resource('reviews', ReviewController::class)->only(['index','destroy']);
    Route::post('reviews/{review}/approve', [ReviewController::class, 'approve'])->name('reviews.approve');
    Route::post('reviews/{review}/reject', [ReviewController::class, 'reject'])->name('reviews.reject');
    Route::post('reviews/{review}/reply', [ReviewController::class, 'reply'])->name('reviews.reply');
});
