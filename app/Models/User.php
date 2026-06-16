<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
    'name',
    'nim',
    'fakultas',
    'program_studi',
    'no_telp',
    'email',
    'gender', // <--- TAMBAHKAN INI
    'password',
    'status',
    'is_admin',
];
    protected $hidden = [
        'password',
        'remember_token',
    ];
}