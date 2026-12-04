<?php

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VerificationController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\RideController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PasswordResetController;

// Public homepage
Route::get('/', function () {
    return view('home');
})->name('home');

// Student registration
Route::get('/register', [AuthController::class, 'showRegistrationForm'])
    ->middleware('guest')
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->middleware('guest')
    ->name('register.store');

// Enrollment number lookup
Route::post('/enrollment-lookup', [AuthController::class, 'lookupEnrollment'])
    ->middleware(['guest', 'throttle:10,1'])
    ->name('enrollment.lookup');

// Login
Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest')
    ->name('login.store');

// Forgot password
// These routes must remain outside the authenticated group.
Route::middleware(['guest', 'throttle:5,1'])->group(function () {
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotPasswordForm'])->name('password.request');

    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');

    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetPasswordForm'])->name('password.reset');

    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.update');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Authenticated routes
Route::middleware('auth')->group(function () {
    // Email verification notice
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    // Verify email using the signed link
    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();

        return redirect()->route('verification.notice')->with('status', 'Your email address has been verified successfully.');
    })
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    // Resend verification email
    Route::post('/email/verification-notification', function (Request $request) {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'A new verification link has been sent to your email address.');
    })
        ->middleware('throttle:6,1')
        ->name('verification.send');

    // Student verification: pending
    Route::get('/verification/pending', function () {
        return view('verification.pending');
    })
        ->middleware(['verified', 'verification:pending'])
        ->name('verification.pending');

    // Student verification: rejected
    Route::get('/verification/rejected', [VerificationController::class, 'rejected'])
        ->middleware(['verified', 'role:student', 'verification:rejected'])
        ->name('verification.rejected');

    // Student resubmission
    Route::post('/verification/resubmit', [VerificationController::class, 'resubmit'])
        ->middleware(['verified', 'role:student', 'verification:rejected'])
        ->name('verification.resubmit');

    // Student dashboard
    Route::get('/student/dashboard', function () {
        return view('student.dashboard');
    })
        ->middleware(['verified', 'role:student', 'verification:verified'])
        ->name('student.dashboard');

    // Vehicle management — verified students only
    Route::middleware(['verified', 'role:student', 'verification:verified'])
        ->prefix('student/vehicles')
        ->name('vehicles.')
        ->controller(VehicleController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::delete('/{vehicle}', 'destroy')->name('destroy');
        });

    // Ride management — verified students only
    Route::middleware(['verified', 'role:student', 'verification:verified'])
        ->prefix('student/rides')
        ->name('rides.')
        ->controller(RideController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');

            Route::patch('/{ride}/start', 'start')->name('start');
            Route::patch('/{ride}/complete', 'complete')->name('complete');
        });

    // Find available rides — verified students only
    Route::get('/student/find-rides', [RideController::class, 'search'])
        ->middleware(['verified', 'role:student', 'verification:verified'])
        ->name('rides.search');

    // Passenger booking actions — verified students only
    Route::middleware(['verified', 'role:student', 'verification:verified'])
        ->prefix('student/bookings')
        ->name('bookings.')
        ->controller(BookingController::class)
        ->group(function () {
            Route::get('/mine', 'myBookings')->name('mine');
            Route::post('/rides/{ride}', 'store')->name('store');
            Route::patch('/{booking}/cancel', 'cancel')->name('cancel');
        });

    // Driver booking management — verified students only
    Route::middleware(['verified', 'role:student', 'verification:verified'])
        ->prefix('student/driver/bookings')
        ->name('driver.bookings.')
        ->controller(BookingController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::patch('/{booking}/confirm', 'confirm')->name('confirm');
            Route::patch('/{booking}/reject', 'reject')->name('reject');
        });

    // Administrator routes — authenticated admins only
    Route::middleware('role:admin')->group(function () {
        // Admin dashboard
        Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

        // Student directory
        Route::get('/admin/students', [AdminController::class, 'students'])->name('admin.students.index');

        // Individual student details
        Route::get('/admin/students/{studentProfile}', [AdminController::class, 'showStudent'])->name('admin.students.show');

        // Approve student application
        Route::post('/admin/students/{studentProfile}/approve', [AdminController::class, 'approve'])->name('admin.students.approve');

        // Reject student application
        Route::post('/admin/students/{studentProfile}/reject', [AdminController::class, 'reject'])->name('admin.students.reject');

        // Vehicle management
        Route::get('/admin/vehicles', [AdminController::class, 'vehicles'])->name('admin.vehicles.index');

        // Ride management
        Route::get('/admin/rides', [AdminController::class, 'rides'])->name('admin.rides.index');

        // Booking management
        Route::get('/admin/bookings', [AdminController::class, 'bookings'])->name('admin.bookings.index');

        // Individual booking details — read-only
        Route::get('/admin/bookings/{booking}', [AdminController::class, 'showBooking'])->name('admin.bookings.show');

        // Download student verification document
        Route::get('/admin/students/{studentProfile}/document', [AdminController::class, 'downloadDocument'])->name('admin.students.document');
    });
});
