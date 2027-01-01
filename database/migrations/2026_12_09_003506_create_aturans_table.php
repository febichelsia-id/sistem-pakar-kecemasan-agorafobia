<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('aturans', function (Blueprint $table) {
    $table->id();
    $table->string('kode_aturan', 10)->unique(); // R01 - R11
    $table->foreignId('gejala_id')->constrained('gejalas')->onDelete('cascade');
    $table->json('hipotesis'); // ["P01"] atau ["P01", "P02"] untuk Semesta Θ
    $table->decimal('densitas_pakar', 4, 2); // Nilai m(X)
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aturans');
    }
};
