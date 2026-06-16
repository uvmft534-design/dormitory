<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PDF; // Library PDF
use Maatwebsite\Excel\Facades\Excel; // Library Excel
use App\Models\User;
use App\Models\Complaint;
use App\Models\Booking;
use App\Models\Room;
use App\Exports\UsersExport;
use App\Exports\ComplaintsExport;
use App\Exports\PaymentsExport;
use App\Exports\RoomsExport;
use App\Exports\PaymentHistoryExport;

class ReportController extends Controller
{
    // --- EXPORT PDF ---
    public function exportPdf($type)
    {
        $data = [];
        $title = '';
        $view = 'admin.reports.pdf_template'; // Kita akan buat view ini nanti

        switch ($type) {
            case 'users':
                $data = User::where('status', 'pending')->get();
                $title = 'Laporan Pendaftaran Akun Baru';
                break;
            case 'complaints':
                $data = Complaint::with('user')->get();
                $title = 'Laporan Pengaduan Masuk';
                break;
            case 'payments':
                $data = Booking::with('user')->get();
                $title = 'Laporan Transaksi Pembayaran';
                break;
            case 'rooms':
                $data = Room::all();
                $title = 'Laporan Data Kamar';
                break;
        }

        $pdf = PDF::loadView($view, compact('data', 'title', 'type'));
        return $pdf->download('laporan_'.$type.'_'.date('Y-m-d').'.pdf');
    }

    // --- EXPORT EXCEL ---
    public function exportExcel($type)
{
    switch ($type) {
        case 'users': return Excel::download(new UsersExport, 'users.xlsx');
        case 'complaints': return Excel::download(new ComplaintsExport, 'pengaduan.xlsx');
        case 'payments': return Excel::download(new PaymentsExport, 'verifikasi_pembayaran.xlsx');
        case 'rooms': return Excel::download(new RoomsExport, 'kamar.xlsx');
        case 'all_users': return Excel::download(new UsersExport, 'data_penghuni.xlsx'); // Sesuaikan jika exportnya sama

        // --- TAMBAHAN BARU ---
        case 'payment_history': 
            return Excel::download(new PaymentHistoryExport, 'riwayat_transaksi.xlsx');
        // ---------------------
    }
    return back();
}
}