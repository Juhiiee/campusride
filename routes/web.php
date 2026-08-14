<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// Guest routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

});


// Authenticated student routes
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('auth.dashboard');
    })->name('dashboard');

    Route::get('/rides/create', function () {
        return view('rides.create');
    })->name('rides.create');

    Route::post('/rides', function (\Illuminate\Http\Request $request) {

        return redirect()
            ->route('rides.create')
            ->with('success', 'Ride created successfully.');

    })->name('rides.store');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});