<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'number', 'type', 'building', 'floor', 'price', 'status', 'img', 'capacity'
    ];

    // Relasi untuk mengambil Booking yang sedang AKTIF (Approved)
    public function activeBooking()
    {
        // Menghubungkan kolom 'number' di rooms dengan 'room_number' di bookings
        return $this->hasOne(Booking::class, 'room_number', 'number')
                    ->where('status', 'approved')
                    ->latest();
    }
}