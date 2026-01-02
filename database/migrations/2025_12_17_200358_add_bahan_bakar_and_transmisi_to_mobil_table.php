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
        Schema::table('mobil', function (Blueprint $table) {
            $table->enum('bahan_bakar', ['Bensin', 'Diesel', 'Listrik'])->default('Bensin')->after('harga_sewa');
            $table->enum('transmisi', ['Manual', 'Automatic'])->default('Automatic')->after('bahan_bakar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mobil', function (Blueprint $table) {
            $table->dropColumn(['bahan_bakar', 'transmisi']);
        });
    }
};
