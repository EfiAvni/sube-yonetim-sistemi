<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donem extends Model
{
    protected $guarded = [];
    protected $keyType = 'string';
    public $incrementing = false;

    protected $casts = [
        'secili_aylar' => 'array',
    ];

    public function kategoriler()
    {
        return $this->hasMany(Kategori::class, 'donem_id', 'id')->orderBy('sira');
    }

    public function puanlamalar()
    {
        return $this->hasMany(Puanlama::class, 'donem_id', 'id');
    }
}
