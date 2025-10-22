<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('username', 'password');

        if (Auth::guard('admin')->attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            
            // Update last login
            $admin = Auth::guard('admin')->user();
            $admin->update(['last_login' => now()]);
            
            // Set session data untuk admin
            $request->session()->put('admin_id', Auth::guard('admin')->id());
            $request->session()->put('admin_name', Auth::guard('admin')->user()->username);
            $request->session()->put('admin_authenticated', true);
            
            return redirect('/dashboard')->with('success', 'Selamat datang, Admin! Berikut adalah statistik sekolah dan aksi cepat untuk mengelola konten.');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->withInput($request->only('username'));
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // Hapus semua data session yang terkait admin
        $request->session()->forget(['admin_id', 'admin_name', 'admin_authenticated']);
        
        return redirect('/')->with('success', 'Anda berhasil logout. Silakan login kembali untuk mengakses fitur admin.');
    }
}
