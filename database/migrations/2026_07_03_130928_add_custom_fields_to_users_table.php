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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['super_admin', 'admin_kepegawaian', 'katimker', 'pppk_paruh_waktu'])
                  ->default('pppk_paruh_waktu')->after('password');

            $table->foreignId('balai_pusat_id')->nullable()->after('role')
                  ->constrained('balai_pusat')->onDelete('set null');

            $table->foreignId('katimker_id')->nullable()->after('balai_pusat_id')
                  ->constrained('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['balai_pusat_id']);
            $table->dropForeign(['katimker_id']);
            $table->dropColumn(['role', 'balai_pusat_id', 'katimker_id']);
        });
    }
};
