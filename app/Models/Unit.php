<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $table = 'tbl_unit';
    protected $fillable = ['nama', 'deskripsi'];

    public function titikPantaus()
    {
        return $this->hasMany(TitikPantau::class, 'unit_id');
    }

    public function settings()
    {
        return $this->hasMany(SettingUnitSuhu::class, 'unit_id');
    }

    public function logMonitorings()
    {
        return $this->hasMany(LogMonitoring::class, 'unit_id');
    }

    public function parameters()
    {
        return $this->belongsToMany(ParameterSuhu::class, 'tbl_setting_unit_suhu', 'unit_id', 'parameter_suhu_id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'unit_id');
    }

    public function lokasies()
    {
        return $this->belongsToMany(Lokasi::class, 'tbl_lokasi_unit', 'unit_id', 'lokasi_id');
    }
}
