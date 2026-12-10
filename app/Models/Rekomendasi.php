<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rekomendasi extends Model
{
    use HasFactory;

    protected $table = 'rekomendasis';

    protected $fillable = [
        'user_id',
        'lahan_id',
        'target',
        'kategori',
        'pesan',
        'sudah_diterapkan',
        'diterapkan_at',
    ];

    protected function casts(): array
    {
        return [
            'sudah_diterapkan' => 'boolean',
            'diterapkan_at' => 'datetime',
        ];
    }

    /**
     * Penyuluh yang membuat catatan rekomendasi.
     */
    public function penyuluh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
