<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Menu;
use Illuminate\Support\Facades\DB;

class HakAksesController extends Controller
{
    public function index(Request $request)
    {
        // Automatically sync menus from the Source of Truth (Menu.php)
        Menu::syncSystemMenus();

        $roles = Role::all();
        $menus = Menu::all();

        $selectedRoleId = $request->role_id;
        if (!$selectedRoleId) {
            $selectedRole = Role::find(1) ?? Role::first();
            $selectedRoleId = $selectedRole?->id;
        } else {
            $selectedRole = Role::find($selectedRoleId);
        }

        $assignedMenuIds = [];
        if ($selectedRoleId) {
            $assignedMenuIds = DB::table('tbl_role_menu')
                ->where('role_id', $selectedRoleId)
                ->pluck('menu_id')
                ->toArray();
        }

        return view('menu.hak-akses.index', compact('roles', 'menus', 'selectedRole', 'assignedMenuIds'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'role_id' => 'required|exists:tbl_roles,id',
            'menus' => 'array',
            'menus.*' => 'exists:tbl_menus,id'
        ]);

        // Manual Sync logic using DB
        DB::table('tbl_role_menu')->where('role_id', $request->role_id)->delete();

        if ($request->has('menus')) {
            $data = [];
            foreach ($request->menus as $menu_id) {
                $data[] = [
                    'role_id' => $request->role_id,
                    'menu_id' => $menu_id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            DB::table('tbl_role_menu')->insert($data);
        }

        return back()->with('success', 'Hak akses berhasil diperbarui.');
    }
}
