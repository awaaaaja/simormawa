<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    use HasFactory;

    protected $table = 'aspirasies';

    protected $fillable = [
        'nama',
        'nim',
        'prodi',
        'kategori',
        'judul',
        'isi',
        'lampiran',
        'status',
        'tanggapan',
        'is_anonim',
    ];

    protected function casts(): array
    {
        return [
            'kategori' => 'string',
            'status' => 'string',
            'is_anonim' => 'boolean',
        ];
    }

    protected function namaTampil(): Attribute
    {
        return Attribute::get(fn (): string => $this->is_anonim ? 'Anonim' : ($this->nama ?: 'Tanpa Nama'));
    }
}
