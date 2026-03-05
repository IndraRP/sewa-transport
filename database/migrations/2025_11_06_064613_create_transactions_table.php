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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('motor_id')->constrained('motors')->onDelete('cascade');

            $table->string('nama_penyewa');
            $table->string('no_ktp')->nullable();
            $table->date('tanggal_sewa');
            $table->date('tanggal_kembali')->nullable();
            $table->decimal('total_biaya', 12, 2)->nullable();
            $table->enum('status', ['berlangsung', 'selesai'])->default('berlangsung');
            $table->timestamps();
        });
    }


    public function down()
    {
        Schema::dropIfExists('transactions');
    }
};
