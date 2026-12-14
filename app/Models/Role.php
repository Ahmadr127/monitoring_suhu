<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $table = 'tbl_roles';
    protected $fillable = ['name', 'deskripsi'];

    public function menus()
    {
        return $this->belongsToMany(Menu::class, 'tbl_role_menu', 'role_id', 'menu_id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'role_id');
    }
}
