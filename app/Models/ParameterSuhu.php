<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParameterSuhu extends Model
{
    protected $table = 'tbl_parameter_suhu';
    protected $fillable = ['nama', 'satuan', 'standar_min', 'standar_max'];

    public function settings()
    {
        return $this->hasMany(SettingUnitSuhu::class, 'parameter_suhu_id');
    }

    public function details()
    {
        return $this->hasMany(DetailMonitoring::class, 'parameter_suhu_id');
    }
}
