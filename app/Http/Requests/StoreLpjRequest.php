<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLpjRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'file_lpj' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:20480'],
            'file_bukti_pengeluaran' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:20480'],
            'ringkasan_kegiatan' => ['required', 'string', 'min:50'],
            'jumlah_peserta' => ['required', 'integer', 'min:1'],
            'realisasi_anggaran' => ['required', 'numeric', 'min:0'],
        ];
    }
}
