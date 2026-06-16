<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoginController extends Controller
{
    // Menampilkan Halaman Login
    // Pastikan view Anda ada di folder: resources/views/login/login.blade.php
    // Jika view Anda menyatu di home, biarkan function ini ada tapi tidak dipakai.
    public function viewlogin() 
    { 
        return view("login.login"); 
    } 

    // Proses Login
    public function processLogin(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'nim' => 'required',
            'password' => 'required',
        ]);

        // 2. Ambil Inputan
        $credentials = $request->only('nim', 'password');

        // 3. Cek Login
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            // Ambil User yg sedang login
            $user = Auth::user();

            // Cek jika status masih Pending
            if ($user->status == 'pending') {
                Auth::logout();
                return back()->withErrors(['nim' => 'Akun Anda masih menunggu validasi Admin.']);
            }

            // Cek jika Admin
            if ($user->is_admin == 1) {
                return redirect()->intended('admin/dashboard');
            }

            // Jika Mahasiswa Aktif
            return redirect()->intended('/dashboard');
        }

        // 4. Jika Login Gagal
        return back()->withErrors([
            'nim' => 'NIM atau password salah.',
        ])->onlyInput('nim');
    }

    // Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}