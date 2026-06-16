<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('complaints', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('subject'); // Judul Pengaduan (Misal: Keran Bocor)
        $table->text('description'); // Isi detail
        $table->string('status')->default('Pending'); // Pending, Proses, Selesai
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('complaints');
}
};
