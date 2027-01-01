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
       Schema::create('riwayat_konsultasis', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
    $table->json('gejala_terpilih');
    $table->string('status_keputusan');
    $table->string('kode_hipotesis')->nullable();
    $table->string('nama_gangguan');
    $table->decimal('nilai_kepercayaan', 6, 4);
    $table->json('detail_perhitungan');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_konsultasis');
    }
};
