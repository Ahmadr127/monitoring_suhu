<?php

namespace App\Http\Controllers;

use App\Models\Satuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SatuanController extends Controller
{
    public function index()
    {
        $satuans = Satuan::orderBy('id')->paginate(10);
        return view('menu.master-data.satuan', compact('satuans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_satuan' => 'required|string|max:50|unique:tbl_satuans,nama_satuan'
        ]);

        Satuan::create([
            'nama_satuan' => $request->nama_satuan
        ]);

        return redirect()->route('master-data.satuan')->with('success', 'Master Satuan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $satuan = Satuan::findOrFail($id);

        $request->validate([
            'nama_satuan' => 'required|string|max:50|unique:tbl_satuans,nama_satuan,' . $id
        ]);

        $satuan->update([
            'nama_satuan' => $request->nama_satuan
        ]);

        return redirect()->route('master-data.satuan')->with('success', 'Master Satuan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $satuan = Satuan::findOrFail($id);

        try {
            DB::beginTransaction();
            // Just delete the unit of measurement
            $satuan->delete();
            DB::commit();
            return redirect()->route('master-data.satuan')->with('success', 'Master Satuan berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('master-data.satuan')->with('error', 'Gagal menghapus! Satuan mungkin sedang digunakan oleh Master Suhu.');
        }
    }
}
