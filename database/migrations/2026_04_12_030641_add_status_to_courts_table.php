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
            // Tambahkan kolom status dengan 3 pilihan, default-nya "tersedia"
            $table->enum('status', ['tersedia', 'perbaikan', 'coming_soon'])->default('tersedia')->after('harga_per_jam');
        });
    }

    public function down()
    {
        Schema::table('courts', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
