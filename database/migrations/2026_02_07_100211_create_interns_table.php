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
    Schema::create('interns', function (Blueprint $table) {
        $table->id();
        $table->string('nama_lengkap');
        $table->string('nis_nim')->nullable(); // Bisa NIS (Siswa) atau NIM (Mahasiswa)
        $table->string('asal_instansi'); // Nama Sekolah atau Universitas
        $table->string('jurusan')->nullable();
        $table->string('no_hp')->nullable();
        
        // Menangani durasi magang yang beda-beda (3-6 bulan)
        $table->date('tanggal_masuk');
        $table->date('tanggal_selesai');
        
        $table->string('foto')->nullable();
        $table->string('status')->default('Aktif'); // Aktif, Selesai, Diberhentikan
        $table->timestamps(); // Mencatat created_at dan updated_at
    });
}
};
