<?php

namespace Tests\Feature;

use App\Models\JadwalRoster;
use App\Models\LogAbsensi;
use App\Models\LogLembur;
use App\Models\MasterModul;
use App\Models\MasterShift;
use App\Models\MasterUnitKerja;
use App\Models\PengambilanLembur;
use App\Models\PengaturanAplikasi;
use App\Models\PengaturanPayroll;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\BuildsSqliteTestSchema;
use Tests\TestCase;

class WebViewsRenderTest extends TestCase
{
    use BuildsSqliteTestSchema;

    public function test_all_redesigned_admin_and_auth_views_render_with_status_200(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $this->buildSqliteSchema();

        PengaturanAplikasi::create([
            'nama_instansi'   => 'RSKB Ropanasuri',
            'tagline'         => 'Sistem Informasi Presensi',
            'latitude'        => '-0.947110',
            'longitude'       => '100.417180',
            'radius_meter'    => 100,
            'splash_bg_color' => '#E8F5E9',
        ]);

        PengaturanPayroll::create([
            'potongan_terlambat_per_menit' => 1000,
            'uang_lembur_per_jam'          => 25000,
            'tanggal_cut_off_mulai'        => 24,
            'tanggal_cut_off_selesai'      => 23,
        ]);

        $unit = MasterUnitKerja::create([
            'nama_unit'    => 'IGD',
            'jenis_lembur' => 'dibayar',
            'deskripsi'    => 'Instalasi Gawat Darurat',
        ]);

        $unitGantiJam = MasterUnitKerja::create([
            'nama_unit'    => 'Farmasi',
            'jenis_lembur' => 'ganti_jam',
            'deskripsi'    => 'Unit Farmasi Klinis',
        ]);

        $shift = MasterShift::create([
            'nama_shift'                => 'Pagi IGD',
            'jam_masuk'                 => '07:00:00',
            'jam_pulang'                => '14:00:00',
            'toleransi_terlambat_menit' => 5,
            'unit_kerja_id'             => $unit->id,
        ]);

        $modul = MasterModul::create([
            'kode_modul' => 'absensi_mobile',
            'nama_modul' => 'Absensi Mobile',
        ]);

        $superadmin = User::forceCreate([
            'name'                    => 'Super Admin',
            'username'                => 'superadmin_ui',
            'nik'                     => '00001',
            'email'                   => 'sa@ropanasuri.test',
            'unit_kerja_id'           => $unit->id,
            'role'                    => 'superadmin',
            'password'                => Hash::make('Rahasia123'),
            'is_active'               => true,
            'saldo_awal_lembur_menit' => 0,
        ]);

        $staf = User::forceCreate([
            'name'                    => 'Perawat Uji',
            'username'                => 'perawat_ui',
            'nik'                     => '10001',
            'email'                   => 'perawat@ropanasuri.test',
            'nomor_whatsapp'          => '081234567890',
            'unit_kerja_id'           => $unitGantiJam->id,
            'role'                    => 'staf',
            'password'                => Hash::make('Rahasia123'),
            'is_active'               => true,
            'saldo_awal_lembur_menit' => 120,
        ]);

        $staf->moduls()->attach($modul->id);

        $roster = JadwalRoster::create([
            'user_id'       => $staf->id,
            'shift_id'      => $shift->id,
            'tanggal_dinas' => now()->toDateString(),
            'sesi'          => 1,
        ]);

        LogAbsensi::create([
            'user_id'          => $staf->id,
            'roster_id'        => $roster->id,
            'tanggal_dinas'    => now()->toDateString(),
            'waktu_masuk'      => now()->setTime(7, 2),
            'waktu_pulang'     => now()->setTime(14, 5),
            'menit_terlambat'  => 0,
            'status_kehadiran' => 'Tepat Waktu',
            'durasi_kerja'     => 423,
        ]);

        LogLembur::create([
            'user_id'            => $superadmin->id,
            'jenis_lembur'       => 'ekstensi',
            'waktu_mulai_lembur' => now()->subHours(2),
            'total_jam_lembur'   => 2.0,
            'status_validasi'    => 'Pending',
            'alasan_lembur'      => 'Uji render tampilan lembur',
        ]);

        PengambilanLembur::create([
            'user_id'          => $staf->id,
            'tanggal_dinas'    => now()->toDateString(),
            'tipe_pengambilan' => 'pulang_dipercepat',
            'durasi_menit'     => 60,
            'keterangan'       => 'Uji render pengambilan',
            'status_validasi'  => 'Pending',
        ]);

        // 1. Guest Login Page
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('ROSES Web')
            ->assertSee('ROSES Mobile');

        // 2. Authenticated Admin & Operational Pages
        $routes = [
            '/dashboard',
            '/monitoring',
            '/roster',
            '/laporan-payroll',
            '/laporan-payroll/lembur?tab=dibayar',
            '/laporan-payroll/lembur?tab=bank_jam',
            '/laporan-payroll/lembur?tab=pengambilan',
            '/master-pegawai',
            '/master-pegawai/create',
            "/master-pegawai/{$staf->id}/edit",
            '/master-shift',
            '/master-shift/create',
            "/master-shift/{$shift->id}/edit",
            '/master-unit',
            '/master-unit/create',
            "/master-unit/{$unit->id}/edit",
            '/hak-akses',
            "/hak-akses/{$staf->id}/edit",
            '/pengaturan',
            '/profil/ubah-password',
        ];

        foreach ($routes as $uri) {
            $this->actingAs($superadmin)
                ->get($uri)
                ->assertStatus(200);
        }
    }
}
