<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokMasuk extends Model
{
    protected $table = 'stok_masuk';
    protected $primaryKey = 'id_stok_masuk';
    public $incrementing = false;   // tanpa auto increment
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable = ['id_stok_masuk', 'tanggal', 'id_barang', 'jumlah', 'supplier', 'keterangan'];
}
