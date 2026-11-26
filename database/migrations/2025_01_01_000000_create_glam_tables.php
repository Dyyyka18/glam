<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Semua primary key bertipe string (tanpa auto increment).
    // ID dibuat oleh aplikasi: KTG-01, BRG-001, MSK-0001, KLR-0001.
    public function up(): void
    {
        Schema::create('kategori', function (Blueprint $t) {
            $t->string('id_kategori', 10)->primary();
            $t->string('nama_kategori', 50)->unique();
        });

        Schema::create('barang', function (Blueprint $t) {
            $t->string('id_barang', 10)->primary();
            $t->string('id_kategori', 10);
            $t->string('nama_barang', 100);
            $t->string('satuan', 20);
            $t->decimal('stok_awal', 12, 2)->default(0);
            $t->decimal('stok_saat_ini', 12, 2)->default(0);
            $t->decimal('stok_minimum', 12, 2)->default(0);
            $t->string('keterangan', 255)->nullable();
            $t->foreign('id_kategori')->references('id_kategori')->on('kategori');
        });

        Schema::create('stok_masuk', function (Blueprint $t) {
            $t->string('id_stok_masuk', 10)->primary();
            $t->date('tanggal');
            $t->string('id_barang', 10);
            $t->decimal('jumlah', 12, 2);
            $t->string('supplier', 100)->nullable();
            $t->string('keterangan', 255)->nullable();
            $t->foreign('id_barang')->references('id_barang')->on('barang');
        });

        Schema::create('stok_keluar', function (Blueprint $t) {
            $t->string('id_stok_keluar', 10)->primary();
            $t->date('tanggal');
            $t->string('id_barang', 10);
            $t->decimal('jumlah', 12, 2);
            $t->string('keterangan', 255)->nullable();
            $t->foreign('id_barang')->references('id_barang')->on('barang');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_keluar');
        Schema::dropIfExists('stok_masuk');
        Schema::dropIfExists('barang');
        Schema::dropIfExists('kategori');
    }
};
