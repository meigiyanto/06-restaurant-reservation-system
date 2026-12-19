<?php

namespace App\Models;

use Database\Factories\WaitlistEntryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WaitlistEntry extends Model
{
    /** @use HasFactory<WaitlistEntryFactory> */
    use HasFactory;

    public const STATUSES = ['waiting', 'contacted', 'seated', 'cancelled'];

    public const LABELS = [
        'waiting' => 'Menunggu',
        'contacted' => 'Sudah dihubungi',
        'seated' => 'Sudah duduk',
        'cancelled' => 'Dibatalkan',
    ];

    protected $fillable = ['user_id', 'name', 'phone', 'date', 'time', 'guests', 'status', 'notes'];

    protected function casts(): array
    {
        return ['date' => 'date:Y-m-d', 'guests' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function statusLabel(): string
    {
        return self::LABELS[$this->status] ?? $this->status;
    }
}
