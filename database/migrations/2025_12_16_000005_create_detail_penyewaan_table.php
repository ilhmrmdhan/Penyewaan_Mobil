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
        Schema::create('detail_penyewaan', function (Blueprint $table) {
            $table->id();
            $table->string('no_kwitansi', 20);
            $table->string('no_polisi', 15);
            $table->integer('waktu_sewa');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali');
            $table->time('jam_sewa');
            $table->time('jam_kembali');
            $table->bigInteger('jumlah');
            $table->timestamps();

            $table->foreign('no_kwitansi')
                  ->references('no_kwitansi')
                  ->on('sewa')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->foreign('no_polisi')
                  ->references('no_polisi')
                  ->on('mobil')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_penyewaan');
    }
};
