<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TitikPantau;
use App\Models\Unit;

class LokasiController extends Controller
{
    public function index()
    {
        $data = TitikPantau::with(['lokasies'])->orderBy('id', 'asc')->paginate(10);
        $lokasies = \App\Models\Lokasi::orderBy('nama_lokasi', 'asc')->get();
        return view('menu.master-data.lokasi', compact('data', 'lokasies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_titik'  => 'required|string|max:255',
            'lokasi_ids'   => 'required|array|min:1',
            'lokasi_ids.*' => 'integer|exists:tbl_master_lokasi,id',
        ]);

        // Store first lokasi_id on model for backward compatibility
        $lokasi = TitikPantau::create([
            'nama_titik' => $request->nama_titik,
            'lokasi_id'  => $request->lokasi_ids[0],
            'unit_id'    => 1, // Set to 1 as default to prevent not-null violation
        ]);

        // Sync all selected locations to pivot tables
        $lokasi->lokasies()->sync($request->lokasi_ids);

        return redirect()->back()->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_titik'   => 'required|string|max:255',
            'lokasi_ids'   => 'required|array|min:1',
            'lokasi_ids.*' => 'integer|exists:tbl_master_lokasi,id',
        ]);

        $lokasi = TitikPantau::findOrFail($id);
        $lokasi->update([
            'nama_titik' => $request->nama_titik,
            'lokasi_id'  => $request->lokasi_ids[0],
        ]);

        // Sync all selected locations to pivot tables
        $lokasi->lokasies()->sync($request->lokasi_ids);

        return redirect()->back()->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $lokasi = TitikPantau::findOrFail($id);
        $lokasi->lokasies()->detach(); // Clean up lokasi pivot data
        $lokasi->delete();

        return redirect()->back()->with('success', 'Lokasi berhasil dihapus.');
    }
}
