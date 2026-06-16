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
    Schema::create('rooms', function (Blueprint $table) {
        $table->id();
        $table->string('number'); // A-101
        $table->string('type');   // AC atau NON-AC
        $table->string('building'); // Pria atau Wanita
        $table->decimal('price', 15, 2);
        $table->string('image')->default('NON-AC.jpg'); // Nama file foto
        $table->string('status')->default('Tersedia'); // Tersedia / Penuh
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
