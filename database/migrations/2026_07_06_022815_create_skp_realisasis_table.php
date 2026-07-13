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
        Schema::create('skp_realisasis', function (Blueprint $table) {
        $table->id();
        $table->foreignId('skp_target_id')->constrained()->onDelete('cascade');
        $table->string('tipe_periode'); // 'bulanan', 'triwulanan', 'tahunan'
        $table->integer('periode_ke');  // 1-12 untuk bulanan, 1-4 untuk triwulan, 1 untuk tahunan
        $table->decimal('realisasi_qty', 10, 2)->default(0);
        $table->text('catatan_pegawai')->nullable();
        $table->string('bukti_file')->nullable(); // Path PDF
        $table->string('status_validasi')->default('draft');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skp_realisasis');
    }
};
