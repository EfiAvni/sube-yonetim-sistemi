<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sube extends Model
{
    protected $guarded = [];
    protected $keyType = 'string';
    public $incrementing = false;

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function puanlamalar()
    {
        return $this->hasMany(Puanlama::class, 'sube_id', 'id');
    }
}
