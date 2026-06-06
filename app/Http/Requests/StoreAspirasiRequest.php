<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAspirasiRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_anonim' => $this->boolean('is_anonim'),
        ]);
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required_unless:is_anonim,true', 'string', 'max:100'],
            'nim' => ['nullable', 'string', 'max:20'],
            'prodi' => ['nullable', 'string', 'max:100'],
            'kategori' => ['required', 'in:Kritik,Saran,Pengaduan,Rekomendasi,Laporan Fasilitas,Isu Akademik,Isu Organisasi,Isu Kemahasiswaan'],
            'judul' => ['required', 'string', 'max:200'],
            'isi' => ['required', 'string', 'min:20'],
            'lampiran' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'is_anonim' => ['nullable', 'boolean'],
        ];
    }
}
