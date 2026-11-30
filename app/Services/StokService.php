<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\StokKeluar;
use App\Models\StokMasuk;
use Illuminate\Support\Facades\DB;

class StokService
{
    public function __construct(private IdGenerator $id) {}

    public function catat(array $v, bool $masuk): void
    {
        $qty = round((float) $v['jumlah'], 2);
        if ($qty <= 0) {
            throw new \DomainException('Jumlah harus lebih dari 0');
        }

        DB::transaction(function () use ($v, $qty, $masuk) {
            $barang = Barang::lockForUpdate()->findOrFail($v['id_barang']);
            $stok   = (float) $barang->stok_saat_ini;

            if (! $masuk && $qty > $stok) {
                throw new \DomainException('Stok tidak mencukupi');
            }

            if ($masuk) {
                StokMasuk::create([
                    'id_stok_masuk' => $this->id->next(StokMasuk::class, 'id_stok_masuk', 'MSK-', 4),
                    'tanggal'       => $v['tanggal'],
                    'id_barang'     => $barang->id_barang,
                    'jumlah'        => $qty,
                    'keterangan'    => $v['keterangan'] ?? null,
                ]);
            } else {
                StokKeluar::create([
                    'id_stok_keluar' => $this->id->next(StokKeluar::class, 'id_stok_keluar', 'KLR-', 4),
                    'tanggal'        => $v['tanggal'],
                    'id_barang'      => $barang->id_barang,
                    'jumlah'         => $qty,
                    'keterangan'     => $v['keterangan'] ?? null,
                ]);
            }

            $barang->stok_saat_ini = round($masuk ? $stok + $qty : $stok - $qty, 2);
            $barang->save();
        });
    }
}
