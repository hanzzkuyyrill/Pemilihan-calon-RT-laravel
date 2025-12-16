<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CalonRT extends Model
{
    protected $fillable = [
        'nama',
        'blok_rumah',
        'visi',
        'misi',
        'foto',
    ];

    public function votes(): HasMany
    {
        return $this->hasMany(\App\Models\Vote::class, 'kandidat_id', 'id');
    }
}
