<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogPemeliharaan extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'log_pemeliharaan';

    protected $fillable = [
        'admin_id',
        'jenis_aksi',
        'keterangan',
        'status',
    ];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
