<?php
namespace App\Exports;

use App\Models\Room;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping; // Tambahkan ini

class RoomsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection() {
        // Ambil kamar beserta penghuninya
        return Room::with('activeBooking.user')->get();
    }

    public function headings(): array {
        return ['No Kamar', 'Gedung', 'Tipe', 'Harga', 'Status', 'Nama Penghuni', 'NIM'];
    }

    // Mapping data agar kolom penghuni terisi
    public function map($room): array {
        return [
            $room->number,
            $room->building,
            $room->type,
            $room->price,
            $room->status,
            $room->activeBooking->user->name ?? '-', // Jika kosong isi '-'
            $room->activeBooking->user->nim ?? '-',
        ];
    }
}