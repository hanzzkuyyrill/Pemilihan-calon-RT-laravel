<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
  protected $fillable = [
    'start_voting',
    'end_voting'
  ];

  protected $casts = [
    'start_voting' => 'datetime',
    'end_voting' => 'datetime'
  ];

  public static function firstOrDefault()
  {
    return self::first() ?? new self();
  }
}
