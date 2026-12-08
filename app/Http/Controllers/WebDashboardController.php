<?php

namespace App\Http\Controllers;

use App\Models\JadwalRoster;
use App\Models\LogAbsensi;
use App\Models\LogLembur;
use App\Models\MasterUnitKerja;
use App\Models\PengambilanLembur;
use App\Models\User;
use App\Services\PrivateMediaUrl;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class WebDashboardController extends Controller
{
    public function index(Request $request)
    {
        $userLogin = $request->user();
        $hariIni = Carbon::today()->toDateString();
        $canSeeManagement = $this->kkCanSee($userLogin);

        $hour = (int) Carbon::now()->format('H');
        if ($hour < 11) {
            $salam = 'Selamat Pagi';
        } elseif ($hour < 15) {
            $salam = 'Selamat Siang';
        } elseif ($hour < 18) {
            $salam = 'Selamat Sore';
        } else {
            $salam = 'Selamat Malam';
        }

        $allowedUnits = $this->resolveAllowedUnitIds($userLogin);
        $unitFilter = $canSeeManagement
            ? $this->resolveUnitFilter($request, $allowedUnits)
            : null;

        $availableUnits = collect();
        if ($canSeeManagement) {
            $unitsQuery = MasterUnitKerja::orderBy('nama_unit', 'asc');
            if ($allowedUnits !== null) {
                if (empty($allowedUnits)) {
                    $unitsQuery->whereRaw('1 = 0');
                } else {
                    $unitsQuery->whereIn('id', $allowedUnits);
                }
            }
            $availableUnits = $unitsQuery->get(['id', 'nama_unit']);
        }

        if ($unitFilter !== null) {
            $selectedUnit = $availableUnits->firstWhere('id', $unitFilter);
            $scopeLabel = $selectedUnit?->nama_unit ?? 'Unit Terpilih';
        } else {
            $scopeLabel = $userLogin->hasGlobalAccess()
                ? 'Seluruh Unit RS'
                : ($availableUnits->count() > 1
                    ? $availableUnits->count() . ' Unit Dikelola'
                    : ($userLogin->unitKerja?->nama_unit ?? 'Unit Kerja Anda'));
        }

        $summary = null;
        $pendingLemburCount = 0;
        $pendingPengambilanCount = 0;
        $activeOnCallList = collect();
        $recentAbsensiFormatted = collect();
        $trend7Hari = [];
        $unitPerformance = collect();

        if ($canSeeManagement) {
            $rostersHariIni = $this->kkRostersHariIni($userLogin, $unitFilter);
            $h = $this->kkHitung($userLogin, $rostersHariIni, $unitFilter);
            $persenHadir = $h['dinas'] > 0 ? round(($h['hadir'] / $h['dinas']) * 100, 1) : 0;

            $summary = [
                'total'           => $h['total'],
                'dinas'           => $h['dinas'],
                'hadir'           => $h['hadir'],
                'tepat_waktu'     => $h['tepat_waktu'],
                'terlambat'       => $h['terlambat'],
                'belum'           => $h['belum'],
                'belum_aktif'     => $h['belum_aktif'],
                'belum_mendatang' => $h['belum_mendatang'],
                'tidak_dinas'     => $h['tidak_dinas'],
                'persen'          => $persenHadir,
            ];

            $scopedUserIds = $this->scopedUserIds($userLogin, $unitFilter);

            $pendingLemburCount = $this->pendingLemburCount($scopedUserIds);
            $pendingPengambilanCount = $this->pendingPengambilanCount($scopedUserIds);
            $activeOnCallList = $this->activeOnCallList($scopedUserIds);
            $recentAbsensiFormatted = $this->fetchRecentAbsensi($scopedUserIds);
            $trend7Hari = $this->buildTrend7Hari($userLogin, $unitFilter);

            if ($allowedUnits === null || count($allowedUnits) > 1) {
                $unitPerformance = $this->buildUnitPerformance($availableUnits, $unitFilter, $rostersHariIni);
            }
        }

        // Data Jadwal & Absensi Pribadi (disembunyikan di UI untuk superadmin)
        $myJadwalHariIni = null;
        $myJadwalBesok = null;
        $myRekap = ['hadir' => 0, 'telat' => 0, 'lembur' => 0.0];
        $myRecentAbsensi = collect();

        if (!$userLogin->isSuperadmin()) {
            $myJadwalHariIni = JadwalRoster::with(['shift', 'logAbsensi'])
                ->where('user_id', $userLogin->id)
                ->whereDate('tanggal_dinas', $hariIni)
                ->first();

            $myJadwalBesok = JadwalRoster::with('shift')
                ->where('user_id', $userLogin->id)
                ->whereDate('tanggal_dinas', Carbon::tomorrow()->toDateString())
                ->first();

            $startBulan = Carbon::today()->startOfMonth()->toDateString();
            $endBulan   = Carbon::today()->endOfMonth()->toDateString();

            $rekapAgg = LogAbsensi::where('user_id', $userLogin->id)
                ->whereDate('tanggal_dinas', '>=', $startBulan)
                ->whereDate('tanggal_dinas', '<=', $endBulan)
                ->selectRaw('SUM(CASE WHEN waktu_masuk IS NOT NULL THEN 1 ELSE 0 END) as hadir, COALESCE(SUM(menit_terlambat), 0) as telat')
                ->first();

            $myRekap = [
                'hadir'  => (int) ($rekapAgg->hadir ?? 0),
                'telat'  => (int) ($rekapAgg->telat ?? 0),
                'lembur' => (float) LogLembur::where('user_id', $userLogin->id)
                    ->whereBetween('waktu_mulai_lembur', [$startBulan . ' 00:00:00', $endBulan . ' 23:59:59'])
                    ->where('status_validasi', 'Disetujui')
                    ->sum('total_jam_lembur'),
            ];

            $myRecentAbsensi = LogAbsensi::with('roster.shift')
                ->where('user_id', $userLogin->id)
                ->latest('tanggal_dinas')
                ->take(5)
                ->get();
        }

        $serverTimeIso = Carbon::now()->toIso8601String();
        $lastUpdatedTime = Carbon::now()->format('H:i');

        return view('dashboard', compact(
            'userLogin',
            'hariIni',
            'salam',
            'scopeLabel',
            'canSeeManagement',
            'availableUnits',
            'unitFilter',
            'summary',
            'pendingLemburCount',
            'pendingPengambilanCount',
            'activeOnCallList',
            'recentAbsensiFormatted',
            'trend7Hari',
            'unitPerformance',
            'myJadwalHariIni',
            'myJadwalBesok',
            'myRekap',
            'myRecentAbsensi',
            'serverTimeIso',
            'lastUpdatedTime'
        ));
    }

    private function kkCanSee(User $user): bool
    {
        return $user->canValidasi();
    }

    private function resolveAllowedUnitIds(User $user): ?array
    {
        if ($user->hasGlobalAccess()) {
            return null;
        }

        $managed = $user->managesUnits()
            ->pluck('master_unit_kerja_id')
            ->map(fn($id) => (int) $id)
            ->all();

        if ($user->unit_kerja_id && !in_array((int) $user->unit_kerja_id, $managed, true)) {
            $managed[] = (int) $user->unit_kerja_id;
        }

        return array_values(array_unique($managed));
    }

    private function resolveUnitFilter(Request $request, ?array $allowedUnits): ?int
    {
        $raw = $request->input('unit_id');
        if ($raw === null || $raw === '') {
            return null;
        }

        $unitId = (int) $raw;
        if ($unitId <= 0) {
            return null;
        }

        if ($allowedUnits !== null && !in_array($unitId, $allowedUnits, true)) {
            abort(403, 'Anda tidak memiliki akses untuk memfilter unit tersebut.');
        }

        return $unitId;
    }

    private function kkScopeUsers(User $user, ?int $unitFilter = null)
    {
        $allowed = $this->resolveAllowedUnitIds($user);

        return User::where('role', '!=', 'superadmin')
            ->where('is_active', true)
            ->when($allowed !== null, function ($q) use ($allowed) {
                if (empty($allowed)) {
                    $q->whereRaw('1 = 0');
                } else {
                    $q->whereIn('unit_kerja_id', $allowed);
                }
            })
            ->when($unitFilter !== null, fn($q) => $q->where('unit_kerja_id', $unitFilter));
    }

    private function scopedUserIds(User $user, ?int $unitFilter = null): ?array
    {
        if ($user->hasGlobalAccess() && $unitFilter === null) {
            return null;
        }

        return $this->kkScopeUsers($user, $unitFilter)->pluck('id')->all();
    }

    private function kkRostersHariIni(User $user, ?int $unitFilter = null): Collection
    {
        $scopedUserIds = $this->kkScopeUsers($user, $unitFilter)->pluck('id')->all();
        if (empty($scopedUserIds)) {
            return collect();
        }

        return JadwalRoster::select([
                'id', 'user_id', 'shift_id', 'tanggal_dinas',
                'custom_nama_shift', 'custom_jam_masuk', 'custom_jam_pulang',
            ])
            ->with([
                'shift:id,nama_shift,jam_masuk,jam_pulang',
                'logAbsensi:id,roster_id,waktu_masuk,waktu_pulang,menit_terlambat,status_kehadiran',
            ])
            ->whereDate('tanggal_dinas', Carbon::today()->toDateString())
            ->whereIn('user_id', $scopedUserIds)
            ->get();
    }

    private function kkIsLibur($roster): bool
    {
        $nama = strtolower(trim((string) ($roster->custom_nama_shift ?: ($roster->shift->nama_shift ?? ''))));
        if ($nama === 'off' || str_contains($nama, 'libur')) {
            return true;
        }

        if (!empty($roster->custom_jam_masuk) && !empty($roster->custom_jam_pulang)) {
            return false;
        }

        return $nama === '';
    }

    private function kkHitung(User $user, ?Collection $rosters = null, ?int $unitFilter = null): array
    {
        $rosters = $rosters ?? $this->kkRostersHariIni($user, $unitFilter);
        $dinasR = $rosters->reject(fn($r) => $this->kkIsLibur($r));
        $hadirR = $dinasR->filter(fn($r) => !empty($r->logAbsensi?->waktu_masuk));
        $terlambatR = $hadirR->filter(fn($r) => ($r->logAbsensi?->menit_terlambat ?? 0) > 0);

        $dinasIds     = $dinasR->pluck('user_id')->unique()->values();
        $hadirIds     = $hadirR->pluck('user_id')->unique()->values();
        $terlambatIds = $terlambatR->pluck('user_id')->unique()->values();
        $belumIds     = $dinasIds->diff($hadirIds)->values();

        $now = Carbon::now();
        $today = $now->toDateString();
        $belumAktifUserIds = collect();

        foreach ($dinasR as $r) {
            if (!empty($r->logAbsensi?->waktu_masuk)) {
                continue;
            }
            if ($hadirIds->contains($r->user_id)) {
                continue;
            }

            $jamMasuk = $r->custom_jam_masuk ?? ($r->shift?->jam_masuk ? (string) $r->shift->jam_masuk : null);
            $jamMasukHm = $jamMasuk ? substr(trim((string) $jamMasuk), 0, 5) : null;

            if ($jamMasukHm && preg_match('/^\d{2}:\d{2}$/', $jamMasukHm)) {
                $shiftStart = Carbon::parse($today . ' ' . $jamMasukHm);
                if ($shiftStart->lte($now)) {
                    $belumAktifUserIds->push($r->user_id);
                }
            } else {
                $belumAktifUserIds->push($r->user_id);
            }
        }

        $belumAktifIds = $belumAktifUserIds->unique()->values();
        $belumMendatangIds = $belumIds->diff($belumAktifIds)->values();

        $total       = $this->kkScopeUsers($user, $unitFilter)->count();
        $rosterOrang = $rosters->pluck('user_id')->unique()->count();
        $tidakDinas  = max(0, $total - $rosterOrang);

        $hadirCount = $hadirIds->count();
        $terlambatCount = $terlambatIds->count();

        return [
            'total'               => $total,
            'dinas'               => $dinasIds->count(),
            'hadir'               => $hadirCount,
            'tepat_waktu'         => max(0, $hadirCount - $terlambatCount),
            'terlambat'           => $terlambatCount,
            'belum'               => $belumIds->count(),
            'belum_aktif'         => $belumAktifIds->count(),
            'belum_mendatang'     => $belumMendatangIds->count(),
            'tidak_dinas'         => $tidakDinas,
            'dinas_ids'           => $dinasIds->all(),
            'hadir_ids'           => $hadirIds->all(),
            'terlambat_ids'       => $terlambatIds->all(),
            'belum_ids'           => $belumIds->all(),
            'belum_aktif_ids'     => $belumAktifIds->all(),
            'belum_mendatang_ids' => $belumMendatangIds->all(),
        ];
    }

    private function pendingLemburCount(?array $scopedUserIds): int
    {
        return (int) LogLembur::where('status_validasi', 'Pending')
            ->when($scopedUserIds !== null, function ($q) use ($scopedUserIds) {
                if (empty($scopedUserIds)) {
                    $q->whereRaw('1 = 0');
                } else {
                    $q->whereIn('user_id', $scopedUserIds);
                }
            })
            ->count();
    }

    private function pendingPengambilanCount(?array $scopedUserIds): int
    {
        return (int) PengambilanLembur::where('status_validasi', 'Pending')
            ->when($scopedUserIds !== null, function ($q) use ($scopedUserIds) {
                if (empty($scopedUserIds)) {
                    $q->whereRaw('1 = 0');
                } else {
                    $q->whereIn('user_id', $scopedUserIds);
                }
            })
            ->count();
    }

    private function activeOnCallList(?array $scopedUserIds): Collection
    {
        return LogLembur::with(['user:id,name,unit_kerja_id', 'user.unitKerja:id,nama_unit'])
            ->where('jenis_lembur', 'On-Call')
            ->whereNull('waktu_selesai_lembur')
            ->where('waktu_mulai_lembur', '>=', Carbon::now()->subHours(24))
            ->when($scopedUserIds !== null, function ($q) use ($scopedUserIds) {
                if (empty($scopedUserIds)) {
                    $q->whereRaw('1 = 0');
                } else {
                    $q->whereIn('user_id', $scopedUserIds);
                }
            })
            ->latest('waktu_mulai_lembur')
            ->take(5)
            ->get()
            ->map(fn($l) => [
                'nama'        => $l->user?->name ?? '-',
                'unit'        => $l->user?->unitKerja?->nama_unit ?? '-',
                'mulai'       => optional($l->waktu_mulai_lembur)->format('H:i') ?? '-',
                'keterangan'  => $l->keterangan ?? '-',
            ]);
    }

    private function fetchRecentAbsensi(?array $scopedUserIds): Collection
    {
        $hariIni = Carbon::today()->toDateString();
        $hariIniStart = Carbon::today()->startOfDay()->toDateTimeString();
        $hariIniEnd = Carbon::today()->endOfDay()->toDateTimeString();

        $query = LogAbsensi::select([
                'id', 'user_id', 'roster_id', 'tanggal_dinas', 'waktu_masuk', 'waktu_pulang',
                'menit_terlambat', 'status_kehadiran',
            ])
            ->with([
                'user:id,name,nik,unit_kerja_id,foto_profil',
                'user.unitKerja:id,nama_unit',
                'roster:id,shift_id,custom_nama_shift',
                'roster.shift:id,nama_shift',
            ])
            ->where(function ($q) use ($hariIni, $hariIniStart, $hariIniEnd) {
                $q->whereBetween('waktu_masuk', [$hariIniStart, $hariIniEnd])
                    ->orWhereDate('tanggal_dinas', $hariIni);
            })
            ->whereNotNull('waktu_masuk')
            ->latest('waktu_masuk');

        if ($scopedUserIds !== null) {
            $query->when(
                empty($scopedUserIds),
                fn($q) => $q->whereRaw('1 = 0'),
                fn($q) => $q->whereIn('user_id', $scopedUserIds)
            );
        }

        return $query->take(8)->get()->map(function ($item) {
            $u = $item->user;
            $shift = $item->roster?->custom_nama_shift ?: ($item->roster?->shift?->nama_shift ?? 'Tanpa Jadwal');
            $menitTelat = (int) ($item->menit_terlambat ?? 0);

            return [
                'nama'            => $u?->name ?? '-',
                'inisial'         => mb_strtoupper(mb_substr($u?->name ?? '?', 0, 1)),
                'nik'             => $u?->nik ?? '-',
                'unit'            => $u?->unitKerja?->nama_unit ?? '-',
                'shift'           => $shift,
                'waktu_masuk'     => optional($item->waktu_masuk)->format('H:i') ?? '-',
                'waktu_pulang'    => optional($item->waktu_pulang)->format('H:i'),
                'menit_terlambat' => $menitTelat,
                'is_telat'        => $menitTelat > 0,
                'foto_profil'     => PrivateMediaUrl::make($u?->foto_profil),
            ];
        });
    }

    private function buildTrend7Hari(User $user, ?int $unitFilter = null): array
    {
        $endDate = Carbon::today();
        $startDate = $endDate->copy()->subDays(6);

        $scopedIds = $this->kkScopeUsers($user, $unitFilter)->pluck('id')->all();

        $rostersByDate = collect();
        if (!empty($scopedIds)) {
            $rostersByDate = JadwalRoster::select([
                    'id', 'user_id', 'shift_id', 'tanggal_dinas',
                    'custom_nama_shift', 'custom_jam_masuk', 'custom_jam_pulang',
                ])
                ->with([
                    'shift:id,nama_shift',
                    'logAbsensi:id,roster_id,waktu_masuk,menit_terlambat',
                ])
                ->whereDate('tanggal_dinas', '>=', $startDate->toDateString())
                ->whereDate('tanggal_dinas', '<=', $endDate->toDateString())
                ->whereIn('user_id', $scopedIds)
                ->get()
                ->groupBy(fn($r) => Carbon::parse($r->tanggal_dinas)->toDateString());
        }

        $trend = [];
        for ($i = 0; $i < 7; $i++) {
            $date = $startDate->copy()->addDays($i);
            $dStr = $date->toDateString();
            $dayRosters = ($rostersByDate->get($dStr) ?? collect())
                ->reject(fn($r) => $this->kkIsLibur($r));

            $dinasIds = $dayRosters->pluck('user_id')->unique();
            $hadirR = $dayRosters->filter(fn($r) => !empty($r->logAbsensi?->waktu_masuk));
            $hadirIds = $hadirR->pluck('user_id')->unique();
            $terlambatIds = $hadirR
                ->filter(fn($r) => ($r->logAbsensi?->menit_terlambat ?? 0) > 0)
                ->pluck('user_id')
                ->unique();

            $dinasCount = $dinasIds->count();
            $hadirCount = $hadirIds->count();
            $telatCount = $terlambatIds->count();
            $tepatCount = max(0, $hadirCount - $telatCount);
            $belumCount = max(0, $dinasCount - $hadirCount);

            $trend[] = [
                'tanggal'   => $dStr,
                'label'     => $date->translatedFormat('d M'),
                'dinas'     => $dinasCount,
                'tepat'     => $tepatCount,
                'terlambat' => $telatCount,
                'belum'     => $belumCount,
            ];
        }

        return $trend;
    }

    private function buildUnitPerformance(Collection $availableUnits, ?int $unitFilter, Collection $rostersHariIni): Collection
    {
        if ($availableUnits->isEmpty()) {
            return collect();
        }

        $targetUnits = $unitFilter !== null
            ? $availableUnits->where('id', $unitFilter)->values()
            : $availableUnits;

        $userUnitMap = User::where('role', '!=', 'superadmin')
            ->where('is_active', true)
            ->whereIn('unit_kerja_id', $targetUnits->pluck('id')->all())
            ->pluck('unit_kerja_id', 'id');

        $now = Carbon::now();
        $today = $now->toDateString();
        $dinasRosters = $rostersHariIni->reject(fn($r) => $this->kkIsLibur($r));

        $perUnit = [];
        foreach ($targetUnits as $u) {
            $perUnit[$u->id] = [
                'unit_id'     => $u->id,
                'nama_unit'   => $u->nama_unit,
                'dinas_ids'   => [],
                'hadir_ids'   => [],
                'telat_ids'   => [],
                'aktif_ids'   => [],
            ];
        }

        foreach ($dinasRosters as $r) {
            $uId = (int) ($userUnitMap->get($r->user_id) ?? 0);
            if (!isset($perUnit[$uId])) {
                continue;
            }

            $perUnit[$uId]['dinas_ids'][$r->user_id] = true;

            if (!empty($r->logAbsensi?->waktu_masuk)) {
                $perUnit[$uId]['hadir_ids'][$r->user_id] = true;
                if (($r->logAbsensi?->menit_terlambat ?? 0) > 0) {
                    $perUnit[$uId]['telat_ids'][$r->user_id] = true;
                }
            } else {
                $jamMasuk = $r->custom_jam_masuk ?? ($r->shift?->jam_masuk ? (string) $r->shift->jam_masuk : null);
                $hm = $jamMasuk ? substr(trim((string) $jamMasuk), 0, 5) : null;
                if (!$hm || !preg_match('/^\d{2}:\d{2}$/', $hm) || Carbon::parse($today . ' ' . $hm)->lte($now)) {
                    $perUnit[$uId]['aktif_ids'][$r->user_id] = true;
                }
            }
        }

        return collect($perUnit)->map(function ($row) {
            $dinas = count($row['dinas_ids']);
            $hadir = count($row['hadir_ids']);
            $terlambat = count($row['telat_ids']);
            $belumAktif = count(array_diff_key($row['aktif_ids'], $row['hadir_ids']));

            return [
                'unit_id'     => $row['unit_id'],
                'nama_unit'   => $row['nama_unit'],
                'dinas'       => $dinas,
                'hadir'       => $hadir,
                'terlambat'   => $terlambat,
                'belum_aktif' => $belumAktif,
                'persen'      => $dinas > 0 ? round(($hadir / $dinas) * 100, 1) : 0,
            ];
        })->sort(function ($a, $b) {
            return [$b['belum_aktif'], $b['terlambat'], $a['nama_unit']]
                <=> [$a['belum_aktif'], $a['terlambat'], $b['nama_unit']];
        })->values();
    }

    public function ringkasanKaryawan(Request $request)
    {
        $user = $request->user();
        if (!$this->kkCanSee($user)) {
            return response()->json(['can_see' => false]);
        }

        $allowedUnits = $this->resolveAllowedUnitIds($user);
        $unitFilter = $this->resolveUnitFilter($request, $allowedUnits);
        $rosters = $this->kkRostersHariIni($user, $unitFilter);
        $h = $this->kkHitung($user, $rosters, $unitFilter);
        $persenHadir = $h['dinas'] > 0 ? round(($h['hadir'] / $h['dinas']) * 100, 1) : 0;

        $scopedUserIds = $this->scopedUserIds($user, $unitFilter);
        $pendingLembur = $this->pendingLemburCount($scopedUserIds);
        $pendingPengambilan = $this->pendingPengambilanCount($scopedUserIds);
        $activeOnCall = $this->activeOnCallList($scopedUserIds);
        $recentAbsensi = $this->fetchRecentAbsensi($scopedUserIds);

        $scopeLabel = $this->resolveScopeLabel($user, $allowedUnits, $unitFilter);

        return response()->json([
            'can_see'             => true,
            'scope_label'         => $scopeLabel,
            'total'               => $h['total'],
            'dinas'               => $h['dinas'],
            'hadir'               => $h['hadir'],
            'tepat_waktu'         => $h['tepat_waktu'],
            'terlambat'           => $h['terlambat'],
            'belum'               => $h['belum'],
            'belum_aktif'         => $h['belum_aktif'],
            'belum_mendatang'     => $h['belum_mendatang'],
            'tidak_dinas'         => $h['tidak_dinas'],
            'persen'              => $persenHadir,
            'pending_lembur'      => $pendingLembur,
            'pending_pengambilan' => $pendingPengambilan,
            'oncall_aktif_count'  => $activeOnCall->count(),
            'updated_at'          => Carbon::now()->format('H:i'),
            'recent_absensi'      => $recentAbsensi,
        ]);
    }

    private function resolveScopeLabel(User $user, ?array $allowedUnits, ?int $unitFilter): string
    {
        if ($unitFilter !== null) {
            return MasterUnitKerja::whereKey($unitFilter)->value('nama_unit') ?? 'Unit Terpilih';
        }

        if ($user->hasGlobalAccess()) {
            return 'Seluruh Unit RS';
        }

        if ($allowedUnits !== null && count($allowedUnits) > 1) {
            return count($allowedUnits) . ' Unit Dikelola';
        }

        return $user->unitKerja?->nama_unit ?? 'Unit Kerja Anda';
    }

    public function karyawanHariIni(Request $request)
    {
        $user = $request->user();
        if (!$this->kkCanSee($user)) {
            return response()->json(['message' => 'Dilarang.'], 403);
        }

        $allowedUnits = $this->resolveAllowedUnitIds($user);
        $unitFilter = $this->resolveUnitFilter($request, $allowedUnits);

        $filter = $request->query('filter', 'total');
        $rostersList = $this->kkRostersHariIni($user, $unitFilter);
        $h = $this->kkHitung($user, $rostersList, $unitFilter);

        switch ($filter) {
            case 'hadir':
                $q = User::whereIn('id', $h['hadir_ids']);
                break;
            case 'terlambat':
                $q = User::whereIn('id', $h['terlambat_ids']);
                break;
            case 'belum':
                $q = User::whereIn('id', $h['belum_ids']);
                break;
            case 'belum_aktif':
                $q = User::whereIn('id', $h['belum_aktif_ids']);
                break;
            case 'belum_mendatang':
                $q = User::whereIn('id', $h['belum_mendatang_ids']);
                break;
            case 'dinas':
                $q = User::whereIn('id', $h['dinas_ids']);
                break;
            default:
                $q = $this->kkScopeUsers($user, $unitFilter);
                break;
        }

        $todayRosters = $rostersList->keyBy('user_id');

        $rows = $q->select(['id', 'name', 'nik', 'unit_kerja_id'])
            ->with('unitKerja:id,nama_unit')
            ->orderBy('name', 'asc')
            ->get()
            ->map(function ($x) use ($todayRosters) {
                $roster = $todayRosters->get($x->id);
                $log = $roster?->logAbsensi;
                $jamMasuk = $log?->waktu_masuk ? Carbon::parse($log->waktu_masuk)->format('H:i') : null;
                $menitTelat = (int) ($log?->menit_terlambat ?? 0);
                $shiftNama = $roster?->custom_nama_shift ?: ($roster?->shift?->nama_shift ?? '-');

                $statusText = 'Belum Absen';
                if ($log && $log->waktu_masuk) {
                    $statusText = $log->status_kehadiran ?: ($menitTelat > 0 ? 'Terlambat' : 'Tepat Waktu');
                } elseif (!$roster || $this->kkIsLibur($roster)) {
                    $statusText = 'Tidak Dinas';
                }

                return [
                    'nama'        => $x->name,
                    'nik'         => $x->nik ?: '-',
                    'unit'        => $x->unitKerja?->nama_unit ?? '-',
                    'shift'       => $shiftNama,
                    'jam_masuk'   => $jamMasuk,
                    'menit_telat' => $menitTelat,
                    'status'      => $statusText,
                ];
            })->values();

        return response()->json(['count' => $rows->count(), 'rows' => $rows]);
    }
}
