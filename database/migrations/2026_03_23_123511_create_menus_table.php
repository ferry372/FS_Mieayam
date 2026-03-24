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
    Schema::create('menus', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->string('kategori'); // ✅ TARUH DI SINI
        $table->integer('harga');
        $table->string('gambar')->nullable();
        $table->timestamps();
    });

}

public function down(): void
{
    Schema::table('menus', function (Blueprint $table) {
        $table->dropColumn('kategori'); // ✅ HAPUS
    });
}
};