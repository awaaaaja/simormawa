<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRabRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'file_rab' => ['nullable', 'file', 'mimes:pdf,xls,xlsx', 'max:20480'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.nama_item' => ['required', 'string'],
            'items.*.jumlah' => ['required', 'numeric', 'min:1'],
            'items.*.harga_satuan' => ['required', 'numeric', 'min:0'],
        ];
    }
}
