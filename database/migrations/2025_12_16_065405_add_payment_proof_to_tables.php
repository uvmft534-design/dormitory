<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Cek Tabel BOOKINGS (Untuk Deposit Awal)
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                // Hanya buat kolom kalau belum ada
                if (!Schema::hasColumn('bookings', 'payment_proof')) {
                    $table->string('payment_proof')->nullable()->after('total_price');
                }
            });
        }

        // 2. Cek Tabel INVOICES (Untuk Tagihan Bulanan)
        if (Schema::hasTable('invoices')) {
            Schema::table('invoices', function (Blueprint $table) {
                // Hanya buat kolom kalau belum ada
                if (!Schema::hasColumn('invoices', 'payment_proof')) {
                    $table->string('payment_proof')->nullable()->after('amount');
                }
            });
        }
    }

    public function down()
    {
        // Kosongkan agar aman rollback
    }
};