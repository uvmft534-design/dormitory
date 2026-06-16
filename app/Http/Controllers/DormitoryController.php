<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use App\Models\Complaint;
use App\Models\Invoice;
use App\Models\ExitRequest;
class DormitoryController extends Controller
{

   public function index()
{
    // 1. Ambil Semua Data Kamar
    $rooms = Room::all();

    // 2. LOGIKA BARU: HITUNG KAPASITAS (REVISI)
    foreach($rooms as $room) {
        // HANYA hitung yang sudah pasti (Active/Approved) atau sedang diverifikasi admin.
        // KITA BUANG 'pending_payment' dari sini supaya booking nyangkut tidak bikin kamar penuh.
        $penghuni = Booking::where('room_number', $room->number)
                           ->whereIn('status', ['pending_verification', 'approved', 'active'])
                           ->count();
        
        // Cek Logika:
        if ($penghuni < $room->capacity) {
            $room->status = 'Tersedia'; // Masih ada slot
        } else {
            $room->status = 'Penuh';    // Sudah full
        }
    }

    // 3. Ambil data user lainnya (tetap sama)
    $bookings = Booking::where('user_id', Auth::id())->get();
    $invoices = Invoice::where('user_id', Auth::id())->get();
    $complaints = Complaint::where('user_id', Auth::id())->latest()->get();

    // Cek Exit Request
    $activeBooking = Booking::where('user_id', Auth::id())
                            ->whereIn('status', ['approved', 'active'])
                            ->first();

    $myExitRequest = null;
    if ($activeBooking) {
        $myExitRequest = ExitRequest::where('booking_id', $activeBooking->id)
                                    ->latest()
                                    ->first();
    }

    return view('homepage.dashboard', compact('rooms', 'bookings', 'invoices', 'complaints', 'myExitRequest'));
}
public function storeExitRequest(Request $request)
    {
        // Validasi Input
        $request->validate([
            'reason' => 'required|string|max:500',
            'planned_exit_date' => 'required|date|after:today', // Tanggal harus masa depan
        ]);

        // Cari Kontrak/Booking yang sedang aktif
        $activeBooking = Booking::where('user_id', Auth::id())
                                ->whereIn('status', ['approved', 'active'])
                                ->first();

        // Jaga-jaga kalau user "nakal" nembak url tanpa punya kamar
        if(!$activeBooking) {
            return back()->with('error', 'Gagal! Anda tidak memiliki kontrak kamar aktif saat ini.');
        }

        // Cek apakah sudah pernah mengajukan dan statusnya masih pending?
        $existingRequest = ExitRequest::where('booking_id', $activeBooking->id)
                                      ->where('status', 'pending')
                                      ->first();

        if($existingRequest) {
            return back()->with('error', 'Anda sudah melakukan pengajuan sebelumnya. Mohon tunggu konfirmasi admin.');
        }

        // Simpan ke Database
        ExitRequest::create([
            'user_id' => Auth::id(),
            'booking_id' => $activeBooking->id,
            'planned_exit_date' => $request->planned_exit_date,
            'reason' => $request->reason,
            'status' => 'pending' // Status awal pasti pending
        ]);

        return back()->with('success', 'Pengajuan berhasil dikirim! Admin akan segera memprosesnya.');
    }
    public function storeComplaint(Request $request)
{
    $request->validate([
        'subject' => 'required|string|max:255',
        'description' => 'required|string',
    ]);

    Complaint::create([
        'user_id' => Auth::id(),
        'subject' => $request->subject,
        'description' => $request->description,
        'status' => 'Pending',
    ]);

    return back()->with('success', 'Pengaduan berhasil dikirim! Admin akan segera mengeceknya.');
}
    public function store(Request $request)
    {
        $existingBooking = Booking::where('user_id', Auth::id())
        ->whereIn('status', ['pending_payment', 'pending_verification', 'approved', 'active'])
        ->exists();

    if ($existingBooking) {
        return redirect()->back()->with('error', 'Anda sudah memiliki pesanan aktif. Tidak bisa memesan kamar lagi.');
    }
        // 1. VALIDASI INPUT
        $request->validate([
            'room_number'     => 'required|string',
            'room_type'       => 'required|in:AC,NON-AC',
            'building'        => 'required|in:Pria,Wanita',
            'floor'           => 'required', // <--- 1. TAMBAHKAN VALIDASI INI
            'months_dropdown' => 'required|integer|in:2,3,6,12', 
        ]);

        // 2. LOGIKA HITUNG HARGA
        $hargaPerBulan = 0;

        if ($request->room_type == 'AC') {
            $hargaPerBulan = 1500000;
        } else {
            // NON-AC
            $hargaPerBulan = 1000000;
        }

        // Hitung Total
        $totalPrice = $hargaPerBulan * $request->months_dropdown;

        // 3. SIMPAN KE DATABASE
        $booking = Booking::create([
            'user_id'         => Auth::id(),
            'room_number'     => $request->room_number,
            'room_type'       => $request->room_type,
            'building'        => $request->building,
            'floor'           => $request->floor, // <--- 2. TAMBAHKAN INI AGAR DISIMPAN
            'duration_months' => $request->months_dropdown,
            'total_price'     => $totalPrice, 
            'status'          => 'pending_payment', // Saran: Gunakan 'pending_payment' agar sesuai dengan logika Dashboard
        ]);

        // 4. REDIRECT KE HALAMAN PEMBAYARAN
        return redirect()->route('payment.view', ['id' => $booking->id]);
    }

    // --- FUNGSI LAINNYA TETAP SAMA ---

    public function processPayment(Request $request)
    {
        // Logika pembayaran nanti disini
    }

    public function initiatePayment(Request $request)
    {
        $bookingId = $request->input('booking_id');
        return redirect()->route('payment.upload', $bookingId);
    }

    public function showUploadPage($id)
    {
        $booking = Booking::findOrFail($id);
        
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        return view('homepage.payment_upload', compact('booking'));
    }

    public function showVerificationPage($id)
    {
        $booking = Booking::findOrFail($id);
        
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        return view('homepage.payment_verification', compact('booking'));
    }

    public function handleUpload(Request $request, $id)
{
    $request->validate([
        'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $booking = Booking::findOrFail($id);

    if ($request->hasFile('payment_proof')) {
        $file = $request->file('payment_proof');
        $filename = time() . '_' . $file->getClientOriginalName();
        
        // --- PERBAIKAN: BIKIN FOLDER OTOMATIS ---
        $path = public_path('payment_proofs');
        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }
        
        $file->move($path, $filename);
        // ----------------------------------------

        $booking->payment_proof = $filename;
        $booking->status = 'pending_verification'; 
        $booking->save();

        return redirect()->route('payment.verification', $booking->id);
    }

    return back()->with('error', 'Gagal mengupload file.');
}

   public function payInvoice(Request $request, $id)
{
    $invoice = Invoice::findOrFail($id);
    
    $request->validate([
        'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    if ($request->hasFile('payment_proof')) {
        $file = $request->file('payment_proof');
        
        // Buat nama file unik
        $filename = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
        
        // Tentukan tujuan simpan: folder public/payment_proofs
        $destinationPath = public_path('payment_proofs');
        
        // PENTING: Pindahkan file ke sana
        $file->move($destinationPath, $filename);

        // Simpan nama file ke database
        $invoice->payment_proof = $filename;
        $invoice->status = 'pending'; 
        $invoice->save();

        return back()->with('success', 'Bukti berhasil diupload!');
    }
    
    return back()->with('error', 'Gagal upload file.');
}
}