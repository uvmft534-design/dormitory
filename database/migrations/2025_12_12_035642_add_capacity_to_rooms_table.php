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
    Schema::table('rooms', function (Blueprint $table) {
        // Default kapasitas 1 orang, taruh setelah lantai
        $table->integer('capacity')->default(1)->after('floor');
    });
}

public function down()
{
    Schema::table('rooms', function (Blueprint $table) {
        $table->dropColumn('capacity');
    });
}
};
