<?php

namespace App\Services;

/** Pembuat ID (pengganti auto increment). Panggil di dalam transaksi. */
class IdGenerator
{
    public function next(string $model, string $pk, string $prefix, int $pad): string
    {
        $last = $model::lockForUpdate()
            ->orderByRaw("LENGTH($pk) DESC")
            ->orderByDesc($pk)
            ->value($pk);

        $next = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix . str_pad((string) $next, $pad, '0', STR_PAD_LEFT);
    }
}
