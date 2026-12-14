<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Unit;
use Illuminate\Validation\Rule;

class UnitController extends Controller
{
    public function index(Request $request)
    {
        $query = Unit::query();

        // Search logic
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'ILIKE', "%{$search}%")
                  ->orWhere('deskripsi', 'ILIKE', "%{$search}%");
            });
        }

        $units = $query->orderBy('id', 'asc')->paginate(10)->withQueryString();
        
        $total_unit = Unit::count();
        $unit_terpakai = Unit::has('users')->count();
        $unit_kosong = Unit::doesntHave('users')->count();

        if ($request->ajax()) {
            return view('menu.manajemen-unit.index', compact('units', 'total_unit', 'unit_terpakai', 'unit_kosong'))->fragment('unit-table');
        }

        return view('menu.manajemen-unit.index', compact('units', 'total_unit', 'unit_terpakai', 'unit_kosong'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        Unit::create([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('manajemen-unit.index')->with('success', 'Unit berhasil ditambahkan.');
    }

    public function update(Request $request, Unit $manajemen_unit)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $manajemen_unit->update([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('manajemen-unit.index')->with('success', 'Unit berhasil diperbarui.');
    }

    public function destroy(Unit $manajemen_unit)
    {
        $manajemen_unit->delete();
        return redirect()->route('manajemen-unit.index')->with('success', 'Unit berhasil dihapus.');
    }
}
