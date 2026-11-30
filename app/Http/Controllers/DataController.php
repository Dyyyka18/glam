<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\StokKeluar;
use App\Models\StokMasuk;
use Illuminate\Http\JsonResponse;

class DataController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'kategori'   => Kategori::orderBy('id_kategori')->get(),
            'barang'     => Barang::orderBy('id_barang')->get(),
            'stok_masuk' => StokMasuk::orderByDesc('tanggal')->orderByDesc('id_stok_masuk')->get(),
            'stok_keluar' => StokKeluar::orderByDesc('tanggal')->orderByDesc('id_stok_keluar')->get(),
        ]);
    }
}
