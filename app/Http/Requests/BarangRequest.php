<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BarangRequest extends FormRequest
{
    private const SATUAN = 'pcs,ml,gram,liter,botol,roll,lembar';

    public function rules(): array
    {
        return [
            'id_kategori'  => 'required|exists:kategori,id_kategori',
            'nama_barang'  => 'required|string|max:100',
            'satuan'       => 'required|in:' . self::SATUAN,
            'stok_minimum' => 'required|numeric|min:0',
        ];
    }
}
