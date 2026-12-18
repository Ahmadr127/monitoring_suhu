<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Never run against the live SIMS database.
    expect(DB::connection()->getDatabaseName())->not->toBe('monitoring_suhu');

    $now = now();
    DB::table('tbl_roles')->insert([
        ['id' => 1, 'name' => 'Administrator', 'slug' => 'administrator', 'created_at' => $now, 'updated_at' => $now],
        ['id' => 14, 'name' => 'Staff', 'slug' => 'staff', 'created_at' => $now, 'updated_at' => $now],
        ['id' => 20, 'name' => 'NoAccess', 'slug' => 'no-access', 'created_at' => $now, 'updated_at' => $now],
    ]);
    DB::table('tbl_menus')->insert(['id' => 2, 'name' => 'Data Suhu', 'route' => 'data-suhu.index', 'created_at' => $now, 'updated_at' => $now]);
    DB::table('tbl_role_menu')->insert(['role_id' => 14, 'menu_id' => 2]);
    DB::table('tbl_unit')->insert([
        ['id' => 26, 'nama' => 'IT', 'slug' => 'it', 'created_at' => $now, 'updated_at' => $now],
        ['id' => 6, 'nama' => 'Gizi', 'slug' => 'gizi', 'created_at' => $now, 'updated_at' => $now],
    ]);
    DB::table('tbl_titik_pantau')->insert(['id' => 1, 'unit_id' => 26, 'nama_titik' => 'Pemantauan Suhu Ruangan dan Kelembapan', 'created_at' => $now, 'updated_at' => $now]);
    DB::table('tbl_master_lokasi')->insert([
        ['id' => 48, 'nama_lokasi' => 'Server IT', 'created_at' => $now, 'updated_at' => $now],
        ['id' => 15, 'nama_lokasi' => 'Gizi', 'created_at' => $now, 'updated_at' => $now],
    ]);
    DB::table('tbl_lokasi_unit')->insert([
        ['lokasi_id' => 48, 'unit_id' => 26],
        ['lokasi_id' => 15, 'unit_id' => 6],
    ]);
    DB::table('tbl_titik_pantau_lokasi')->insert([
        ['titik_pantau_id' => 1, 'lokasi_id' => 48],
        ['titik_pantau_id' => 1, 'lokasi_id' => 15],
    ]);
    DB::table('tbl_parameter_suhu')->insert([
        ['id' => 1, 'nama' => 'Suhu Ruangan', 'created_at' => $now, 'updated_at' => $now],
        ['id' => 2, 'nama' => 'Kelembapan', 'created_at' => $now, 'updated_at' => $now],
        ['id' => 3, 'nama' => 'Suhu Kulkas', 'created_at' => $now, 'updated_at' => $now],
    ]);
    DB::table('tbl_setting_unit_suhu')->insert([
        ['titik_pantau_id' => 1, 'parameter_suhu_id' => 1],
        ['titik_pantau_id' => 1, 'parameter_suhu_id' => 2],
    ]);

    $this->device = User::create([
        'name' => 'ESP Server IT', 'username' => 'esp-server-it', 'email' => 'esp-server-it@device.local',
        'password' => 'secret123', 'role_id' => 14, 'unit_id' => 26, 'status_user' => 'aktif',
    ]);
});

function payload(array $overrides = []): array
{
    return array_merge([
        'tanggal' => now('Asia/Jakarta')->toDateString(),
        'waktu' => 'pagi',
        'titik_pantau_id' => 1,
        'lokasi_id' => 48,
        'readings' => [
            ['parameter_suhu_id' => 1, 'nilai' => 22.4],
            ['parameter_suhu_id' => 2, 'nilai' => 55.1],
        ],
    ], $overrides);
}

function loginToken($test, string $username = 'esp-server-it', string $password = 'secret123'): string
{
    return $test->postJson('/api/login', ['username' => $username, 'password' => $password, 'device_name' => 'esp32-01'])
        ->assertOk()->json('token');
}

it('logs in and returns a bearer token', function () {
    $this->postJson('/api/login', ['username' => 'esp-server-it', 'password' => 'secret123', 'device_name' => 'esp32-01'])
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('token_type', 'Bearer')
        ->assertJsonStructure(['token', 'expires_at', 'user' => ['id', 'username', 'unit_id']]);
});

it('keeps only one token per device name', function () {
    loginToken($this);
    loginToken($this);
    expect($this->device->tokens()->count())->toBe(1);
});

