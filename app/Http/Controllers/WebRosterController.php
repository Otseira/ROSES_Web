<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Api\AbsensiController;
use App\Models\JadwalRoster;
use App\Models\LogAbsensi;
use App\Models\MasterShift;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WebRosterController extends Controller
{
    private function allowedUnitIds(User $user): ?array
    {
        if (!$user->canValidasi()) {
            return [];
        }

        if ($user->hasGlobalAccess()) {
            return null;
        }

        $ids = $user->managesUnits()
            ->pluck('master_unit_kerja_id')
            ->map(fn($i) => (int) $i)
            ->all();

        if ($user->unit_kerja_id) {
            $ids[] = (int) $user->unit_kerja_id;
        }

        return array_values(array_unique($ids));
    }

    public function index(Request $request)
    {
        $userLogin = $request->user();
        if (!$userLogin || !$userLogin->canValidasi()) {
            abort(403, 'Akses ditolak. Halaman ini khusus untuk role manajemen.');
        }

        $bulan = (int) $request->input('bulan', date('m'));
        $tahun = (int) $request->input('tahun', date('Y'));

        $jumlahHari = Carbon::createFromDate($tahun, $bulan, 1)->daysInMonth;

        $queryStaf = User::query()->where('role', '!=', 'superadmin');

        $allowed = $this->allowedUnitIds($userLogin);
        if ($allowed !== null) {
            if (empty($allowed)) {
                $queryStaf->whereRaw('1 = 0');
            } else {
                $queryStaf->whereIn('unit_kerja_id', $allowed);
            }
        }

        $staf = $queryStaf
            ->select(['id', 'name', 'nik', 'unit_kerja_id'])
            ->with([
                'unitKerja:id,nama_unit',
                'rosters' => function ($q) use ($tahun, $bulan) {
                    $q->select(['id', 'user_id', 'shift_id', 'tanggal_dinas', 'sesi', 'custom_jam_masuk', 'custom_jam_pulang'])
                      ->whereYear('tanggal_dinas', $tahun)
                      ->whereMonth('tanggal_dinas', $bulan);
                },
                'rosters.shift:id,nama_shift,jam_masuk,jam_pulang'
            ])
            ->orderBy('name')
            ->get();

        $stafGrouped = $staf->groupBy(function ($u) {
            return $u->unitKerja ? $u->unitKerja->nama_unit : 'Tanpa Unit';
        })->sortKeys();

        $shiftsQuery = MasterShift::query()
            ->select(['id', 'nama_shift', 'jam_masuk', 'jam_pulang', 'unit_kerja_id'])
            ->orderBy('jam_masuk');
        if ($allowed !== null) {
            $shiftsQuery->whereIn('unit_kerja_id', $allowed);
        }
        $shifts = $shiftsQuery->get();

        $liburMap = \App\Models\LiburNasional::query()
            ->select(['tanggal', 'nama', 'jenis'])
            ->whereYear('tanggal', $tahun)
            ->get()
            ->mapWithKeys(fn($l) => [
                $l->tanggal->format('Y-m-d') => ['nama' => $l->nama, 'jenis' => $l->jenis],
            ]);

        return view('roster', compact('stafGrouped', 'shifts', 'bulan', 'tahun', 'jumlahHari', 'liburMap'));
    }

    /**
     * ✅ SIMPAN ROSTER + validasi batas tgl 7 + AUTO-SYNC absensi.
     */
    /**
     * ✅ SIMPAN ROSTER — hanya memproses sel yang disentuh (key ada di input).
     *    Semantik:
     *      • key TIDAK ada  → sel tidak disentuh, lewati tanpa query
     *      • key ADA, kosong → hapus jadwal sesi tsb
     *      • key ADA, berisi → updateOrCreate jadwal
     */
    public function bulkStore(Request $request)
    {
        $userLogin = $request->user();
        if (!$userLogin || !$userLogin->canValidasi()) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Fitur ini hanya tersedia untuk role manajemen.',
            ], 403);
        }

        try {
            $rosterData1 = $request->input('roster', []);
            $rosterData2 = $request->input('roster2', []);

            if (empty($rosterData1) && empty($rosterData2)) {
                return response()->json(['success' => true, 'message' => 'Tidak ada perubahan jadwal yang dikirim.']);
            }

            $allowed   = $this->allowedUnitIds($userLogin);

            // Kumpulkan entri: [userId][tanggal][sesi] = payload
            $entries = [];
            foreach ([1 => $rosterData1, 2 => $rosterData2] as $sesi => $data) {
                foreach ($data as $userId => $dates) {
                    foreach ($dates as $tanggal => $payload) {
                        $shiftId      = is_array($payload) ? ($payload['shift_id'] ?? null) : $payload;
                        $customMasuk  = is_array($payload) ? ($payload['custom_jam_masuk'] ?? null) : null;
                        $customPulang = is_array($payload) ? ($payload['custom_jam_pulang'] ?? null) : null;
                        $customNama   = is_array($payload) ? ($payload['custom_nama_shift'] ?? null) : null;

                        $entries[$userId][$tanggal][$sesi] = compact('shiftId', 'customMasuk', 'customPulang', 'customNama');
                    }
                }
            }

            // $validUsers dibentuk dulu agar bisa dipakai di validasi & log
            $validUsers = User::whereIn('id', array_keys($entries))
                ->when($allowed !== null, fn($q) => $q->whereIn('unit_kerja_id', $allowed))
                ->get(['id', 'name', 'unit_kerja_id'])
                ->keyBy('id');
            $validUserIds = $validUsers->keys()->map(fn($id) => (int) $id)->all();

            Log::info('ROSTER-SAVE', [
                'actor'           => $userLogin->id,
                'users_tersentuh' => array_keys($entries),
                'user_valid'      => $validUserIds,
            ]);

            // Preload shift map sekali saja untuk mencegah ribuan query N+1
            $shiftMap = MasterShift::all()->keyBy('id');
            $timePattern = '/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/';

            // ===== VALIDASI INPUT SHIFT CUSTOM, LINTAS UNIT, & ANTI-TUMPUK antar sesi =====
            foreach ($entries as $userId => $dates) {
                $targetUser = $validUsers->get((int) $userId);
                if (!$targetUser) continue;

                foreach ($dates as $tanggal => $sesiMap) {
                    foreach ($sesiMap as $sesi => $d) {
                        $kosong = is_array($d)
                            ? (empty($d['shiftId']) && empty($d['customMasuk']) && empty($d['customPulang']) && empty($d['customNama']))
                            : (empty($d) && $d !== '0');
                        if ($kosong) continue;

                        if (!empty($d['customMasuk']) || !empty($d['customPulang']) || !empty($d['customNama'])) {
                            $cm = (string) ($d['customMasuk'] ?? '');
                            $cp = (string) ($d['customPulang'] ?? '');
                            $cn = trim((string) ($d['customNama'] ?? ''));

                            if (!preg_match($timePattern, $cm) || !preg_match($timePattern, $cp)) {
                                return response()->json([
                                    'success' => false,
                                    'message' => "Format jam shift custom pada {$tanggal} (Sesi {$sesi}) tidak valid. Gunakan format HH:MM.",
                                ], 422);
                            }

                            if ($cn !== '' && (mb_strlen($cn) > 100 || preg_match('/[<>]/', $cn))) {
                                return response()->json([
                                    'success' => false,
                                    'message' => "Nama shift custom pada {$tanggal} (Sesi {$sesi}) maksimal 100 karakter dan tidak boleh mengandung HTML (< atau >).",
                                ], 422);
                            }

                            $entries[$userId][$tanggal][$sesi]['customNama'] = $cn !== '' ? $cn : null;
                        } elseif (!empty($d['shiftId'])) {
                            $shift = $shiftMap->get((int) $d['shiftId']);
                            if (!$shift || ($shift->unit_kerja_id !== null && (int) $shift->unit_kerja_id !== (int) $targetUser->unit_kerja_id)) {
                                return response()->json([
                                    'success' => false,
                                    'message' => "Shift yang dipilih pada {$tanggal} (Sesi {$sesi}) tidak valid untuk unit kerja pegawai.",
                                ], 422);
                            }
                        }
                    }

                    if (!isset($sesiMap[1], $sesiMap[2])) continue;

                    $t1 = $this->waktuSesiDariInput($sesiMap[1], $shiftMap);
                    $t2 = $this->waktuSesiDariInput($sesiMap[2], $shiftMap);

                    if (!$t1 || !$t2) continue;

                    if ($t1[1] <= $t1[0]) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Sesi 1 pada ' . $tanggal . ' lintas tengah malam, sehingga tidak bisa ada sesi 2 di tanggal yang sama.',
                        ], 422);
                    }

                    if ($t2[0] < $t1[1]) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Jadwal tumpang tindih pada ' . $tanggal . ': sesi 2 mulai sebelum sesi 1 selesai.',
                        ], 422);
                    }
                }
            }

            // ===== SIMPAN per sesi (hanya yang disentuh) dalam Transaksi DB =====
            $countShift = 0;
            $countAbsen = 0;

            DB::transaction(function () use ($entries, $validUserIds, &$countShift, &$countAbsen) {
                foreach ($entries as $userId => $dates) {
                    if (!in_array((int) $userId, $validUserIds, true)) continue;

                    foreach ($dates as $tanggal => $sesiMap) {
                        foreach ([1, 2] as $sesi) {
                            // ✅ SEL TIDAK DISENTUH → lewati (tanpa query apa pun)
                            if (!array_key_exists($sesi, $sesiMap)) continue;

                            $d = $sesiMap[$sesi];

                            // ✅ KEY ADA TAPI KOSONG → hapus jadwal sesi ini
                            $kosong = is_array($d)
                                ? (empty($d['shiftId']) && empty($d['customMasuk']))
                                : (empty($d) && $d !== '0');

                            if ($kosong) {
                                $deleted = JadwalRoster::where('user_id', $userId)
                                    ->where('tanggal_dinas', $tanggal)
                                    ->where('sesi', $sesi)
                                    ->delete();

                                if ($deleted) {
                                    $countAbsen += $this->sinkronkanAbsensi((int) $userId, $tanggal, null);
                                }
                                continue;
                            }

                            // ✅ KEY BERISI → tulis jadwal
                            $shiftId = empty($d['customMasuk']) ? $d['shiftId'] : null;

                            $roster = JadwalRoster::updateOrCreate(
                                ['user_id' => $userId, 'tanggal_dinas' => $tanggal, 'sesi' => $sesi],
                                [
                                    'shift_id'          => $shiftId,
                                    'custom_jam_masuk'  => $d['customMasuk'],
                                    'custom_jam_pulang' => $d['customPulang'],
                                    'custom_nama_shift' => $d['customNama'],
                                ]
                            );
                            $countShift++;

                            $countAbsen += $this->sinkronkanAbsensi((int) $userId, $tanggal, $roster);
                        }
                    }
                }
            });

            $namaTersentuh = $validUsers->pluck('name')->implode(', ');
            $skippedCount  = count(array_diff(array_map('intval', array_keys($entries)), $validUserIds));

            return response()->json([
                'success' => true,
                'message' => "Jadwal disimpan ({$countShift} sesi, {$countAbsen} absensi disinkronkan)."
                    . ($namaTersentuh !== '' ? " Pegawai tersentuh: {$namaTersentuh}." : '')
                    . ($skippedCount > 0 ? " {$skippedCount} pegawai di luar wewenang dilewati." : ''),
            ]);
        } catch (\Throwable $e) {
            Log::error('ROSTER-FAIL', ['msg' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan internal saat menyimpan jadwal. Silakan coba lagi.',
            ], 500);
        }
    }

    /** Ambil [jamMasuk, jamPulang] dari payload input (custom atau shift). */
    private function waktuSesiDariInput(array $d, $shiftMap = null): ?array
    {
        if (!empty($d['customMasuk']) && !empty($d['customPulang'])) {
            return [$d['customMasuk'], $d['customPulang']];
        }
        if (!empty($d['shiftId'])) {
            $s = $shiftMap ? ($shiftMap[$d['shiftId']] ?? null) : MasterShift::find($d['shiftId']);
            if ($s) return [(string) $s->jam_masuk, (string) $s->jam_pulang];
        }
        return null;
    }

    public function copyPrevious(Request $request)
    {
        $userLogin = $request->user();
        if (!$userLogin || !$userLogin->canValidasi()) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Fitur ini hanya tersedia untuk role manajemen.',
            ], 403);
        }

        $request->validate([
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|min:2020',
        ]);

        $bulan = (int) $request->bulan;
        $tahun = (int) $request->tahun;

        $allowed   = $this->allowedUnitIds($userLogin);

        $prev       = Carbon::createFromDate($tahun, $bulan, 1)->subMonthNoOverflow();
        $targetDays = Carbon::createFromDate($tahun, $bulan, 1)->daysInMonth;

        $prevRosters = JadwalRoster::with('user')
            ->whereYear('tanggal_dinas', $prev->year)
            ->whereMonth('tanggal_dinas', $prev->month)
            ->whereHas('user', function ($q) use ($allowed) {
                $q->where('role', '!=', 'superadmin');
                if ($allowed !== null) $q->whereIn('unit_kerja_id', $allowed);
            })
            ->get();

        $count = 0;
        DB::transaction(function () use ($prevRosters, $targetDays, $tahun, $bulan, &$count) {
            foreach ($prevRosters as $r) {
                $day = (int) Carbon::parse($r->tanggal_dinas)->day;
                if ($day > $targetDays) continue;

                $tanggalBaru = sprintf('%04d-%02d-%02d', $tahun, $bulan, $day);

                $roster = JadwalRoster::updateOrCreate(
                    ['user_id' => $r->user_id, 'tanggal_dinas' => $tanggalBaru, 'sesi' => $r->sesi],
                    [
                        'shift_id'          => $r->shift_id,
                        'custom_jam_masuk'  => $r->custom_jam_masuk,
                        'custom_jam_pulang' => $r->custom_jam_pulang,
                        'custom_nama_shift' => $r->custom_nama_shift,
                    ]
                );

                $this->sinkronkanAbsensi((int) $r->user_id, $tanggalBaru, $roster);
                $count++;
            }
        });

        return response()->json([
            'success' => true,
            'message' => "Berhasil menyalin {$count} jadwal dari periode sebelumnya.",
        ]);
    }

    private function sinkronkanAbsensi(int $userId, string $tanggal, ?JadwalRoster $roster): int
    {
        if ($roster) {
            [$start, $end] = AbsensiController::jendelaSesi($roster);
        } else {
            $start = Carbon::parse($tanggal)->startOfDay();
            $end   = Carbon::parse($tanggal)->endOfDay();
        }

        $logs = LogAbsensi::where('user_id', $userId)
            ->whereBetween('waktu_masuk', [$start, $end])
            ->get();

        $sesiLain = JadwalRoster::with('shift')
            ->where('user_id', $userId)
            ->where('tanggal_dinas', $tanggal)
            ->when($roster, fn($q) => $q->where('id', '!=', $roster->id))
            ->get();

        foreach ($logs as $log) {
            if (!$roster) {
                $diSesiLain = false;
                foreach ($sesiLain as $o) {
                    [$ws, $we] = AbsensiController::jendelaSesi($o);
                    if ($log->waktu_masuk->gte($ws) && $log->waktu_masuk->lte($we)) {
                        $diSesiLain = true;
                        break;
                    }
                }
                if ($diSesiLain) continue;
            }

            $log->roster_id = $roster?->id;
            $log->save();
            AbsensiController::recalculateStatus($log);
        }

        return $logs->count();
    }
}
