<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogMonitoring extends Model
{
    protected $table = 'tbl_log_monitoring';
    protected $fillable = ['unit_id', 'titik_pantau_id', 'tanggal', 'waktu', 'lokasi_id'];

    public function titikPantau()
    {
        return $this->belongsTo(TitikPantau::class, 'titik_pantau_id');
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function details()
    {
        return $this->hasMany(DetailMonitoring::class, 'log_monitoring_id');
    }
}
