<?php

namespace App\Http\Middleware;

use App\Models\Menu;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRoleAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $menuKey
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ?string $menuKey = null)
    {
        $user = Auth::user();

        // biarkan auth middleware handle jika belum login
        if (!$user) {
            return $next($request);
        }

        // super admin bebas akses (assuming id = 1)
        if ($user->role_id == 1) {
            return $next($request);
        }

        // jika menuKey kosong, akses diizinkan
        if (!$menuKey) {
            return $next($request);
        }

        // cek di relasi tbl_role_menu karena monitoring-suhu punya skema relasi Menu() (Many-to-Many)
        // Di Simmutu menggunakan tbl_hak_akses langsung. Kita akan sesuaikan ke skema Menu proyek ini.
        $hasAccess = \DB::table('tbl_role_menu')
            ->join('tbl_menus', 'tbl_menus.id', '=', 'tbl_role_menu.menu_id')
            ->where('tbl_role_menu.role_id', $user->role_id)
            ->where('tbl_menus.route', $menuKey) // Menggunakan field route dari skema proyek ini sebagai pendeteksi menuKey
            ->exists();

        if (!$hasAccess) {
            return response()->view('errors.unauthorized', [], 403);
            // Wait, we need to create the unauthorized error view too later. Let's just abort for now to be safe, or redirect to dashboard with an error.
            // Simmutu uses: return redirect()->route('unauthorized');
            // We will define unauthorized route in web.php later.
        }

        return $next($request);
    }
}
