<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TitikPantau extends Model
{
    protected $table = 'tbl_titik_pantau';
    protected $fillable = ['unit_id', 'nama_titik', 'lokasi_id'];

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_id');
    }

    public function lokasies()
    {
        return $this->belongsToMany(Lokasi::class, 'tbl_titik_pantau_lokasi', 'titik_pantau_id', 'lokasi_id');
    }

    public function parameters()
    {
        return $this->belongsToMany(ParameterSuhu::class, 'tbl_setting_unit_suhu', 'titik_pantau_id', 'parameter_suhu_id');
    }

    public function settings()
    {
        return $this->hasMany(SettingUnitSuhu::class, 'titik_pantau_id');
    }

    public function logMonitorings()
    {
        return $this->hasMany(LogMonitoring::class, 'titik_pantau_id');
    }

    // Mendapatkan semua ID unit yang berhak mengakses form ini (berdasarkan lokasi yang ditugaskan)
    public function getAccessibleUnitIds()
    {
        $lokasiIds = $this->lokasies()->pluck('tbl_master_lokasi.id');
        return \Illuminate\Support\Facades\DB::table('tbl_lokasi_unit')
            ->whereIn('lokasi_id', $lokasiIds)
            ->distinct()
            ->pluck('unit_id')
            ->toArray();
    }
}
