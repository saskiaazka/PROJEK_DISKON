<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    // Show login form for admin
    public function showLoginForm()
    {
        return view('auth.admin_login');
    }

    // Handle login attempt
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required','string'],
            'password' => ['required'],
        ]);

        $attempt = [
            'username' => $credentials['username'],
            'password' => $credentials['password'],
        ];

        if (Auth::guard('admin')->attempt($attempt, $request->filled('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('home.dashboard'));
        }

        return back()->withErrors(['username' => 'Username atau password salah'])->onlyInput('username');
    }

    // Logout admin
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
}
