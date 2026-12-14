<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'tbl_menus';
    protected $fillable = ['id', 'name', 'route', 'icon', 'type', 'group'];

    /**
     * Centralized Source of Truth for System Menus.
     * To add or change a menu, simply update this array.
     */
    public static function getSystemMenus()
    {
        return [
            ['id' => 1, 'name' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'ni ni-tv-2 text-primary', 'type' => 'link', 'group' => 'Main'],
            ['id' => 2, 'name' => 'Data Suhu', 'route' => 'data-suhu.index', 'icon' => 'ni ni-bullet-list-67 text-primary', 'type' => 'link', 'group' => 'Main'],
            
            ['id' => 3, 'name' => 'Master Data', 'route' => null, 'icon' => 'ni ni-archive-2 text-primary', 'type' => 'parent', 'group' => 'Management Data'],
            ['id' => 11, 'name' => 'Master Satuan', 'route' => 'master-data.satuan', 'icon' => null, 'type' => 'child', 'group' => 'Management Data'],
            ['id' => 13, 'name' => 'Master Lokasi', 'route' => 'master-data.master-lokasi', 'icon' => null, 'type' => 'child', 'group' => 'Management Data'],
            ['id' => 8, 'name' => 'Master Suhu', 'route' => 'master-data.jenis-suhu', 'icon' => null, 'type' => 'child', 'group' => 'Management Data'],
            ['id' => 12, 'name' => 'Master Form', 'route' => 'master-data.lokasi', 'icon' => null, 'type' => 'child', 'group' => 'Management Data'],
            
            ['id' => 4, 'name' => 'Hak Akses', 'route' => 'hak-akses.index', 'icon' => 'ni ni-key-25 text-primary', 'type' => 'link', 'group' => 'Settings'],
            ['id' => 10, 'name' => 'Penugasan Suhu', 'route' => 'master-data.pengaturan-suhu', 'icon' => 'ni ni-settings-gear-65 text-primary', 'type' => 'link', 'group' => 'Settings'],
            ['id' => 5, 'name' => 'Manajemen User', 'route' => 'manajemen-user.index', 'icon' => 'ni ni-circle-08 text-primary', 'type' => 'link', 'group' => 'Settings'],
            ['id' => 6, 'name' => 'Manajemen Unit', 'route' => 'manajemen-unit.index', 'icon' => 'ni ni-building text-primary', 'type' => 'link', 'group' => 'Settings'],
            ['id' => 7, 'name' => 'Manajemen Role', 'route' => 'manajemen-role.index', 'icon' => 'ni ni-badge text-primary', 'type' => 'link', 'group' => 'Settings'],
        ];
    }

    /**
     * Automatically sync the database table with the system menu array.
     */
    public static function syncSystemMenus()
    {
        $menus = self::getSystemMenus();
        foreach ($menus as $m) {
            \DB::table('tbl_menus')->updateOrInsert(['id' => $m['id']], $m);
        }
        
        // Remove old menus that are no longer in the code-defined list
        $allIds = collect($menus)->pluck('id')->toArray();
        self::whereNotIn('id', $allIds)->delete();
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'tbl_role_menu', 'menu_id', 'role_id');
    }
}
