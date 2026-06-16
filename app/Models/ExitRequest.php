<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExitRequest extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'booking_id', 'planned_exit_date', 'reason', 'status'];

    // ==========================================
    // INI YANG TADI KURANG (PENYEBAB ERROR)
    // ==========================================
    
    // Relasi ke User (Supaya Admin tau siapa yang request)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Booking (Supaya Admin tau kamar mana yang mau ditinggal)
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}