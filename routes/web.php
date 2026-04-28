<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- PUBLIC ROUTES (Accessible kahit hindi naka-login) ---

Route::get('/', function () {
    return view('homepage'); 
})->name('home');

// Login Page
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Register Page
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// Form Actions for Auth
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');


// --- PROTECTED ROUTES (Kailangan naka-login/Auth para ma-access) ---

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Edit Profile Page
    Route::get('/profile/edit', function () {
        // Gumagana na ito dahil match na ang folder at filename (auth/edit-profile.blade.php)
        return view('auth.edit-profile'); 
    })->name('profile.edit');

    // Route para sa pag-process ng password change (Action)
    Route::post('/profile/password', function () {
        // Dito papasok yung logic ng pag-update sa database soon.
        // For now, babalik lang siya sa page na may success message.
        return back()->with('status', 'Password updated!'); 
    })->name('password.update');
    // Sa loob ng Route::middleware('auth')->group(function () { ...

    Route::get('/bookings', function () {
    return view('auth.manage-bookings'); // Gagawa tayo ng file na manage-bookings.blade.php sa loob ng auth folder
    })->name('bookings.manage');
    Route::get('/contact', function () {
    return view('auth.contact');
    })->name('contact.us');
    // Logout Action
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

});