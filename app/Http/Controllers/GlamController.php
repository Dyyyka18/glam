<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\StokKeluar;
use App\Models\StokMasuk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GlamController extends Controller
{
    private const SATUAN = 'pcs,ml,gram,liter,botol,roll,lembar';

    /* ---------- Halaman & login ---------- */

    public function index()
    {
        return view('glam', ['loggedIn' => (bool) session('glam_open')]);
    }

    public function login(Request $request): JsonResponse
    {
        $password = (string) $request->input('password', '');

        if (! hash_equals((string) config('glam.password'), $password)) {
            return response()->json(['message' => 'Password salah'], 422);
        }

        $request->session()->regenerate();
        $request->session()->put('glam_open', true);

        return response()->json(['ok' => true]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->session()->forget('glam_open');
        $request->session()->regenerate();

        return response()->json(['ok' => true]);
    }

    /* ---------- Data ---------- */

    public function data(): JsonResponse
    {
        return response()->json([
            'kategori'   => Kategori::orderBy('id_kategori')->get(),
            'barang'     => Barang::orderBy('id_barang')->get(),
            'stok_masuk' => StokMasuk::orderByDesc('tanggal')->orderByDesc('id_stok_masuk')->get(),
            'stok_keluar' => StokKeluar::orderByDesc('tanggal')->orderByDesc('id_stok_keluar')->get(),
        ]);
    }

    /* ---------- Master Barang ---------- */

    public function storeBarang(Request $request): JsonResponse
    {
        $v = $this->validateBarang($request);

        DB::transaction(function () use ($v) {
            Barang::create($v + [
                'id_barang'     => $this->nextId(Barang::class, 'id_barang', 'BRG-', 3),
                'stok_awal'     => 0,
                'stok_saat_ini' => 0,
            ]);
        });

        return response()->json(['ok' => true]);
    }

    public function updateBarang(Request $request, string $id): JsonResponse
    {
        $v = $this->validateBarang($request);
        Barang::findOrFail($id)->update($v);

        return response()->json(['ok' => true]);
    }

    public function destroyBarang(string $id): JsonResponse
    {
        $barang = Barang::findOrFail($id);

        if (StokMasuk::where('id_barang', $id)->exists() || StokKeluar::where('id_barang', $id)->exists()) {
            return response()->json(['message' => 'Barang memiliki riwayat transaksi, tidak dapat dihapus'], 409);
        }

        $barang->delete();

        return response()->json(['ok' => true]);
    }

    private function validateBarang(Request $request): array
    {
        return $request->validate([
            'id_kategori'  => 'required|exists:kategori,id_kategori',
            'nama_barang'  => 'required|string|max:100',
            'satuan'       => 'required|in:' . self::SATUAN,
            'stok_minimum' => 'required|numeric|min:0',
        ]);
    }

    /* ---------- Stok Masuk / Keluar ---------- */

    public function stokMasuk(Request $request): JsonResponse
    {
        return $this->simpanTransaksi($request, true);
    }

    public function stokKeluar(Request $request): JsonResponse
    {
        return $this->simpanTransaksi($request, false);
    }

    private function simpanTransaksi(Request $request, bool $masuk): JsonResponse
    {
        $v = $request->validate([
            'id_barang'  => 'required|exists:barang,id_barang',
            'tanggal'    => 'required|date_format:Y-m-d',
            'jumlah'     => 'required|numeric|gt:0',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $qty = round((float) $v['jumlah'], 2);
        if ($qty <= 0) {
            return response()->json(['message' => 'Jumlah harus lebih dari 0'], 422);
        }

        try {
            DB::transaction(function () use ($v, $qty, $masuk) {
                $barang = Barang::lockForUpdate()->findOrFail($v['id_barang']);
                $stok   = (float) $barang->stok_saat_ini;

                if (! $masuk && $qty > $stok) {
                    throw new \RuntimeException('Stok tidak mencukupi');
                }

                if ($masuk) {
                    StokMasuk::create([
                        'id_stok_masuk' => $this->nextId(StokMasuk::class, 'id_stok_masuk', 'MSK-', 4),
                        'tanggal'       => $v['tanggal'],
                        'id_barang'     => $barang->id_barang,
                        'jumlah'        => $qty,
                        'keterangan'    => $v['keterangan'] ?? null,
                    ]);
                } else {
                    StokKeluar::create([
                        'id_stok_keluar' => $this->nextId(StokKeluar::class, 'id_stok_keluar', 'KLR-', 4),
                        'tanggal'        => $v['tanggal'],
                        'id_barang'      => $barang->id_barang,
                        'jumlah'         => $qty,
                        'keterangan'     => $v['keterangan'] ?? null,
                    ]);
                }

                $barang->stok_saat_ini = round($masuk ? $stok + $qty : $stok - $qty, 2);
                $barang->save();
            });
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['ok' => true]);
    }

    /* ---------- Pembuat ID (pengganti auto increment) ---------- */

    private function nextId(string $model, string $pk, string $prefix, int $pad): string
    {
        $last = $model::lockForUpdate()
            ->orderByRaw("LENGTH($pk) DESC")
            ->orderByDesc($pk)
            ->value($pk);

        $next = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix . str_pad((string) $next, $pad, '0', STR_PAD_LEFT);
    }
}
