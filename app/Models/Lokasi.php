<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    protected $table = 'tbl_master_lokasi';
    protected $guarded = [];

    public function titikPantaus()
    {
        return $this->hasMany(TitikPantau::class, 'lokasi_id');
    }

    public function titikPantausMany()
    {
        return $this->belongsToMany(TitikPantau::class, 'tbl_titik_pantau_lokasi', 'lokasi_id', 'titik_pantau_id');
    }

    public function units()
    {
        return $this->belongsToMany(Unit::class, 'tbl_lokasi_unit', 'lokasi_id', 'unit_id');
    }
}
