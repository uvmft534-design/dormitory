<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use App\Models\Complaint;
use App\Models\Invoice; // Pastikan Model Invoice di-import
use Carbon\Carbon;
use App\Models\ExitRequest;

class AdminController extends Controller
{
    // 1. DASHBOARD ADMIN
   // ...
public function index()
{
    // 1. Ambil Data (Query tetap sama)
    $users = User::latest()->get(); 
    $bookings = Booking::with('user')->latest()->get();
    $invoices = Invoice::with('user')->latest()->get();
    $rooms = Room::with('activeBooking.user')->get();
    $complaints = Complaint::with('user')->latest()->get();
    $exitRequests = ExitRequest::with(['user', 'booking'])->latest()->get();

    // 2. LOGIKA BARU: MENGHITUNG KAMAR TERISI
    // Kita tidak pakai status label 'Tersedia/Penuh', tapi cek apakah ada booking aktif di kamar itu.
    // Booking aktif = status 'approved' atau 'active'
    $occupiedRoomCount = Booking::whereIn('status', ['approved', 'active'])
                                ->distinct('room_number') // Supaya kalau 1 kamar ada 2 orang, dihitung 1 kamar
                                ->count('room_number');

    // 3. STATISTIK LENGKAP & NOTIFIKASI
    $stats = [
        'total_users'      => $users->count(),
        'active_users'     => $users->where('status', 'active')->count(),
        
        // Notifikasi Merah
        'pending_users'         => $users->where('status', 'pending')->count(),
        'pending_bookings'      => $bookings->where('status', 'pending_verification')->count(),
        'pending_invoices'      => $invoices->where('status', 'pending')->count(),
        'pending_exit_requests' => $exitRequests->where('status', 'pending')->count(), // Tambahan Baru
        'pending_complaints'    => $complaints->where('status', 'Pending')->count(),   // Tambahan Baru
        
        // Data Kamar
        'total_rooms'      => $rooms->count(),
        'filled_rooms'     => $occupiedRoomCount // Pakai logika baru yang lebih akurat
    ];

    return view('admin.dashboard', compact(
        'users', 'bookings', 'invoices', 'rooms', 'complaints', 'exitRequests', 'stats'
    ));
}
    // 2. VERIFIKASI AKUN MAHASISWA
    public function verifyUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($request->action == 'approve') {
            $user->status = 'active';
            $user->save();
            return back()->with('success', 'Akun mahasiswa berhasil diaktifkan.');
        } elseif ($request->action == 'reject') {
            $user->delete();
            return back()->with('success', 'Pendaftaran akun ditolak dan data dihapus.');
        }
        return back()->withErrors(['msg' => 'Aksi tidak valid.']);
    }

    // 3. VERIFIKASI BOOKING AWAL (DEPOSIT)
   public function verify(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        $action = $request->input('action');
        
        // Ambil data kamar yang sesuai dengan booking
        $room = Room::where('number', $booking->room_number)->first();

        if ($action == 'approve') {
            // 1. Ubah status booking jadi approved
            $booking->status = 'approved';
            $booking->save();

            // 2. Generate Tagihan Bulanan (Invoice) - Kode Lama Anda
            $hargaPerBulan = $booking->total_price / $booking->duration_months;
            $tglMulai = Carbon::now(); 

            for ($i = 0; $i < $booking->duration_months; $i++) {
                $jatuhTempo = $tglMulai->copy()->addMonths($i);
                $statusAwal = ($i < 2) ? 'paid' : 'unpaid'; 

                Invoice::create([
                    'booking_id' => $booking->id,
                    'user_id'    => $booking->user_id,
                    'month'      => $jatuhTempo->translatedFormat('F'),
                    'year'       => $jatuhTempo->year,
                    'amount'     => $hargaPerBulan,
                    'due_date'   => $jatuhTempo->format('Y-m-d'),
                    'status'     => $statusAwal
                ]);
            }

            // --- 3. LOGIC OTOMATIS STATUS KAMAR (NEW) ---
            if ($room) {
                // Hitung jumlah orang yang sudah APPROVED di kamar ini
                $penghuniSaatIni = Booking::where('room_number', $room->number)
                                          ->whereIn('status', ['approved', 'active'])
                                          ->count();

                // Cek apakah sudah mencapai kapasitas?
                if ($penghuniSaatIni >= $room->capacity) {
                    $room->update(['status' => 'Penuh']);
                } else {
                    $room->update(['status' => 'Tersedia']);
                }
            }
            // ---------------------------------------------

            return redirect()->back()->with('success', 'Booking diterima. Status kamar diperbarui otomatis.');

        } elseif ($action == 'reject') {
            // Jika Ditolak
            $booking->status = 'rejected';
            $booking->save();

            // --- Cek Ulang Status Kamar (Untuk jaga-jaga) ---
            if ($room) {
                $penghuniSaatIni = Booking::where('room_number', $room->number)
                                          ->whereIn('status', ['approved', 'active'])
                                          ->count();
                
                // Jika setelah ditolak ternyata masih ada slot, pastikan jadi Tersedia
                if ($penghuniSaatIni < $room->capacity) {
                    $room->update(['status' => 'Tersedia']);
                }
            }

            return redirect()->back()->with('success', 'Booking ditolak.');
        }
    }

    // 4. VERIFIKASI TAGIHAN BULANAN (INVOICE) --> TAMBAHAN BARU
   public function verifyInvoice(Request $request, $id)
{
    $invoice = Invoice::findOrFail($id);
    $action = $request->input('action');

    if ($action == 'approve') {
        $invoice->status = 'paid';
        $invoice->save();
        return back()->with('success', 'Pembayaran tagihan diterima (Lunas).');
        
    } elseif ($action == 'reject') {
        // --- UBAH BAGIAN INI ---
        $invoice->status = 'rejected'; // Ubah status jadi 'rejected'
        $invoice->save();
        // -----------------------
        
        return back()->with('error', 'Pembayaran ditolak. Status diubah menjadi Ditolak.');
    }
}

    // 5. UPDATE STATUS PENGADUAN
    public function updateComplaint(Request $request, $id)
    {
        $complaint = Complaint::findOrFail($id);
        if ($request->has('status')) {
            $complaint->status = $request->status;
            $complaint->save();
            return back()->with('success', 'Status pengaduan diperbarui.');
        }
        return back()->with('error', 'Gagal update status.');
    }

    // 6. MANAJEMEN KAMAR (CRUD)
    public function store(Request $request) {
        $request->validate([
            'number' => 'required|unique:rooms,number',
            'type' => 'required', 'building' => 'required', 'floor' => 'required', 
            'price' => 'required|numeric', 'status' => 'required',
        ]);
        Room::create([
            'number' => $request->number, 'type' => $request->type, 'building' => $request->building,
            'floor' => $request->floor, 'price' => $request->price, 'status' => $request->status,
            'img' => ($request->type == 'AC') ? 'AC.webp' : 'NON-AC.jpg',
        ]);
        return redirect()->route('admin.dashboard')->with('success', 'Kamar ditambahkan!');
    }