it('rejects a wrong password with 401 json', function () {
    $this->post('/api/login', ['username' => 'esp-server-it', 'password' => 'nope1'])
        ->assertStatus(401)->assertJsonPath('success', false);
});

it('rejects a pending account with 403', function () {
    $this->device->update(['status_user' => 'pending']);
    $this->postJson('/api/login', ['username' => 'esp-server-it', 'password' => 'secret123'])->assertStatus(403);
});

it('rejects a role without data-suhu access with 403', function () {
    $this->device->update(['role_id' => 20]);
    $this->postJson('/api/login', ['username' => 'esp-server-it', 'password' => 'secret123'])->assertStatus(403);
});

it('returns 401 json without a token, even with no Accept header', function () {
    $this->post('/api/data-suhu', payload())->assertStatus(401)->assertJson(['message' => 'Unauthenticated.']);
});

it('stores pagi readings, then sore, without touching the other slot', function () {
    $token = loginToken($this);
    $auth = ['Authorization' => "Bearer $token"];

    $this->postJson('/api/data-suhu', payload(), $auth)
        ->assertOk()->assertJsonPath('success', true)->assertJsonPath('data.unit_id', 26);
    $this->postJson('/api/data-suhu', payload(['waktu' => 'sore', 'readings' => [['parameter_suhu_id' => 1, 'nilai' => 24]]]), $auth)
        ->assertOk();

    expect(DB::table('tbl_log_monitoring')->count())->toBe(2);
    $pagi = DB::table('tbl_log_monitoring')->where('waktu', 'pagi')->first();
    expect(DB::table('tbl_detail_monitoring')->where('log_monitoring_id', $pagi->id)->count())->toBe(2);
});

it('updates the same slot instead of duplicating it', function () {
    $auth = ['Authorization' => 'Bearer ' . loginToken($this)];
    $this->postJson('/api/data-suhu', payload(), $auth)->assertOk();
    $this->postJson('/api/data-suhu', payload(['readings' => [['parameter_suhu_id' => 1, 'nilai' => 23.9]]]), $auth)->assertOk();

    expect(DB::table('tbl_log_monitoring')->count())->toBe(1);
    expect((float) DB::table('tbl_detail_monitoring')->where('parameter_suhu_id', 1)->value('nilai'))->toBe(23.9);
    expect(DB::table('tbl_detail_monitoring')->count())->toBe(2);
});

it('defaults tanggal to today in Asia/Jakarta', function () {
    $auth = ['Authorization' => 'Bearer ' . loginToken($this)];
    $p = payload();
    unset($p['tanggal']);
    $this->postJson('/api/data-suhu', $p, $auth)->assertOk()
        ->assertJsonPath('data.tanggal', now('Asia/Jakarta')->toDateString());
});

it('validates input with 422', function (array $overrides, string $field) {
    $auth = ['Authorization' => 'Bearer ' . loginToken($this)];
    $this->postJson('/api/data-suhu', payload($overrides), $auth)->assertStatus(422)->assertJsonValidationErrors($field);
})->with([
    'bad waktu' => [['waktu' => 'malam'], 'waktu'],
    'future date' => [['tanggal' => now('Asia/Jakarta')->addDays(2)->toDateString()], 'tanggal'],
    'no readings' => [['readings' => []], 'readings'],
    'non-numeric' => [['readings' => [['parameter_suhu_id' => 1, 'nilai' => 'abc']]], 'readings.0.nilai'],
    'param not in form' => [['readings' => [['parameter_suhu_id' => 3, 'nilai' => 4]]], 'readings.0.parameter_suhu_id'],
    'unknown lokasi' => [['lokasi_id' => 999], 'lokasi_id'],
]);

it('blocks writing to another unit location with 403', function () {
    $auth = ['Authorization' => 'Bearer ' . loginToken($this)];
    $this->postJson('/api/data-suhu', payload(['lokasi_id' => 15]), $auth)->assertStatus(403);
    expect(DB::table('tbl_log_monitoring')->count())->toBe(0);
});

it('rejects a token after the account is deactivated', function () {
    $auth = ['Authorization' => 'Bearer ' . loginToken($this)];
    $this->device->update(['status_user' => 'pending']);
    $this->postJson('/api/data-suhu', payload(), $auth)->assertStatus(403);
});

it('revokes the token on logout', function () {
    $token = loginToken($this);
    $this->postJson('/api/logout', [], ['Authorization' => "Bearer $token"])->assertOk();
    expect($this->device->tokens()->count())->toBe(0);
});
