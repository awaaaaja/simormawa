<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RabItem extends Model
{
    use HasFactory;

    protected $table = 'rab_items';

    protected $fillable = [
        'rab_id',
        'nama_item',
        'kategori',
        'jumlah',
        'satuan',
        'harga_satuan',
        'total',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'decimal:2',
            'harga_satuan' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (RabItem $rabItem): void {
            if ($rabItem->getConnection()->getDriverName() === 'sqlite') {
                return;
            }

            $rabItem->total = ((float) $rabItem->jumlah) * ((float) $rabItem->harga_satuan);
        });
    }

    public function rab(): BelongsTo
    {
        return $this->belongsTo(Rab::class);
    }
}
