<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StokRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'id_barang'  => 'required|exists:barang,id_barang',
            'tanggal'    => 'required|date_format:Y-m-d',
            'jumlah'     => 'required|numeric|gt:0',
            'keterangan' => 'nullable|string|max:255',
        ];
    }
}
