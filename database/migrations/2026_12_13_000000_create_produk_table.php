<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $t) {
            $t->id('id_produk');
            $t->string('gambar')->nullable();
            $t->string('nama_produk', 100);
            $t->string('kategori', 50);
            $t->unsignedInteger('harga');
            $t->unsignedInteger('stok');
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('produk'); }
};
