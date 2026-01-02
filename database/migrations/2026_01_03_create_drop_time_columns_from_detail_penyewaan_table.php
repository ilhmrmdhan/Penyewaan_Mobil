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
        Schema::table('detail_penyewaan', function (Blueprint $table) {
            $table->dropColumn(['jam_sewa', 'jam_kembali']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detail_penyewaan', function (Blueprint $table) {
            $table->time('jam_sewa')->default('08:00');
            $table->time('jam_kembali')->default('08:00');
        });
    }
};
