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
       Schema::create('gejalas', function (Blueprint $table) {
    $table->id();
    $table->string('kode_gejala', 10)->unique(); // G01 - G11
    $table->string('kode_sumber', 10)->nullable(); // G4, G5, dll (Nas, 2019)
    $table->text('nama_gejala');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gejalas');
    }
};