public function exitRequests()
    {
        // Ambil data pengajuan beserta info user dan bookingnya
        $requests = ExitRequest::with(['user', 'booking'])->latest()->get();
        return view('admin.exit_requests.index', compact('requests'));
    }

    public function approveExit($id)
    {
        // 1. Cari Data Pengajuan
        $exitRequest = ExitRequest::findOrFail($id);
        
        // 2. Ubah Status Pengajuan jadi Approved
        $exitRequest->status = 'approved';
        $exitRequest->save();

        // 3. Ubah Status Booking jadi 'finished' (Selesai)
        $booking = Booking::findOrFail($exitRequest->booking_id);
        $booking->status = 'finished'; 
        $booking->save();

        // 4. PENTING: Ubah Status Kamar kembali jadi 'Tersedia'
        $room = Room::where('number', $booking->room_number)->first();
        if($room) {
            $room->status = 'Tersedia';
            $room->save();
        }

        return back()->with('success', 'Pengajuan disetujui. Kamar telah dikosongkan.');
    }

    public function rejectExit($id)
    {
        $exitRequest = ExitRequest::findOrFail($id);
        $exitRequest->status = 'rejected';
        $exitRequest->save();

        return back()->with('success', 'Pengajuan ditolak. Kontrak kamar tetap berjalan.');
    }

    public function rooms() { $rooms = Room::all(); return view('admin.rooms.index', compact('rooms')); }
    public function create() { return view('admin.rooms.create'); }
    public function edit($id) { $room = Room::findOrFail($id); return view('admin.rooms.edit', compact('room')); }
    public function update(Request $request, $id) { $room = Room::findOrFail($id); $room->update($request->all()); return redirect()->route('admin.dashboard')->with('success', 'Kamar diupdate!'); }
    public function destroy($id) { $room = Room::findOrFail($id); $room->delete(); return redirect()->route('admin.dashboard')->with('success', 'Kamar dihapus!'); }
}