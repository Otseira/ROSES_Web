<?php

namespace Tests\Feature;

use App\Models\LogLembur;
use App\Models\MasterShift;
use App\Models\MasterUnitKerja;
use App\Models\PengambilanLembur;
use App\Models\PengaturanAplikasi;
use App\Models\PengaturanPayroll;
use App\Models\User;
use App\Services\PrivateMediaUrl;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\BuildsSqliteTestSchema;
use Tests\TestCase;

class AuthorizationSecurityTest extends TestCase
{
    use BuildsSqliteTestSchema;

    private MasterUnitKerja $unitA;
    private MasterUnitKerja $unitB;
    private User $stafA;
    private User $kepalaUnitA;
    private User $hrd;
    private User $direktur;
    private User $superadmin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Storage::fake('local');

        $this->buildSqliteSchema();

        $this->unitA = MasterUnitKerja::create([
            'nama_unit'    => 'IGD',
            'jenis_lembur' => 'ganti_jam',
        ]);

        $this->unitB = MasterUnitKerja::create([
            'nama_unit'    => 'Farmasi',
            'jenis_lembur' => 'dibayar',
        ]);

        PengaturanAplikasi::create([
            'nama_instansi' => 'RSKB Ropanasuri',
            'logo'          => 'logos/logo-rs.png',
            'latitude'      => '-0.947110',
            'longitude'     => '100.417180',
            'radius_meter'  => 100,
        ]);

        PengaturanPayroll::create([
            'potongan_terlambat_per_menit' => 1000,
            'uang_lembur_per_jam'          => 25000,
            'tanggal_cut_off_mulai'        => 24,
            'tanggal_cut_off_selesai'      => 23,
        ]);

