<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Cek jika tabel sudah ada, hapus dulu agar bersih (opsional)
        Schema::dropIfExists('invoices');

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            // Kolom Foreign Key ke Booking
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            
            // KOLOM INI YANG HILANG (Penyebab Error Anda)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); 
            
            $table->string('month'); // Januari, Februari
            $table->string('year');  // 2025
            $table->decimal('amount', 15, 2); // Jumlah tagihan
            $table->date('due_date'); // Tanggal jatuh tempo
            
            // Status: unpaid, pending, paid, overdue
            $table->string('status')->default('unpaid'); 
            $table->string('payment_proof')->nullable(); // Bukti transfer
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};