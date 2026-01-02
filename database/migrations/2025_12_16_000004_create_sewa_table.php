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
        Schema::create('sewa', function (Blueprint $table) {
            $table->string('no_kwitansi', 20)->primary();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->date('tanggal_transaksi');
            $table->string('keterangan', 100)->nullable();
            $table->enum('status', ['pending', 'menunggu_verifikasi', 'dikonfirmasi', 'selesai', 'dibatalkan'])->default('pending');
            $table->string('bukti_pembayaran', 255)->nullable();
            $table->datetime('tanggal_bayar')->nullable();
            $table->bigInteger('uang_sejumlah')->nullable();
            $table->string('terbilang', 255)->nullable();
            $table->timestamps();

            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null')
                  ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sewa');
    }
};
