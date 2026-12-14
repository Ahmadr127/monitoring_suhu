<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Unit;
use App\Models\ParameterSuhu;
use App\Models\SettingUnitSuhu;

class SettingUnitSuhuController extends Controller
{
    public function index(Request $request)
    {
        $titikPantaus = \App\Models\TitikPantau::with('lokasies.units')->get();
        $parameters = ParameterSuhu::all();
        $selectedTitikId = $request->input('titik_pantau_id', $titikPantaus->first()->id ?? null);
        
        $assignedParameters = [];
        if ($selectedTitikId) {
            $assignedParameters = SettingUnitSuhu::where('titik_pantau_id', $selectedTitikId)
                                                 ->pluck('parameter_suhu_id')
                                                 ->toArray();
        }

        return view('menu.master-data.pengaturan-suhu.index', compact('titikPantaus', 'parameters', 'selectedTitikId', 'assignedParameters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titik_pantau_id' => 'required|exists:tbl_titik_pantau,id',
            'parameters' => 'array',
            'parameters.*' => 'exists:tbl_parameter_suhu,id'
        ]);

        $titik_pantau_id = $request->input('titik_pantau_id');
        $parameters = $request->input('parameters', []);

        // Delete existing Settings for the selected location
        SettingUnitSuhu::where('titik_pantau_id', $titik_pantau_id)->delete();

        // Insert new selected parameters
        $data = [];
        foreach ($parameters as $param_id) {
            $data[] = [
                'titik_pantau_id' => $titik_pantau_id,
                'parameter_suhu_id' => $param_id,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (!empty($data)) {
            SettingUnitSuhu::insert($data);
        }

        return redirect()->route('master-data.pengaturan-suhu', ['titik_pantau_id' => $titik_pantau_id])
            ->with('success', 'Pengaturan suhu berhasil disimpan.');
    }
}
