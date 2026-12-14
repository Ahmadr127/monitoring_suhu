<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailMonitoring extends Model
{
    protected $table = 'tbl_detail_monitoring';
    protected $fillable = ['log_monitoring_id', 'parameter_suhu_id', 'nilai'];

    public function logMonitoring()
    {
        return $this->belongsTo(LogMonitoring::class, 'log_monitoring_id');
    }

    public function parameterSuhu()
    {
        return $this->belongsTo(ParameterSuhu::class, 'parameter_suhu_id');
    }
}
