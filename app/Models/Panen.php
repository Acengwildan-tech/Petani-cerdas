<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Panen extends Model
{
    use HasFactory;

    protected $table = 'panens';

    protected $fillable = [
        'user_id',
        'jadwal_tanam_id',
        'komoditas',
        'blok',
        'tgl_tanam',
        'tgl_panen',
        'hasil_kg',
        'kualitas',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tgl_tanam' => 'date',
            'tgl_panen' => 'date',
            'hasil_kg' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jadwalTanam(): BelongsTo
    {
        return $this->belongsTo(JadwalTanam::class);
    }
}