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
    Schema::table('penilaian_perilaku', function (Blueprint $table) {
        $table->string('periode', 20)->after('skp_document_id')->default('Tahunan');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penilaian_perilaku', function (Blueprint $table) {
            //
        });
    }
};
