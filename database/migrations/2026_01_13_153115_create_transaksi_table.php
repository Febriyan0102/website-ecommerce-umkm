<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('produk_id');
            $table->string('nama_produk');
            $table->decimal('harga', 15, 2);
            $table->integer('qty');
            $table->decimal('total', 15, 2);
            $table->string('nama_pembeli');
            $table->text('alamat');
            $table->string('metode_pembayaran');
            $table->timestamps();

            // foreign key opsional jika ingin relasi ke tabel produk
            // $table->foreign('produk_id')->references('id')->on('produk')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
