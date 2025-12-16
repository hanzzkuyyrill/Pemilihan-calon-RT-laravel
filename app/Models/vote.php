<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vote extends Model
{
    protected $fillable = [
        'user_id',
        'calon_id',
    ];

    public function calon()
    {
        return $this->belongsTo(CalonRT::class, 'calon_id');
    }


    /**
     * Relasi: Vote milik satu Warga (Pemilih)
     */
    public function pemilih(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Warga::class, 'pemilih_id', 'id');
    }
}
