<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->time('jam_sewa')->after('tanggal_sewa')->nullable();
            $table->time('jam_kembali')->after('tanggal_kembali')->nullable();
        });
    }

    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['jam_sewa', 'jam_kembali']);
        });
    }
};
