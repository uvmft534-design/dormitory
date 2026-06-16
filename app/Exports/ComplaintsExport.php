<?php
namespace App\Exports;
use App\Models\Complaint;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ComplaintsExport implements FromCollection, WithHeadings
{
    public function collection() {
        return Complaint::all(['created_at', 'subject', 'description', 'status']);
    }
    public function headings(): array {
        return ['Tanggal', 'Subjek', 'Deskripsi', 'Status'];
    }
}