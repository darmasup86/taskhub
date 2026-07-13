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
        Schema::create('skp_targets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('skp_document_id')->constrained('skp_documents')->onDelete('cascade');

            $table->enum('jenis_unsur', ['utama', 'penunjang'])->default('utama');
            $table->text('uraian_kegiatan');

            // TARGET
            $table->integer('target_qty');
            $table->string('satuan_qty'); // misal: Dokumen, Laporan
            $table->integer('target_mutu')->default(100);
            $table->integer('target_waktu');
            $table->string('satuan_waktu'); // misal: Bulan, Hari

            // REALISASI (Diisi saat penilaian)
            $table->integer('realisasi_qty')->nullable();
            $table->integer('realisasi_mutu')->nullable();
            $table->integer('realisasi_waktu')->nullable();

            // KALKULASI NILAI (Dihitung otomatis oleh sistem)
            $table->decimal('nilai_penghitungan', 8, 2)->nullable();
            $table->decimal('nilai_capaian_skp', 8, 2)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skp_targets');
    }
};
