<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warga extends Model
{
    use HasFactory;

    // Nama tabel di database (pastikan sama persis)
    protected $table = 'wargas';

    // Kolom yang boleh diisi (fillable)
    protected $fillable = [
        'no_kk',
        'nik',
        'nama',
        'no_hp',
        'blok_rumah',
        'is_calon',
        'jumlah_suara',
    ];
}
