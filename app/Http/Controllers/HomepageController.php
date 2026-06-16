<?php

namespace App\Http\Controllers;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Models\Room;

class HomepageController extends Controller
{
    public function viewhomepage()

    {

        return view("homepage.home");

    }

    public function viewdashboard()

    {
        return view('homepage.dashboard1');
    }

    public function viewpayment($id)
    {
        // Cari data booking berdasarkan ID
       $booking = \App\Models\Booking::findOrFail($id); // Ambil data dari DB
    return view('homepage.payment', compact('booking'));
    }

public function processPayment(Request $request)
    {
        // Nanti di sini Anda bisa tambahkan logika untuk simpan ke database
        // atau panggil payment gateway

        $totalPrice = $request->input('total_price');
        $paymentMethod = $request->input('payment_method');
        $user = auth()->user();

        // Untuk sekarang, kita arahkan kembali ke halaman dashboard dengan pesan sukses
        // Ganti '/dashboard' jika rute dashboard Anda berbeda
        return redirect('/dashboard') 
               ->with('success', 'Permintaan booking Anda telah diterima!');
    }

    

}
