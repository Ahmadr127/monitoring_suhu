<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $query = Role::query();

        // Search logic
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'ILIKE', "%{$search}%")
                  ->orWhere('deskripsi', 'ILIKE', "%{$search}%");
            });
        }

        $roles_paged = $query->orderBy('id', 'asc')->paginate(10)->withQueryString();
        $roles_all = Role::all(); // for other uses if any
        
        $total_role = Role::count();
        $role_terpakai = Role::has('users')->count();
        $role_kosong = Role::doesntHave('users')->count();

        if ($request->ajax()) {
            return view('menu.manajemen-role.index', [
                'roles' => $roles_paged,
                'total_role' => $total_role,
                'role_terpakai' => $role_terpakai,
                'role_kosong' => $role_kosong
            ])->fragment('role-table');
        }

        return view('menu.manajemen-role.index', [
            'roles' => $roles_paged,
            'total_role' => $total_role,
            'role_terpakai' => $role_terpakai,
            'role_kosong' => $role_kosong
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        Role::create([
            'name' => $request->name,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('manajemen-role.index')->with('success', 'Role berhasil ditambahkan.');
    }

    public function update(Request $request, Role $manajemen_role)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $manajemen_role->update([
            'name' => $request->name,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('manajemen-role.index')->with('success', 'Role berhasil diperbarui.');
    }

    public function destroy(Role $manajemen_role)
    {
        $manajemen_role->delete();
        return redirect()->route('manajemen-role.index')->with('success', 'Role berhasil dihapus.');
    }
}
