<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ParameterSuhu;

class JenisSuhuController extends Controller
{
    public function index()
    {
        $parameters = ParameterSuhu::orderBy('id', 'asc')->paginate(10);
        $satuans = \App\Models\Satuan::orderBy('nama_satuan', 'asc')->get();
        return view('menu.master-data.jenis-suhu', compact('parameters', 'satuans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'satuan' => 'nullable|string|max:50',
            'standar_min' => 'nullable|numeric',
            'standar_max' => 'nullable|numeric|gte:standar_min',
        ]);

        ParameterSuhu::create($request->all());

        return back()->with('success', 'Data jenis suhu berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'satuan' => 'nullable|string|max:50',
            'standar_min' => 'nullable|numeric',
            'standar_max' => 'nullable|numeric|gte:standar_min',
        ]);
        $param = ParameterSuhu::findOrFail($id);
        $param->update($request->all());

        return back()->with('success', 'Data jenis suhu berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $param = ParameterSuhu::findOrFail($id);
        
        // Prevent deletion if it's already used in logs or settings
        if ($param->settings()->count() > 0 || $param->details()->count() > 0) {
            return back()->with('error', 'Gagal dihapus! Jenis suhu ini sedang digunakan di pengaturan atau log data suhu.');
        }

        $param->delete();
        return back()->with('success', 'Data jenis suhu berhasil dihapus.');
    }
}
