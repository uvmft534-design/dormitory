<?php
namespace App\Exports;
use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UsersExport implements FromCollection, WithHeadings
{
    public function collection() {
        return User::where('status', 'pending')->get(['name', 'nim', 'email', 'fakultas', 'created_at']);
    }
    public function headings(): array {
        return ['Nama', 'NIM', 'Email', 'Fakultas', 'Tanggal Daftar'];
    }
}