<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use App\Models\User;

class UnifiedAuthController extends Controller
{
    /**
     * Show unified login form.
     */
    public function showLogin()
    {
        // Check if already logged in as admin
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        // Check if already logged in as customer
        if (Auth::guard('web')->check()) {
            return redirect()->route('customer.dashboard');
        }
        
        return view('auth.login');
    }

    /**
     * Handle unified login - auto detect admin or customer.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // First, try to login as admin
        $admin = Admin::where('email', $credentials['email'])->first();
        if ($admin) {
            // Logout customer if logged in
            Auth::guard('web')->logout();
            
            if (Auth::guard('admin')->attempt($credentials)) {
                $request->session()->regenerate();
                return redirect()->intended(route('admin.dashboard'));
            }
            // Email found in admin but password wrong
            return back()->withErrors([
                'email' => 'Password salah.',
            ])->onlyInput('email');
        }

        // If not admin, try customer
        $user = User::where('email', $credentials['email'])->first();
        if ($user) {
            // Logout admin if logged in
            Auth::guard('admin')->logout();
            
            if (Auth::guard('web')->attempt($credentials)) {
                $request->session()->regenerate();
                return redirect()->intended(route('customer.dashboard'));
            }
            // Email found in users but password wrong
            return back()->withErrors([
                'email' => 'Password salah.',
            ])->onlyInput('email');
        }

        // Email not found in both tables
        return back()->withErrors([
            'email' => 'Email tidak terdaftar.',
        ])->onlyInput('email');
    }

    /**
     * Handle unified logout - logout from all guards
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        Auth::guard('web')->logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
