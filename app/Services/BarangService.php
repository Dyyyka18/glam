<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\StokKeluar;
use App\Models\StokMasuk;
use Illuminate\Support\Facades\DB;

class BarangService
{
    public function __construct(private IdGenerator $id) {}

    public function tambah(array $v): void
    {
        DB::transaction(function () use ($v) {
            Barang::create($v + [
                'id_barang'     => $this->id->next(Barang::class, 'id_barang', 'BRG-', 3),
                'stok_awal'     => 0,
                'stok_saat_ini' => 0,
            ]);
        });
    }

    public function ubah(string $id, array $v): void
    {
        Barang::findOrFail($id)->update($v);
    }

    /** Mengembalikan false bila barang sudah punya riwayat transaksi. */
    public function hapus(string $id): bool
    {
        $barang = Barang::findOrFail($id);

        if (StokMasuk::where('id_barang', $id)->exists() || StokKeluar::where('id_barang', $id)->exists()) {
            return false;
        }

        $barang->delete();

        return true;
    }
}
