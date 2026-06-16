<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('room_number');
            $table->string('room_type');
            $table->enum('building', ['Pria', 'Wanita']);
            
            // --- TAMBAHAN WAJIB DI SINI ---
            $table->string('floor'); // <--- Kolom Lantai
            // ------------------------------

            $table->integer('duration_months');
            $table->decimal('total_price', 15, 2);
            
            // --- TAMBAHAN UNTUK BUKTI BAYAR ---
            $table->string('payment_proof')->nullable(); // <--- Agar upload foto tidak error
            // ----------------------------------

            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bookings');
    }
};