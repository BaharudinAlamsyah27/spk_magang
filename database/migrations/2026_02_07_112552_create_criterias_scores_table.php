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
    Schema::create('criteria_scores', function (Blueprint $table) {
        $table->id();
        $table->foreignId('intern_id')->constrained('interns')->onDelete('cascade');
        $table->foreignId('criteria_id')->constrained('criterias')->onDelete('cascade');
        $table->float('nilai'); // Nilai mentah (Misal: 80, 90)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('criterias_scores');
    }
};
