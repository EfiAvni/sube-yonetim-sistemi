<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $guarded = [];

    public function donem()
    {
        return $this->belongsTo(Donem::class, 'donem_id', 'id');
    }
}