        $this->stafA = $this->makeUser('staf_a', '10001', 'staf', $this->unitA->id, 120);
        $this->kepalaUnitA = $this->makeUser('ka_a', '10002', 'kepala_unit', $this->unitA->id);
        $this->hrd = $this->makeUser('hrd_1', '10003', 'hrd', $this->unitA->id);
        $this->direktur = $this->makeUser('dir_1', '10004', 'direktur', $this->unitA->id);
        $this->superadmin = $this->makeUser('sa_1', '00001', 'superadmin', null);
    }

    private function makeUser(
        string $username,
        string $nik,
        string $role,
        ?int $unitId,
        int $saldoAwal = 0
    ): User {
        return User::forceCreate([
            'name'                    => strtoupper($username),
            'username'                => $username,
            'nik'                     => $nik,
            'email'                   => "{$username}@ropanasuri.test",
            'unit_kerja_id'           => $unitId,
            'role'                    => $role,
            'password'                => Hash::make('Rahasia123'),
            'is_active'               => true,
            'saldo_awal_lembur_menit' => $saldoAwal,
        ]);
    }

    public function test_siro01_staf_is_blocked_from_management_api_and_web_routes(): void
    {
        Sanctum::actingAs($this->stafA);
        $this->getJson('/api/roster/unit?bulan=11&tahun=2026')->assertStatus(403);
        $this->postJson('/api/roster/bulk-store', ['roster_data' => []])->assertStatus(403);
        $this->getJson('/api/laporan/rekap-bulanan?bulan=11&tahun=2026')->assertStatus(403);
        $this->getJson('/api/jadwal-dinas?bulan=11&tahun=2026')->assertOk();

        $this->actingAs($this->stafA);
        foreach ([
            '/dashboard',
            '/roster',
            '/monitoring',
            '/laporan-payroll',
            '/laporan-payroll/excel',
            '/laporan-payroll/pdf',
            '/master-pegawai',
            '/master-shift',
        ] as $route) {
            $this->get($route)->assertRedirect(route('app.index'));
        }

        $this->postJson('/roster/bulk-store', ['roster' => []])->assertStatus(403);
        $this->get('/app')->assertOk();
    }

    public function test_siro01_management_roles_retain_scoped_access(): void
    {
        Sanctum::actingAs($this->kepalaUnitA);
        $this->getJson('/api/roster/unit?bulan=11&tahun=2026')->assertOk();
        $this->getJson('/api/laporan/rekap-bulanan?bulan=11&tahun=2026')->assertOk();

        $this->actingAs($this->kepalaUnitA);
        $this->get('/roster')->assertOk();
        $this->get('/monitoring')->assertOk();
        $this->get('/laporan-payroll')->assertOk();
        $this->get('/master-pegawai')->assertStatus(403);
        $this->get('/master-shift')->assertStatus(403);

        foreach ([$this->hrd, $this->direktur, $this->superadmin] as $manager) {
            $this->actingAs($manager);
            $this->get('/master-pegawai')->assertOk();
            $this->get('/master-shift')->assertOk();
        }
    }

    public function test_siro02_profil_update_ignores_nik_and_blocks_html_in_name(): void
    {
        Sanctum::actingAs($this->stafA);

        $this->putJson('/api/profil', [
            'nik'      => '999999',
            'nama'     => "dr. Syafi'i, Sp.B(K)",
            'username' => 'staf_a',
        ])->assertOk()
            ->assertJsonPath('data.nik', '10001')
            ->assertJsonPath('data.nama', "dr. Syafi'i, Sp.B(K)");

        $this->assertEquals('10001', $this->stafA->fresh()->nik);

        $this->putJson('/api/profil', [
            'nama'     => '<script>alert(1)</script>',
            'username' => 'staf_a',
        ])->assertStatus(422);
    }

    public function test_siro_new01_app_login_escapes_old_input_safely(): void
    {
        $payload = "user');alert(1);//";

        $response = $this->from('/app/login')->post('/app/login', [
            'login'    => $payload,
            'password' => 'wrongpass',
        ]);

        $response->assertRedirect('/app/login');

        $html = $this->get('/app/login')->assertOk()->getContent();
        $this->assertStringNotContainsString("login: 'user'", $html);
        $this->assertStringContainsString('data-old-login="user&#039;);alert(1);//"', $html);
    }

    public function test_siro03_clock_in_validates_manual_shift_id_and_geofencing_is_fail_closed(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-26 07:10:00'));

        $otherUnitShift = MasterShift::create([
            'nama_shift'    => 'Shift Farmasi Pagi',
            'jam_masuk'     => '07:00:00',
            'jam_pulang'    => '14:00:00',
            'unit_kerja_id' => $this->unitB->id,
        ]);

        $offShift = MasterShift::create([
            'nama_shift'    => 'Libur / Off',
            'jam_masuk'     => '07:00:00',
            'jam_pulang'    => '14:00:00',
            'unit_kerja_id' => $this->unitA->id,
        ]);

        $nightShift = MasterShift::create([
            'nama_shift'    => 'Shift Malam',
            'jam_masuk'     => '21:00:00',
            'jam_pulang'    => '07:00:00',
            'unit_kerja_id' => $this->unitA->id,
        ]);

        Sanctum::actingAs($this->stafA);
        $photo = UploadedFile::fake()->image('selfie.jpg', 300, 300);

        $this->postJson('/api/absensi/masuk', [
            'latitude'  => -0.947110,
            'longitude' => 100.417180,
            'accuracy'  => 20,
            'foto'      => $photo,
            'shift_id'  => $otherUnitShift->id,
        ])->assertStatus(422);

        $this->postJson('/api/absensi/masuk', [
            'latitude'  => -0.947110,
            'longitude' => 100.417180,
            'accuracy'  => 20,
            'foto'      => $photo,
            'shift_id'  => $offShift->id,
        ])->assertStatus(422);

        $this->postJson('/api/absensi/masuk', [
            'latitude'  => -0.947110,
            'longitude' => 100.417180,
            'accuracy'  => 20,
            'foto'      => $photo,
            'shift_id'  => $nightShift->id,
        ])->assertStatus(422);

        // Fail-closed geofencing when hospital coordinates are empty
        PengaturanAplikasi::query()->update(['latitude' => '', 'longitude' => '']);

        $this->postJson('/api/absensi/masuk', [
            'latitude'  => -0.947110,
            'longitude' => 100.417180,
            'accuracy'  => 20,
            'foto'      => $photo,
        ])->assertStatus(503);

        $this->actingAs($this->stafA)
            ->postJson('/app/api/check-location', [
                'latitude'  => -0.947110,
                'longitude' => 100.417180,
                'accuracy'  => 20,
            ])->assertStatus(503);

        Carbon::setTestNow();
    }

    public function test_siro04_login_endpoints_are_rate_limited(): void
    {
        RateLimiter::clear('login');

        foreach ([
            ['url' => '/app/login', 'login' => 'ratelimit_app', 'ip' => '10.0.0.1'],
            ['url' => '/login', 'login' => 'ratelimit_web', 'ip' => '10.0.0.2'],
            ['url' => '/api/login', 'login' => 'ratelimit_api', 'ip' => '10.0.0.3'],
        ] as $case) {
            for ($i = 0; $i < 5; $i++) {
                $res = $this->withServerVariables(['REMOTE_ADDR' => $case['ip']])
                    ->post($case['url'], [
                        'login'    => $case['login'],
                        'password' => 'salah-password',
                    ]);
                $this->assertNotEquals(429, $res->getStatusCode(), "Unexpected 429 on attempt {$i} for {$case['url']}");
            }

            $blocked = $this->withServerVariables(['REMOTE_ADDR' => $case['ip']])
                ->post($case['url'], [
                    'login'    => $case['login'],
                    'password' => 'salah-password',
                ]);
            $blocked->assertStatus(429);
        }
    }

    public function test_siro05_and_new02_bank_jam_bounds_and_validation_tampering_prevention(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-11-26 10:00:00'));
        Sanctum::actingAs($this->stafA);

        // stafA has 120 minutes saldo; request 90 (Pending) succeeds
        $this->postJson('/api/lembur/ambil-jam', [
            'tanggal_dinas'    => '2026-11-27',
            'tipe_pengambilan' => 'pulang_dipercepat',
            'durasi_menit'     => 90,
            'keterangan'       => 'Ambil sesi 1',
        ])->assertOk();

        // Remaining is 30; requesting 60 must be rejected
        $this->postJson('/api/lembur/ambil-jam', [
            'tanggal_dinas'    => '2026-11-28',
            'tipe_pengambilan' => 'masuk_diperlambat',
            'durasi_menit'     => 60,
            'keterangan'       => 'Melebihi saldo',
        ])->assertStatus(422);

        // Kepala unit cannot self-approve own overtime / pengambilan or edit own saldo manual
        $ownLembur = LogLembur::create([
            'user_id'              => $this->kepalaUnitA->id,
            'jenis_lembur'         => 'Ekstensi Shift',
            'waktu_mulai_lembur'   => Carbon::parse('2026-11-26 15:00:00'),
            'waktu_selesai_lembur' => Carbon::parse('2026-11-26 16:00:00'),
            'total_jam_lembur'     => 1.0,
            'status_validasi'      => 'Pending',
            'keterangan'           => 'Self lembur',
        ]);

        Sanctum::actingAs($this->kepalaUnitA);
        $this->postJson("/api/lembur/validasi/{$ownLembur->id}", ['status' => 'Disetujui'])
            ->assertStatus(403);

        $this->actingAs($this->kepalaUnitA);
        $this->post("/laporan-payroll/lembur/validasi/{$ownLembur->id}", ['status' => 'Disetujui'])
            ->assertStatus(403);
        $this->post("/laporan-payroll/lembur/saldo-manual/{$this->kepalaUnitA->id}", [
            'saldo_awal_menit' => 9999,
        ])->assertStatus(403);

        // Active On-Call (waktu_selesai_lembur === null) cannot be approved yet
        $activeOnCall = LogLembur::create([
            'user_id'              => $this->stafA->id,
            'jenis_lembur'         => 'On-Call',
            'waktu_mulai_lembur'   => Carbon::parse('2026-11-26 18:00:00'),
            'waktu_selesai_lembur' => null,
            'status_validasi'      => 'Pending',
            'keterangan'           => 'Cito IGD',
        ]);

        $this->postJson("/api/lembur/validasi/{$activeOnCall->id}", ['status' => 'Disetujui'])
            ->assertStatus(422);

        // Already rejected PengambilanLembur cannot be re-validated via Web endpoint
        $rejectedPengambilan = PengambilanLembur::create([
            'user_id'          => $this->stafA->id,
            'tanggal_dinas'    => '2026-11-29',
            'tipe_pengambilan' => 'pulang_dipercepat',
            'durasi_menit'     => 60,
            'keterangan'       => 'Sudah ditolak',
            'status_validasi'  => 'Ditolak',
        ]);

        $this->post("/laporan-payroll/lembur/validasi-pengambilan/{$rejectedPengambilan->id}", [
            'status' => 'Disetujui',
        ])->assertSessionHasErrors();
        $this->assertEquals('Ditolak', $rejectedPengambilan->fresh()->status_validasi);

        Carbon::setTestNow();
    }

    public function test_siro06_private_media_requires_valid_signature_and_branding_remains_public(): void
    {
        Sanctum::actingAs($this->stafA);
        $photo = UploadedFile::fake()->image('avatar.jpg', 300, 300);

        $uploadRes = $this->postJson('/api/profil/foto', ['foto' => $photo])->assertOk();
        $storedPath = $uploadRes->json('data.foto_profil');
        $signedUrl = $uploadRes->json('data.foto_url');

        $this->assertTrue(Storage::disk('local')->exists($storedPath));
        $this->assertFalse(Storage::disk('public')->exists($storedPath));

        // Unsigned access must fail 403
        $this->get('/media/private?path=' . urlencode($storedPath))->assertStatus(403);

        // Signed access with path traversal or logos/ prefix must fail 403
        $traversalSigned = PrivateMediaUrl::make('../.env');
        $this->get($traversalSigned)->assertStatus(403);

        $logosSigned = PrivateMediaUrl::make('logos/logo-rs.png');
        $this->get($logosSigned)->assertStatus(403);

        // Valid signed URL succeeds
        $this->get($signedUrl)->assertOk();

        // Public branding endpoint stays accessible without login
        $this->getJson('/api/branding')
            ->assertOk()
            ->assertJsonPath('success', true);
    }

    public function test_siro08_and_new03_password_policy_token_revocation_fillable_and_active_guard(): void
    {
        // Mass assignment cannot overwrite role or saldo_awal_lembur_menit
        $massAssigned = User::create([
            'name'                    => 'Attacker',
            'username'                => 'attacker1',
            'nik'                     => '88888',
            'email'                   => 'attacker@ropanasuri.test',
            'unit_kerja_id'           => $this->unitA->id,
            'password'                => Hash::make('Rahasia123'),
            'role'                    => 'superadmin',
            'is_active'               => false,
            'saldo_awal_lembur_menit' => 99999,
        ]);

        $freshAttacker = $massAssigned->fresh();
        $this->assertEquals('staf', $freshAttacker->role);
        $this->assertEquals(0, (int) $freshAttacker->saldo_awal_lembur_menit);

        // Password strength enforced & works cleanly on BOTH API (Sanctum) and /app (Web session)
        Sanctum::actingAs($this->stafA);
        $this->putJson('/api/profil/password', [
            'current_password'          => 'Rahasia123',
            'new_password'              => '123456',
            'new_password_confirmation' => '123456',
        ])->assertStatus(422);

        $otherToken = $this->stafA->createToken('other-device');
        $currentToken = $this->stafA->createToken('current-device');

        // Clear Sanctum::actingAs() transient guard so Bearer token is resolved via Sanctum
        $this->app['auth']->forgetGuards();

        $this->withToken($currentToken->plainTextToken)->putJson('/api/profil/password', [
            'current_password'          => 'Rahasia123',
            'new_password'              => 'BaruAman123',
            'new_password_confirmation' => 'BaruAman123',
        ])->assertOk();

        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $otherToken->accessToken->id]);
        $this->assertDatabaseHas('personal_access_tokens', ['id' => $currentToken->accessToken->id]);

        // Also works cleanly via WebMobile session guard (/app/api/profil/password) without 500 error
        $this->app['auth']->forgetGuards();
        $this->actingAs($this->stafA->fresh())
            ->postJson('/app/api/profil/password', [
                'current_password'          => 'BaruAman123',
                'new_password'              => 'WebMobile123',
                'new_password_confirmation' => 'WebMobile123',
            ])->assertOk();

        // Deactivated user is immediately blocked from API and Web requests
        $this->stafA->forceFill(['is_active' => false])->save();

        $freshToken = $this->stafA->createToken('revoked-check');
        $this->app['auth']->forgetGuards();
        $this->withToken($freshToken->plainTextToken)
            ->getJson('/api/me')
            ->assertStatus(403);

        $this->app['auth']->forgetGuards();
        $this->actingAs($this->stafA)
            ->get('/app')
            ->assertRedirect(route('login'));
    }

    public function test_executive_dashboard_renders_splits_shifts_and_enforces_unit_filter(): void
    {
        \Carbon\Carbon::setTestNow(\Carbon\Carbon::parse('2026-11-26 09:00:00'));

        try {
            User::forceCreate([
                'name'                    => 'NONAKTIF_IGD',
                'username'                => 'nonaktif_igd',
                'nik'                     => '10099',
                'email'                   => 'nonaktif_igd@ropanasuri.test',
                'unit_kerja_id'           => $this->unitA->id,
                'role'                    => 'staf',
                'password'                => Hash::make('Rahasia123'),
                'is_active'               => false,
                'saldo_awal_lembur_menit' => 0,
            ]);

            $shiftSiang = MasterShift::create([
                'nama_shift'    => 'Siang',
                'jam_masuk'     => '14:00:00',
                'jam_pulang'    => '21:00:00',
                'unit_kerja_id' => $this->unitA->id,
            ]);

            \App\Models\JadwalRoster::create([
                'user_id'           => $this->stafA->id,
                'tanggal_dinas'     => '2026-11-26',
                'custom_nama_shift' => 'Shift Custom IGD',
                'custom_jam_masuk'  => '07:00',
                'custom_jam_pulang' => '14:00',
            ]);

            \App\Models\JadwalRoster::create([
                'user_id'       => $this->kepalaUnitA->id,
                'tanggal_dinas' => '2026-11-26',
                'shift_id'      => $shiftSiang->id,
            ]);

            PengambilanLembur::create([
                'user_id'          => $this->stafA->id,
                'tanggal_dinas'    => '2026-11-26',
                'tipe_pengambilan' => 'pulang_dipercepat',
                'durasi_menit'     => 60,
                'keterangan'       => 'Uji pending pengambilan',
                'status_validasi'  => 'Pending',
            ]);

            $this->actingAs($this->hrd)
                ->get('/dashboard')
                ->assertStatus(200)
                ->assertSee('Tren Kehadiran 7 Hari Terakhir')
                ->assertSee('Salin WA');

            $this->actingAs($this->superadmin)
                ->get('/dashboard')
                ->assertStatus(200)
                ->assertDontSee('Presensi Saya');

            $this->actingAs($this->kepalaUnitA)
                ->get('/dashboard?unit_id=' . $this->unitB->id)
                ->assertStatus(403);

            $this->actingAs($this->kepalaUnitA)
                ->getJson('/dashboard/ringkasan-karyawan')
                ->assertStatus(200)
                ->assertJsonPath('total', 4)
                ->assertJsonPath('dinas', 2)
                ->assertJsonPath('belum_aktif', 1)
                ->assertJsonPath('belum_mendatang', 1)
                ->assertJsonPath('tidak_dinas', 2)
                ->assertJsonPath('pending_pengambilan', 1)
                ->assertJsonStructure(['recent_absensi']);

            $this->actingAs($this->kepalaUnitA)
                ->getJson('/dashboard/karyawan-hari-ini?filter=belum_aktif')
                ->assertStatus(200)
                ->assertJsonPath('count', 1)
                ->assertJsonPath('rows.0.shift', 'Shift Custom IGD');

            $this->actingAs($this->kepalaUnitA)
                ->getJson('/dashboard/karyawan-hari-ini?filter=belum_mendatang')
                ->assertStatus(200)
                ->assertJsonPath('count', 1)
                ->assertJsonPath('rows.0.nik', '10002');
        } finally {
            \Carbon\Carbon::setTestNow();
        }
    }
}
