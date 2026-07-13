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
    Schema::table('laporan_kinerja', function (Blueprint $table) {
        // Kolom untuk Katimker menilai (Di Atas, Sesuai, Di Bawah)
        $table->enum('rating_ekspektasi', ['di_atas', 'sesuai', 'di_bawah'])->nullable()->after('status');
    });
}

public function down(): void
{
    Schema::table('laporan_kinerja', function (Blueprint $table) {
        $table->dropColumn('rating_ekspektasi');
    });
}
};
