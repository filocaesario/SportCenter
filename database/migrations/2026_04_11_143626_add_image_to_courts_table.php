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
            // Tambahkan kolom image, nullable() artinya boleh kosong kalau belum ada foto
            $table->string('image')->nullable();
        });
    }

    public function down()
    {
        Schema::table('courts', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};
