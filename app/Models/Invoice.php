<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id', 
        'user_id', // <--- PASTIKAN INI ADA!
        'month', 
        'year', 
        'amount', 
        'due_date', 
        'status', 
        'payment_proof'
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}