<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'bookings';

    protected $fillable = [
        'user_id',
        'room_number',
        'room_type',
        'building',
        'floor',            // <--- SUDAH BENAR
        'duration_months',
        'total_price',
        'payment_proof',    // <--- TAMBAHKAN INI (Supaya upload bukti bisa masuk)
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}