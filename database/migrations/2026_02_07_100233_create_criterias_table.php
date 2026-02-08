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
    Schema::create('criterias', function (Blueprint $table) {
        $table->id();
        $table->string('nama_kriteria'); // Contoh: Kedisiplinan, Sikap, Produktivitas
        $table->enum('jenis', ['benefit', 'cost']); // Benefit = Semakin besar nilai semakin bagus
        $table->integer('prioritas')->nullable(); // Peringkat 1, 2, 3 (Inputan Mentor)
        $table->float('bobot', 8, 4)->nullable(); // Hasil hitungan rumus ROC (Otomatis)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('criterias');
    }
};
