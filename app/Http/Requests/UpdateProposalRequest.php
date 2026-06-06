<?php

namespace App\Http\Requests;

use App\Models\Proposal;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProposalRequest extends FormRequest
{
    public function authorize(): bool
    {
        $proposal = $this->route('proposal');

        return $proposal instanceof Proposal
            ? ($this->user()?->can('update', $proposal) ?? false)
            : false;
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
            'file_proposal' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:20480'],
        ];
    }
}
