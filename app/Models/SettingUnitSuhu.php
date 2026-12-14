<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SettingUnitSuhu extends Model
{
    protected $table = 'tbl_setting_unit_suhu';
    protected $fillable = ['unit_id', 'titik_pantau_id', 'parameter_suhu_id'];

    public function titikPantau()
    {
        return $this->belongsTo(TitikPantau::class, 'titik_pantau_id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function parameterSuhu()
    {
        return $this->belongsTo(ParameterSuhu::class, 'parameter_suhu_id');
    }
}
