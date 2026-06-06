<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProposalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', \App\Models\Proposal::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'program_kerja_id' => ['required', 'exists:program_kerjas,id'],
            'judul' => ['required', 'string', 'max:200'],
            'dana_diajukan' => ['required', 'numeric', 'min:10000'],
            'tanggal_kegiatan' => ['nullable', 'date'],
            'tujuan_kegiatan' => ['nullable', 'string'],
            'alasan_pengajuan_dana' => ['nullable', 'string'],
            'file_proposal' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:20480'],
        ];
    }
}
