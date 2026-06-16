<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    // Tampilkan Halaman Upload Bukti Bayar
    public function showPaymentForm($id)
    {
        $invoice = Invoice::findOrFail($id);
        return view('homepage.payment_monthly', compact('invoice'));
    }

    // Proses Simpan Bukti Bayar
    public function processPayment(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $invoice = Invoice::findOrFail($id);

        // Upload Gambar
        $imageName = time().'.'.$request->payment_proof->extension();  
        $request->payment_proof->move(public_path('images/payments'), $imageName);

        // Update Database
        $invoice->update([
            'payment_proof' => $imageName,
            'status' => 'pending' // Ubah jadi pending (menunggu verifikasi admin)
        ]);

        return redirect()->route('dashboard')->with('success', 'Bukti pembayaran berhasil diupload! Menunggu verifikasi Admin.');
    }
}