<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\Unit;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::select('users.*', 'tbl_roles.name as role_name', 'tbl_unit.nama as unit_nama')
            ->leftJoin('tbl_roles', 'users.role_id', '=', 'tbl_roles.id')
            ->leftJoin('tbl_unit', 'users.unit_id', '=', 'tbl_unit.id');

        // Search logic
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('users.nama_lengkap', 'ILIKE', "%{$search}%")
                  ->orWhere('users.nip', 'ILIKE', "%{$search}%")
                  ->orWhere('users.username', 'ILIKE', "%{$search}%")
                  ->orWhere('users.email', 'ILIKE', "%{$search}%")
                  ->orWhere('tbl_roles.name', 'ILIKE', "%{$search}%")
                  ->orWhere('tbl_unit.nama', 'ILIKE', "%{$search}%");
            });
        }

        // Filter unit logic
        if ($request->filled('unit_filter')) {
            $query->where('users.unit_id', $request->unit_filter);
        }

        $users = $query->orderBy('users.id', 'asc')->paginate(10)->withQueryString();
            
        $roles = Role::all();
        $units = Unit::all();
        
        $total_user = User::count();
        $user_aktif = User::where('status_user', 'aktif')->count();
        $user_nonaktif = User::where('status_user', '!=', 'aktif')->count();

        if ($request->ajax()) {
            return view('menu.manajemen-user.index', compact('users', 'roles', 'units', 'total_user', 'user_aktif', 'user_nonaktif'))->fragment('user-table');
        }

        return view('menu.manajemen-user.index', compact('users', 'roles', 'units', 'total_user', 'user_aktif', 'user_nonaktif'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nip' => 'nullable|string|unique:users',
            'username' => 'required|string|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role_id' => 'required|exists:tbl_roles,id',
            'unit_id' => 'required|exists:tbl_unit,id',
            'profesi' => 'nullable|string',
            'atasan_langsung' => 'nullable|string',
            'status_user' => 'required|in:aktif,pending',
        ]);

        User::create([
            'name' => $request->nama_lengkap,
            'nama_lengkap' => $request->nama_lengkap,
            'nip' => $request->nip,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'unit_id' => $request->unit_id,
            'profesi' => $request->profesi,
            'atasan_langsung' => $request->atasan_langsung,
            'status_user' => $request->status_user,
        ]);

        return redirect()->route('manajemen-user.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function update(Request $request, User $manajemen_user)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nip' => ['nullable', 'string', Rule::unique('users')->ignore($manajemen_user->id)],
            'username' => ['required', 'string', Rule::unique('users')->ignore($manajemen_user->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($manajemen_user->id)],
            'role_id' => 'required|exists:tbl_roles,id',
            'unit_id' => 'required|exists:tbl_unit,id',
            'profesi' => 'nullable|string',
            'atasan_langsung' => 'nullable|string',
            'status_user' => 'required|in:aktif,pending',
        ]);

        $data = [
            'name' => $request->nama_lengkap,
            'nama_lengkap' => $request->nama_lengkap,
            'nip' => $request->nip,
            'username' => $request->username,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'unit_id' => $request->unit_id,
            'profesi' => $request->profesi,
            'atasan_langsung' => $request->atasan_langsung,
            'status_user' => $request->status_user,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $manajemen_user->update($data);

        return redirect()->route('manajemen-user.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $manajemen_user)
    {
        $manajemen_user->delete();
        return redirect()->route('manajemen-user.index')->with('success', 'User berhasil dihapus.');
    }
}
