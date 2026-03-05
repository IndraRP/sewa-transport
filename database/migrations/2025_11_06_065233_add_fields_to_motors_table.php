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
        Schema::table('motors', function (Blueprint $table) {
            $table->text('deskripsi')->nullable()->after('merk');
            $table->integer('stok')->default(1)->after('status');
            $table->string('gambar')->nullable()->after('stok');
        });
    }

    public function down(): void
    {
        Schema::table('motors', function (Blueprint $table) {
            $table->dropColumn(['deskripsi', 'stok', 'gambar']);
        });
    }
};
