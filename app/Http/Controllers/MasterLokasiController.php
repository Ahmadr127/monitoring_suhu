<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MasterLokasiController extends Controller
{
    public function index()
    {
        // Load relationships (units)
        $lokasies = Lokasi::with('units')->orderBy('id', 'asc')->paginate(10);
        $units = \App\Models\Unit::orderBy('nama', 'asc')->get();
        return view('menu.master-data.master-lokasi', compact('lokasies', 'units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lokasi' => 'required|string|max:100|unique:tbl_master_lokasi,nama_lokasi',
            'units'   => 'nullable|array',
            'units.*' => 'exists:tbl_unit,id'
        ]);

        $lokasi = Lokasi::create([
            'nama_lokasi' => $request->nama_lokasi,
            'deskripsi'   => $request->deskripsi
        ]);

        if ($request->has('units')) {
            $lokasi->units()->sync($request->units);
        }

        return redirect()->route('master-data.master-lokasi')->with('success', 'Master Lokasi berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $lokasi = Lokasi::findOrFail($id);

        $request->validate([
            'nama_lokasi' => 'required|string|max:100|unique:tbl_master_lokasi,nama_lokasi,' . $id,
            'units'   => 'nullable|array',
            'units.*' => 'exists:tbl_unit,id'
        ]);

        $lokasi->update([
            'nama_lokasi' => $request->nama_lokasi,
            'deskripsi'   => $request->deskripsi
        ]);

        if ($request->has('units')) {
            $lokasi->units()->sync($request->units);
        }

        return redirect()->route('master-data.master-lokasi')->with('success', 'Master Lokasi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $lokasi = Lokasi::findOrFail($id);

        try {
            DB::beginTransaction();
            $lokasi->units()->detach();
            $lokasi->delete();
            DB::commit();
            return redirect()->route('master-data.master-lokasi')->with('success', 'Master Lokasi berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('master-data.master-lokasi')->with('error', 'Gagal menghapus! Lokasi mungkin sedang digunakan oleh Titik Pantau.');
        }
    }
}
