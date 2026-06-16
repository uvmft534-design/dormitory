<?php

namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PaymentHistoryExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        // Hanya ambil data yang sudah Selesai (Approved) atau Ditolak (Rejected)
        return Booking::whereIn('status', ['approved', 'rejected'])
                      ->with('user')
                      ->orderBy('updated_at', 'desc')
                      ->get();
    }

    public function headings(): array
    {
        return [
            'Tanggal Proses',
            'Nama Mahasiswa',
            'NIM',
            'No. Kamar',
            'Gedung',
            'Total Bayar',
            'Status Akhir',
        ];
    }

    public function map($booking): array
    {
        return [
            $booking->updated_at->format('d-m-Y H:i'),
            $booking->user->name,
            $booking->user->nim,
            $booking->room_number,
            $booking->building,
            'Rp ' . number_format($booking->total_price, 0, ',', '.'),
            $booking->status == 'approved' ? 'LUNAS' : 'DITOLAK',
        ];
    }
}