<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration untuk membuat tabel menus.
     */
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('nama_menu');
            $table->integer('harga');
            $table->string('gambar'); 
            $table->timestamps();
        });
    }

    /**
     * Batalkan migration dengan menghapus tabel menus.
     */
    public function down(): void
    {
        // Diubah dari 'coffees' menjadi 'menus' agar sesuai dengan fungsi up
        Schema::dropIfExists('menus');
    }
};