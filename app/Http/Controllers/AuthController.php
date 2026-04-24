<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // PROSESO NG REGISTRATION
    public function register(Request $request)
    {
        // 1. VALIDATION - Ito ang magpipigil sa "Integrity constraint violation"
        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname'  => 'required|string|max:255',
            'email'     => 'required|string|email|max:255|unique:users',
            'password'  => 'required|string|min:8|confirmed',
            'gender'    => 'required',
            'contact'   => 'required',
        ]);

        // 2. CREATE USER - Siguraduhin na lahat ng fields dito ay nasa $fillable ng User Model
        User::create([
            'firstname' => $request->firstname,
            'lastname'  => $request->lastname,
            'email'     => $request->email,
            'password'  => Hash::make($request->password), // Naka-encrypt!
            'gender'    => $request->gender,
            'contact'   => $request->contact,
            'usertype'  => 'user', // Default value para sa normal users
        ]);

        // Pagkatapos mag-save, balik sa Login page
        return redirect()->route('login')->with('success', 'Account created! Please login.');
    }

    // PROSESO NG LOGIN
    public function login(Request $request)
    {
        // Validation para sa login fields
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Redirect sa dashboard (Siguraduhin na may route ka na 'dashboard')
            return redirect()->intended('dashboard');
        }

        // Pag mali, balik sa login na may error
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    // PROSESO NG LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}