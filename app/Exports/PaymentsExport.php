<?php
namespace App\Exports;
use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PaymentsExport implements FromCollection, WithHeadings
{
    public function collection() {
        return Booking::with('user')->get()->map(function($booking) {
            return [
                'Nama' => $booking->user->name ?? '-',
                'Kamar' => $booking->room_number,
                'Total' => $booking->total_price,
                'Status' => $booking->status,
            ];
        });
    }
    public function headings(): array {
        return ['Nama Mahasiswa', 'No Kamar', 'Total Bayar', 'Status'];
    }
}