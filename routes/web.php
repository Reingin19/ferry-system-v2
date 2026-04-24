<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController; // Huwag kalimutan itong import na 'to!

// --- VIEWS (Dito pinapakita ang mga pages) ---

// 1. Homepage (Landing Page)
Route::get('/', function () {
    return view('homepage'); 
});

// 2. Login Page (View)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// 3. Register Page (View)
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');

// --- ACTIONS (Dito pinoproseso ang data galing sa forms) ---

// Kapag pinindot ang SUBMIT sa Register
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Kapag pinindot ang LOGIN
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Para sa Logout (Sa dashboard mo ito gagamitin mamaya)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');