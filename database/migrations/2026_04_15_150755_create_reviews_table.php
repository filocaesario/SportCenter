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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            // Relasi ke user yang memberi ulasan
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // Relasi ke lapangan yang diulas
            $table->foreignId('court_id')->constrained()->cascadeOnDelete();
            // Angka rating (1 sampai 5)
            $table->integer('rating');
            // Isi teks ulasan (boleh kosong/nullable)
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
