<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaian_perilaku', function (Blueprint $table) {
            $table->id();
            // Relasi One-to-One dengan Dokumen SKP Induk
            $table->foreignId('skp_document_id')->constrained('skp_documents')->onDelete('cascade');

            // 7 Aspek BerAKHLAK (Rentang Nilai 1 - 100)
            $table->integer('berorientasi_pelayanan')->nullable();
            $table->integer('akuntabel')->nullable();
            $table->integer('kompeten')->nullable();
            $table->integer('harmonis')->nullable();
            $table->integer('loyal')->nullable();
            $table->integer('adaptif')->nullable();
            $table->integer('kolaboratif')->nullable();

            // Kolom Kalkulasi Nilai Akhir
            $table->decimal('rata_rata_perilaku', 8, 2)->nullable();
            $table->decimal('nilai_perilaku_bobot', 8, 2)->nullable();
            $table->decimal('nilai_skp_bobot', 8, 2)->nullable();
            $table->decimal('nilai_prestasi_kerja', 8, 2)->nullable();
            $table->string('predikat')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian_perilaku');
    } // <-- Ini kurung kurawal yang tadi hilang
};
