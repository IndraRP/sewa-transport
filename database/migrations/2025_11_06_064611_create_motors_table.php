<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('motors', function (Blueprint $table) {
            $table->id();
            $table->string('nama_motor');
            $table->string('merk');
            $table->string('plat_nomor')->unique();
            $table->enum('status', ['tersedia', 'disewa'])->default('tersedia');
            $table->decimal('harga_sewa_per_hari', 12, 2); // contoh: 50000.00
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('motors');
    }
};
