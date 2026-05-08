<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->string('nama')->default('Produk tanpa nama')->after('id');
            $table->text('deskripsi')->nullable()->after('nama');
            $table->unsignedInteger('harga')->default(0)->after('deskripsi');
            $table->unsignedInteger('stok')->default(0)->after('harga');
        });
    }

    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->dropColumn(['nama', 'deskripsi', 'harga', 'stok']);
        });
    }
};
