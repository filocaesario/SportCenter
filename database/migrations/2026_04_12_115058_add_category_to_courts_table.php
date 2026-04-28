<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('courts', function (Blueprint $table) {
            // Kita buat kategori dalam bentuk enum agar pilihan terbatas dan rapi
            $table->enum('category', ['futsal', 'badminton', 'basket', 'voli', 'tenis'])->after('name');
        });
    }

    public function down()
    {
        Schema::table('courts', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }
};
