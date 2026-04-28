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
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();
        // Relasi ke tabel users dan courts
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('court_id')->constrained()->onDelete('cascade');

        // Detail pemesanan
        $table->date('tanggal_main');
        $table->time('jam_mulai');
        $table->time('jam_selesai');

        // Status approval dari admin
        $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
