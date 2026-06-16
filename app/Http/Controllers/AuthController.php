<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Complaint;

// --- IMPORT MODEL (WAJIB ADA) ---
use App\Models\User; 
use App\Models\Room;     // Tambahkan ini untuk mengatasi undefined variable $rooms
use App\Models\Booking; 
use App\Models\Invoice; // Tambahkan ini untuk riwayat pesanan di dashboard
// --------------------------------

class AuthController extends Controller
{
    // LOGIKA REGISTRASI USER
    public function register(Request $request)
{
    $request->validate([
        'name'          => 'required|string|max:255',
        'nim'           => 'required|string|unique:users',
        'fakultas'      => 'required|string',
        'program_studi' => 'required|string',
        'no_telp'       => 'required|string',
        'email'         => 'required|email|unique:users',
        'gender'        => 'required|in:Pria,Wanita', // <--- Validasi Baru
        'password'      => 'required|min:8|confirmed',
    ]);

    User::create([
        'name'          => $request->name,
        'nim'           => $request->nim,
        'fakultas'      => $request->fakultas,
        'program_studi' => $request->program_studi,
        'no_telp'       => $request->no_telp,
        'email'         => $request->email,
        'gender'        => $request->gender, // <--- Simpan ke Database
        'password'      => Hash::make($request->password),
        'status'        => 'pending',
        'is_admin'      => false,
    ]);

    return redirect('/')->with('success', 'Registrasi Berhasil! Akun sedang divalidasi Admin.');
}

    // TAMPILKAN HALAMAN LOGIN USER
    public function showLogin()
    {
        return view('homepage.home');
    }

    // PROSES LOGIN USER
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Coba login menggunakan guard 'web' (tabel users)
        if (Auth::guard('web')->attempt($credentials)) {
            $user = Auth::guard('web')->user();

            // Cek Status Validasi Admin
            if ($user->status !== 'active') { 
                Auth::guard('web')->logout();
                return back()->withErrors(['email' => 'Akun belum aktif. Mohon tunggu verifikasi Admin.']);
            }

            $request->session()->regenerate();
            // Arahkan ke route dashboard
            return redirect()->route('dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    // TAMPILKAN FORM LOGIN ADMIN
    public function showAdminLogin()
    {
        return view('admin.login');
    }

    // PROSES LOGIN ADMIN
    public function handleAdminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Coba login menggunakan guard 'admin' (tabel admins)
        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->with('error', 'Email atau Password Admin salah!');
    }

    // LOGOUT (Bisa untuk User maupun Admin)
    public function logout(Request $request)
    {
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        } elseif (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
    
    // --- PERBAIKAN UTAMA ADA DI SINI ---
    
    // DASHBOARD USER
   public function dashboard()
    {
        $user = Auth::user();
        
        // Ambil data untuk Dashboard
        $rooms = Room::all(); 
        $bookings = Booking::where('user_id', $user->id)->latest()->get();
        $complaints = Complaint::where('user_id', $user->id)->latest()->get();
        
        // Ambil Invoice (Tagihan)
        // INI YANG MENYEBABKAN ERROR JIKA 'use App\Models\Invoice' TIDAK ADA DI ATAS
        $invoices = Invoice::where('user_id', $user->id)->orderBy('due_date', 'asc')->get();

        return view('homepage.dashboard', compact('user', 'rooms', 'bookings', 'complaints', 'invoices'));
    }
}