<?php

namespace App\Http\Controllers;

use App\Http\Requests\StokRequest;
use App\Services\StokService;
use Illuminate\Http\JsonResponse;

class StokController extends Controller
{
    public function __construct(private StokService $stok) {}

    public function masuk(StokRequest $request): JsonResponse
    {
        return $this->simpan($request, true);
    }

    public function keluar(StokRequest $request): JsonResponse
    {
        return $this->simpan($request, false);
    }

    private function simpan(StokRequest $request, bool $masuk): JsonResponse
    {
        try {
            $this->stok->catat($request->validated(), $masuk);
        } catch (\DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['ok' => true]);
    }
}
