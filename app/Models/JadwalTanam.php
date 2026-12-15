<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class JadwalTanam extends Model
{
    use HasFactory;

    protected $table = 'jadwal_tanams';

    protected $fillable = [
        'user_id',
        'komoditas',
        'blok',
        'tgl_tanam',
        'tgl_pupuk',
        'jenis_pupuk',
        'tgl_panen',
        'fase_label',
        'status',
        'pemupukan_detail',
        'penyemprotan_detail',
        'fase_detail',
    ];

    protected function casts(): array
    {
        return [
            'tgl_tanam' => 'date',
            'tgl_pupuk' => 'date',
            'tgl_panen' => 'date',
            'status' => 'string',
            'pemupukan_detail' => 'array',
            'penyemprotan_detail' => 'array',
            'fase_detail' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function panen(): HasOne
    {
        return $this->hasOne(Panen::class);
    }

    public function isSiapPanen(): bool
    {
        return in_array($this->status, ['aktif', 'siap_panen'], true)
            && $this->tgl_panen !== null
            && $this->tgl_panen->copy()->startOfDay()->lte(now()->startOfDay());
    }

    public function isDipanen(): bool
    {
        return $this->status === 'dipanen';
    }
}