<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('section_2', function (Blueprint $table) {
            $table->id();
            $table->string('image')->nullable();
            $table->string('heading')->nullable();
            $table->text('deskripsi')->nullable();

            // List item 1 - 8
            for ($i = 1; $i <= 8; $i++) {
                $table->string("list_$i")->nullable();
            }

            // Statistik
            $table->integer('happy_clients')->default(0);
            $table->integer('completed_projects')->default(0);
            $table->integer('product_sold')->default(0);
            $table->integer('year_experience')->default(0);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('section_2');
    }
};
