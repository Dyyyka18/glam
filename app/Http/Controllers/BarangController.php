<?php

namespace App\Http\Controllers;

use App\Http\Requests\BarangRequest;
use App\Services\BarangService;
use Illuminate\Http\JsonResponse;

class BarangController extends Controller
{
    public function __construct(private BarangService $barang) {}

    public function store(BarangRequest $request): JsonResponse
    {
        $this->barang->tambah($request->validated());

        return response()->json(['ok' => true]);
    }

    public function update(BarangRequest $request, string $id): JsonResponse
    {
        $this->barang->ubah($id, $request->validated());

        return response()->json(['ok' => true]);
    }

    public function destroy(string $id): JsonResponse
    {
        if (! $this->barang->hapus($id)) {
            return response()->json(['message' => 'Barang memiliki riwayat transaksi, tidak dapat dihapus'], 409);
        }

        return response()->json(['ok' => true]);
    }
}
