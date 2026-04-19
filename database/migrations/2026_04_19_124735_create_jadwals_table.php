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
        Schema::create('jadwals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rute_id')->constrained('rutes')->cascadeOnDelete();
            $table->foreignId('armada_id')->constrained('armadas')->cascadeOnDelete();
            $table->date('tanggal_berangkat');
            $table->time('jam_berangkat');
            $table->time('jam_tiba')->nullable();
            $table->decimal('harga', 12, 0);
            $table->integer('sisa_kursi');
            $table->enum('status', ['tersedia', 'penuh', 'dibatalkan', 'selesai'])->default('tersedia');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwals');
    }
};
