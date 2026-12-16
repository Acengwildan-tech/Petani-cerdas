<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IotProblem extends Model
{
    use HasFactory;

    protected $table = 'iot_problems';

    protected $fillable = [
        'user_id',
        'perangkat',
        'lokasi_lahan',
        'kategori',
        'pesan',
        'status',
        'catatan_admin',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
