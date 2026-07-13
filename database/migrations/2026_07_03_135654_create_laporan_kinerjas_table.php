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
        Schema::create('laporan_kinerja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Tipe laporan
            $table->enum('jenis_laporan', ['bulanan', 'triwulan', 'tahunan']);
            $table->string('periode_label'); // Misal: "Februari 2026" atau "Triwulan I 2026"
            $table->year('tahun');

            // File & Status
            $table->string('file_path'); // Lokasi penyimpanan file PDF
            $table->enum('status', ['pending', 'disetujui', 'dikembalikan'])->default('pending');
            $table->text('catatan_penilai')->nullable(); // Jika dikembalikan karena file kurang oke

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_kinerjas');
    }
};
