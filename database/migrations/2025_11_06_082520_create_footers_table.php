<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('footers', function (Blueprint $table) {
            $table->id();
            $table->text('alamat')->nullable();

            $table->string('teks_user')->nullable();
            $table->string('link_user')->nullable();

            $table->string('teks_nomor')->nullable();
            $table->string('link_nomor')->nullable();

            $table->string('teks_instagram')->nullable();
            $table->string('link_instagram')->nullable();

            $table->string('teks_email')->nullable();
            $table->string('link_email')->nullable();

            $table->text('google_maps')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('footers');
    }
};
