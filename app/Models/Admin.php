<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
// INI SUDAH BENAR
use Illuminate\Foundation\Auth\User as Authenticatable; 
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    // Tambahkan ini biar lebih spesifik
    protected $guard = 'admin'; 

    protected $table = 'admins';

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}