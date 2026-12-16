<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DetailMonitoring;
use App\Models\LogMonitoring;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Stateless API for sensor devices (ESP32).
 *
 * Each device logs in with its own SIMS user account and gets a Bearer
 * token, so every reading is traceable to one device account.
 */
class DeviceApiController extends Controller
{
    /** Roles that may write to any location (same list as DataSuhuController). */
    private const GLOBAL_ROLES = [1, 5, 6];

    /** Menu route that grants access to temperature data entry. */
    private const MENU_KEY = 'data-suhu.index';

    /** Token lifetime in days. The device logs in again when it gets 401. */
    private const TOKEN_DAYS = 30;

    private const TIMEZONE = 'Asia/Jakarta';

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'device_name' => 'nullable|string|max:100',
        ]);

        $user = User::where('username', $data['username'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json(['success' => false, 'message' => 'Username atau password salah.'], 401);
        }

        if ($user->status_user !== 'aktif') {
            return response()->json(['success' => false, 'message' => 'Akun belum aktif.'], 403);
        }

        if (!$this->hasDataSuhuAccess($user)) {
            return response()->json(['success' => false, 'message' => 'Role akun tidak punya akses Data Suhu.'], 403);
        }

        $deviceName = $data['device_name'] ?? 'device';

        // One live token per device name: a new login replaces the old token.
        $user->tokens()->where('name', $deviceName)->delete();

        $expiresAt = now()->addDays(self::TOKEN_DAYS);
        $token = $user->createToken($deviceName, ['data-suhu:write'], $expiresAt);

        return response()->json([
            'success' => true,
            'token' => $token->plainTextToken,
            'token_type' => 'Bearer',
            'expires_at' => $expiresAt->toIso8601String(),
            'user' => [
                'id' => $user->id,
                'username' => $user->username,
                'unit_id' => $user->unit_id,
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['success' => true, 'message' => 'Token dihapus.']);
    }

    public function storeDataSuhu(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user->tokenCan('data-suhu:write')) {
            return response()->json(['success' => false, 'message' => 'Token tidak punya izin menulis data suhu.'], 403);
        }

        if ($user->status_user !== 'aktif' || !$this->hasDataSuhuAccess($user)) {
            return response()->json(['success' => false, 'message' => 'Akun tidak punya akses Data Suhu.'], 403);
        }

        $today = now(self::TIMEZONE)->toDateString();

        $data = $request->validate([
            'tanggal' => 'nullable|date_format:Y-m-d|before_or_equal:' . $today,
            'waktu' => 'required|in:pagi,sore',
            'titik_pantau_id' => 'required|integer|exists:tbl_titik_pantau,id',
            'lokasi_id' => 'required|integer|exists:tbl_master_lokasi,id',
            'unit_id' => 'nullable|integer|exists:tbl_unit,id',
            'readings' => 'required|array|min:1|max:20',
            'readings.*.parameter_suhu_id' => 'required|integer|distinct|exists:tbl_parameter_suhu,id',
            'readings.*.nilai' => 'required|numeric|between:-999999.99,999999.99',
        ]);

        $tanggal = $data['tanggal'] ?? $today;
        $titikId = (int) $data['titik_pantau_id'];
        $lokasiId = (int) $data['lokasi_id'];

        // The location must belong to this form (titik pantau).
        $lokasiInTitik = DB::table('tbl_titik_pantau_lokasi')
            ->where('titik_pantau_id', $titikId)
            ->where('lokasi_id', $lokasiId)
            ->exists();
        if (!$lokasiInTitik) {
            return $this->unprocessable('lokasi_id', 'Lokasi tidak terdaftar pada titik pantau ini.');
        }

        // Every parameter must be configured for this form.
        $allowedParams = DB::table('tbl_setting_unit_suhu')
            ->where('titik_pantau_id', $titikId)
            ->pluck('parameter_suhu_id')
            ->map(fn ($id) => (int) $id)
            ->all();
        foreach ($data['readings'] as $i => $reading) {
            if (!in_array((int) $reading['parameter_suhu_id'], $allowedParams, true)) {
                return $this->unprocessable(
                    "readings.$i.parameter_suhu_id",
                    'Parameter tidak diatur untuk titik pantau ini.'
                );
            }
        }

        $isGlobal = in_array((int) $user->role_id, self::GLOBAL_ROLES, true);
        $lokasiUnitId = DB::table('tbl_lokasi_unit')->where('lokasi_id', $lokasiId)->value('unit_id');

        // A non-global device account may only write to locations of its own unit.
        if (!$isGlobal) {
            $ownsLokasi = DB::table('tbl_lokasi_unit')
                ->where('lokasi_id', $lokasiId)
                ->where('unit_id', $user->unit_id)
                ->exists();
            if (!$ownsLokasi) {
                return response()->json(['success' => false, 'message' => 'Lokasi bukan milik unit akun ini.'], 403);
            }
        }

        // Same unit resolution as DataSuhuController::storeInline.
        $unitId = $data['unit_id'] ?? null;
        if ($isGlobal || !$unitId) {
            $unitId = $lokasiUnitId ?: ($unitId ?: $user->unit_id);
        }

        try {
            $result = DB::transaction(function () use ($unitId, $titikId, $lokasiId, $tanggal, $data) {
                $log = LogMonitoring::firstOrCreate([
                    'unit_id' => $unitId,
                    'titik_pantau_id' => $titikId,
                    'lokasi_id' => $lokasiId,
                    'tanggal' => $tanggal,
                    'waktu' => $data['waktu'],
                ]);

                $saved = [];
                foreach ($data['readings'] as $reading) {
                    DetailMonitoring::updateOrCreate(
                        ['log_monitoring_id' => $log->id, 'parameter_suhu_id' => $reading['parameter_suhu_id']],
                        ['nilai' => $reading['nilai']]
                    );
                    $saved[] = [
                        'parameter_suhu_id' => (int) $reading['parameter_suhu_id'],
                        'nilai' => (float) $reading['nilai'],
                    ];
                }

                return ['log' => $log, 'saved' => $saved];
            });
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['success' => false, 'message' => 'Gagal menyimpan data.'], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data suhu berhasil disimpan.',
            'data' => [
                'log_monitoring_id' => $result['log']->id,
                'tanggal' => $tanggal,
                'waktu' => $data['waktu'],
                'unit_id' => $unitId,
                'readings' => $result['saved'],
            ],
        ]);
    }

    /** Same rule as the check.role middleware for menu data-suhu.index. */
    private function hasDataSuhuAccess(User $user): bool
    {
        if ((int) $user->role_id === 1) {
            return true;
        }

        return DB::table('tbl_role_menu')
            ->join('tbl_menus', 'tbl_menus.id', '=', 'tbl_role_menu.menu_id')
            ->where('tbl_role_menu.role_id', $user->role_id)
            ->where('tbl_menus.route', self::MENU_KEY)
            ->exists();
    }

    private function unprocessable(string $field, string $message): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'errors' => [$field => [$message]],
        ], 422);
    }
}
