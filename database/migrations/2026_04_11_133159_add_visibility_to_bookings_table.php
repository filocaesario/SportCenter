<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Tambahkan 2 sakelar, default-nya "menyala" (true)
            $table->boolean('is_visible_admin')->default(true);
            $table->boolean('is_visible_user')->default(true);
        });
    }

    public function down()
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['is_visible_admin', 'is_visible_user']);
        });
    }
};
