<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokKeluar extends Model
{
    protected $table = 'stok_keluar';
    protected $primaryKey = 'id_stok_keluar';
    public $incrementing = false;   // tanpa auto increment
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable = ['id_stok_keluar', 'tanggal', 'id_barang', 'jumlah', 'keterangan'];
}
