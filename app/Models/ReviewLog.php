<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ReviewLog extends Model
{
    use HasFactory;

    protected $table = 'review_logs';

    protected $fillable = [
        'user_id',
        'reviewable_type',
        'reviewable_id',
        'status_sebelumnya',
        'status_baru',
        'catatan',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewable(): MorphTo
    {
        return $this->morphTo();
    }
}
