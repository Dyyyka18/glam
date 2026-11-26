<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class GlamSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Bahan Baku', 'Kemasan', 'Perlengkapan'] as $i => $nama) {
            Kategori::updateOrCreate(
                ['nama_kategori' => $nama],
                ['id_kategori' => 'KTG-' . str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT)]
            );
        }
    }
}
