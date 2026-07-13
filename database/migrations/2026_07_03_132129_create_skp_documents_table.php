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
        Schema::create('skp_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('penilai_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('periode_id')->constrained('periode_penilaian')->onDelete('restrict');

            // Konfigurasi Filter Cetak PDF (Bulanan / Triwulan / Tahunan)
            $table->enum('jenis_periode', ['bulanan', 'triwulan', 'tahunan'])->default('tahunan');
            $table->string('bulan_triwulan')->nullable(); // Misal: "Februari" atau "Triwulan 1"

            // Data Snapshot (Agar jika tahun depan pindah jabatan/balai, data lama tidak berubah)
            $table->date('tgl_mulai_skp')->nullable();
            $table->date('tgl_selesai_skp')->nullable();
            $table->string('jabatan_saat_dinilai')->nullable();
            $table->string('unit_kerja_saat_dinilai')->nullable();

            // Status Alur Dokumen (string, bukan enum, karena kode aplikasi memakai nilai
            // seperti draft/submitted/approved/rejected yang lebih dinamis dari daftar tetap)
            $table->string('status')->default('draft');

            // Evaluasi / Keberatan (Berdasarkan Referensi Gambar 5)
            $table->text('keberatan_pegawai')->nullable();
            $table->timestamp('tanggal_keberatan')->nullable();

            $table->text('tanggapan_penilai')->nullable();
            $table->timestamp('tanggal_tanggapan')->nullable();

            $table->text('keputusan_atasan')->nullable();
            $table->timestamp('tanggal_keputusan')->nullable();

            $table->text('rekomendasi')->nullable();

            // Tanda Tangan Digital / Approval
            $table->timestamp('approved_by_pegawai_at')->nullable();
            $table->timestamp('approved_by_katimker_at')->nullable();
            $table->timestamp('approved_by_atasan_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skp_documents');
    }
};
