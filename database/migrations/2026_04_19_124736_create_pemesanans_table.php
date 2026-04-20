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
        Schema::create('pemesanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('jadwal_id')->constrained('jadwals')->cascadeOnDelete();
            $table->string('no_booking', 25)->unique();
            $table->tinyInteger('jumlah_penumpang');
            $table->decimal('total_harga', 14, 0);
            $table->enum('status', ['menunggu', 'menunggu_pembayaran', 'terkonfirmasi', 'lunas', 'dibatalkan', 'selesai'])->default('menunggu_pembayaran');
            $table->text('catatan_pembatalan')->nullable();
            $table->dateTime('batas_bayar')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};
