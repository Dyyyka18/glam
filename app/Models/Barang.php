<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id_barang';
    public $incrementing = false;   // tanpa auto increment
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable = ['id_barang', 'id_kategori', 'nama_barang', 'satuan', 'stok_awal', 'stok_saat_ini', 'stok_minimum', 'keterangan'];
}
