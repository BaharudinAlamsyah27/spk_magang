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
    Schema::create('evaluations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('intern_id')->constrained('interns')->onDelete('cascade');
        
        // Kriteria C1 & C2 (Diambil otomatis dari sistem)
        $table->float('nilai_kedisiplinan')->default(0); // Dari Absensi
        $table->float('nilai_produktivitas')->default(0); // Dari Laporan Kegiatan
        
        // Kriteria C3 (Diinput manual oleh Mentor karena subjektif)
        $table->float('nilai_sikap')->default(0); 
        
        // Hasil Perhitungan SAW
        $table->float('skor_akhir', 8, 4)->nullable(); 
        $table->integer('ranking')->nullable(); // Juara 1, 2, 3
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
