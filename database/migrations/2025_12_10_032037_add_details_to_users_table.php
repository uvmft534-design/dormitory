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
        Schema::table('users', function (Blueprint $table) {
            
            // Cek apakah kolom 'nim' belum ada, baru tambahkan
            if (!Schema::hasColumn('users', 'nim')) {
                $table->string('nim')->unique()->after('email')->nullable();
            }

            // Cek kolom 'fakultas'
            if (!Schema::hasColumn('users', 'fakultas')) {
                $table->string('fakultas')->after('nim')->nullable();
            }

            // Cek kolom 'program_studi'
            if (!Schema::hasColumn('users', 'program_studi')) {
                $table->string('program_studi')->after('fakultas')->nullable();
            }

            // Cek kolom 'no_telp'
            if (!Schema::hasColumn('users', 'no_telp')) {
                $table->string('no_telp')->after('program_studi')->nullable();
            }

            // Cek kolom 'status' (Penting untuk validasi admin)
            if (!Schema::hasColumn('users', 'status')) {
                $table->string('status')->default('pending')->after('password');
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus kolom jika ingin rollback
            $table->dropColumn(['nim', 'fakultas', 'program_studi', 'no_telp', 'status']);
        });
    }
};
