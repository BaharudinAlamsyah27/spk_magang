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
    Schema::create('activities', function (Blueprint $table) {
        $table->id();
        $table->foreignId('intern_id')->constrained('interns')->onDelete('cascade');
        
        $table->date('tanggal');
        $table->text('deskripsi_kegiatan'); // Apa yang dikerjakan hari itu
        $table->string('status_validasi')->default('Pending'); // Pending, Disetujui, Ditolak
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
