<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Puanlama extends Model
{
    protected $guarded = [];

    protected $casts = [
        'veriler' => 'array',
    ];

    public function donem()
    {
        return $this->belongsTo(Donem::class, 'donem_id', 'id');
    }

    public function sube()
    {
        return $this->belongsTo(Sube::class, 'sube_id', 'id');
    }
}
