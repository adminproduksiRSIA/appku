<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::create('absensis', function (Blueprint $table) {
        $table->id();
        $table->string('id_karyawan');
        $table->string('nama');
        $table->date('tanggal'); // 👈 tambahkan kolom tanggal
        $table->timestamp('waktu_masuk')->nullable();
        $table->timestamps();

        // 👇 Unique constraint: 1 karyawan hanya bisa absen sekali per hari
        $table->unique(['id_karyawan', 'tanggal']);
    });
}


    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->dropUnique(['id_karyawan', 'tanggal']);
            $table->dropColumn('tanggal');
        });
    }
};
