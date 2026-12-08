@extends('layouts.app')
@section('title', 'Rekap Laporan')
@section('page_title', 'Rekap Absensi')

@section('content')
<div class="space-y-5 mb-10">

    {{-- ===== HEADER COMMAND BAR & EXPORT ===== --}}
    <div class="relative bg-gradient-to-br from-[#0b1220] via-slate-900 to-slate-800 rounded-2xl p-5 sm:p-6 shadow-lg shadow-slate-900/10 overflow-hidden text-white border border-slate-700/40">
        <div class="absolute -top-24 -right-24 w-72 h-72 bg-sky-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-16 w-64 h-64 bg-emerald-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-sky-500/15 text-sky-300 border border-sky-400/25 mb-2">
                    <i data-lucide="calendar-range" class="w-3.5 h-3.5"></i>
                    Periode {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} – {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}
                </span>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">
                    Rekap Absensi &amp; Log Payroll
                    @if($unit) <span class="text-sky-300">• {{ $units->firstWhere('id', $unit)?->nama_unit }}</span> @endif
                </h2>
                <p class="text-xs sm:text-sm text-slate-300 mt-1">
                    Ringkasan kehadiran, keterlambatan, bukti foto selfie, serta akumulasi menit lembur &amp; on-call.
                </p>
            </div>

            <div class="flex flex-wrap gap-2.5 shrink-0">
                <a href="/laporan-payroll/excel?tanggal_mulai={{ $tglMulai ?? '' }}&tanggal_selesai={{ $tglSelesai ?? '' }}&unit={{ $unit }}"
                    class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold flex items-center gap-2 shadow-lg shadow-emerald-500/20 transition-all active:scale-95">
                    <i data-lucide="sheet" class="w-4 h-4"></i> Export Excel
                </a>
                <a href="/laporan-payroll/pdf?tanggal_mulai={{ $tglMulai ?? '' }}&tanggal_selesai={{ $tglSelesai ?? '' }}&unit={{ $unit }}"
                    target="_blank"
                    class="bg-rose-500 hover:bg-rose-600 text-white px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold flex items-center gap-2 shadow-lg shadow-rose-500/20 transition-all active:scale-95">
                    <i data-lucide="file-text" class="w-4 h-4"></i> Cetak PDF
                </a>
            </div>
        </div>
    </div>

    {{-- ===== KARTU STATISTIK ===== --}}
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-3.5">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 flex items-center gap-3.5">
            <div class="w-11 h-11 bg-slate-100 text-slate-600 rounded-xl flex items-center justify-center shrink-0">
                <i data-lucide="users" class="w-5 h-5"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Absensi</p>
                <p class="text-2xl font-extrabold text-slate-900 tabular-nums">{{ $stats['total'] }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-emerald-200/70 shadow-xs p-5 flex items-center gap-3.5">
            <div class="w-11 h-11 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center shrink-0">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Tepat Waktu</p>
                <p class="text-2xl font-extrabold text-emerald-600 tabular-nums">{{ $stats['tepat'] }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-rose-200/70 shadow-xs p-5 flex items-center gap-3.5">
            <div class="w-11 h-11 bg-rose-50 text-rose-600 rounded-xl flex items-center justify-center shrink-0">
                <i data-lucide="alarm-clock" class="w-5 h-5"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-rose-600">Terlambat</p>
                <p class="text-2xl font-extrabold text-rose-600 tabular-nums">
                    {{ $stats['terlambat'] }}
                    <span class="text-xs font-bold text-slate-400">({{ $stats['menit_late'] }} mnt)</span>
                </p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-amber-200/70 shadow-xs p-5 flex items-center gap-3.5">
            <div class="w-11 h-11 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center shrink-0">
                <i data-lucide="swap-horizontal-circle" class="w-5 h-5"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-amber-600">Luar Jadwal</p>
                <p class="text-2xl font-extrabold text-amber-600 tabular-nums">{{ $stats['luar'] }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-sky-200/70 shadow-xs p-5 flex items-center gap-3.5 col-span-2 md:col-span-1">
            <div class="w-11 h-11 bg-sky-50 text-sky-600 rounded-xl flex items-center justify-center shrink-0">
                <i data-lucide="timer" class="w-5 h-5"></i>
            </div>
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-sky-600">Jam Lembur</p>
                <p class="text-2xl font-extrabold text-sky-600 tabular-nums">
                    {{ number_format($stats['jam_lembur'], 1) }}
                    <span class="text-xs font-bold text-slate-400">jam</span>
                </p>
            </div>
        </div>
    </div>

    {{-- ===== FILTER TOOLBAR ===== --}}
    <div class="bg-white rounded-2xl shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.06)] border border-slate-200/80 p-5">
        <form method="GET" action="/laporan-payroll" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 items-end">
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" value="{{ $tglMulai ?? '' }}"
                    class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 outline-none focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all">
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Sampai Tanggal</label>
                <input type="date" name="tanggal_selesai" value="{{ $tglSelesai ?? '' }}"
                    class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 outline-none focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all">
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Unit Kerja</label>
                <select name="unit"
                    class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 outline-none focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all">
                    <option value="">Semua Unit</option>
                    @foreach($units as $u)
                    <option value="{{ $u->id }}" {{ $unit==$u->id ? 'selected' : '' }}>{{ $u->nama_unit }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit"
                    class="flex-1 bg-slate-900 hover:bg-slate-800 text-white px-5 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center justify-center gap-2 shadow-sm active:scale-95">
                    <i data-lucide="search" class="w-4 h-4"></i> Terapkan
                </button>
                <a href="/laporan-payroll"
                    class="bg-slate-100 hover:bg-slate-200 text-slate-600 px-4 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center justify-center gap-1.5">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i> Reset
                </a>
            </div>
        </form>
    </div>

    {{-- ===== TABEL REKAP PER KELOMPOK UNIT ===== --}}
    <div class="space-y-5">
        @forelse($logsGrouped as $namaUnit => $groupLogs)
        <div class="bg-white rounded-2xl shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.06)] border border-slate-200/80 overflow-hidden">
            <div class="bg-slate-900 text-white px-6 py-3.5 flex items-center justify-between">
                <h5 class="text-xs sm:text-sm font-bold uppercase tracking-wider flex items-center gap-2">
                    <i data-lucide="building-2" class="w-4 h-4 text-sky-400"></i>
                    {{ $namaUnit }}
                </h5>
                <span class="bg-white/10 border border-white/10 px-3 py-0.5 rounded-full text-xs font-bold tabular-nums">
                    {{ $groupLogs->count() }} absensi
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50/90 text-slate-500 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200/80">
                            <th class="px-4 py-3.5">Nama</th>
                            <th class="px-4 py-3.5">Unit Kerja</th>
                            <th class="px-4 py-3.5">Tanggal</th>
                            <th class="px-4 py-3.5">Masuk</th>
                            <th class="px-4 py-3.5">Keluar</th>
                            <th class="px-4 py-3.5">Durasi</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-4 py-3.5">Telat</th>
                            <th class="px-4 py-3.5">Jarak</th>
                            <th class="px-4 py-3.5">Foto</th>
                            <th class="px-4 py-3.5">Lembur (Mnt)</th>
                            <th class="px-4 py-3.5">On-Call (Mnt)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($groupLogs as $log)
                        @php
                        $nama = $log->user?->name ?? $log->roster?->user?->name ?? '-';
                        $unitNama = $log->user?->unitKerja?->nama_unit ?? $log->roster?->user?->unitKerja?->nama_unit ?? '-';
                        $key = ($log->user_id ?? $log->roster?->user_id) . '|' . optional($log->waktu_masuk)->toDateString();
                        $items = $lemburs->get($key);
                        $mLembur = 0; $mOncall = 0;
                        if ($items) {
                            foreach ($items as $l) {
                                $mnt = (float) ($l->total_jam_lembur ?? 0) * 60;
                                $norm = str_contains(strtolower(str_replace(['-', ' ', '_'], '', $l->jenis_lembur ?? '')), 'oncall');
                                $norm ? $mOncall += $mnt : $mLembur += $mnt;
                            }
                        }
                        $mLembur = (int) round($mLembur);
                        $mOncall = (int) round($mOncall);
                        @endphp
                        <tr class="hover:bg-sky-50/35 transition-colors">
                            <td class="px-4 py-3.5 font-bold text-slate-800 whitespace-nowrap">{{ $nama }}</td>
                            <td class="px-4 py-3.5 text-xs font-semibold text-slate-600">{{ $unitNama }}</td>
                            <td class="px-4 py-3.5 text-xs font-semibold text-slate-600 whitespace-nowrap">{{ optional($log->waktu_masuk)->format('d M Y') ?? '-' }}</td>
                            <td class="px-4 py-3.5 font-mono text-xs font-bold text-slate-700 tabular-nums">{{ optional($log->waktu_masuk)->format('H:i') ?? '-' }}</td>
                            <td class="px-4 py-3.5 font-mono text-xs font-bold text-slate-700 tabular-nums">{{ optional($log->waktu_pulang)->format('H:i') ?? '-' }}</td>
                            <td class="px-4 py-3.5 font-mono text-xs font-semibold text-slate-600 whitespace-nowrap tabular-nums">{{ $log->durasi_kerja ?? '-' }}</td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @php
                                $statusColor = match($log->status_kehadiran) {
                                    'Tepat Waktu' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
                                    'Terlambat' => 'bg-rose-50 text-rose-700 border-rose-200/80',
                                    'Luar Jadwal' => 'bg-amber-50 text-amber-700 border-amber-200/80',
                                    'Tanpa Jadwal' => 'bg-slate-100 text-slate-600 border-slate-200',
                                    default => 'bg-slate-50 text-slate-500 border-slate-200',
                                };
                                @endphp
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $statusColor }}">
                                    {{ $log->status_kehadiran }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-xs font-bold tabular-nums {{ ($log->menit_terlambat ?? 0) > 0 ? 'text-rose-600' : 'text-slate-400' }}">
                                {{ ($log->menit_terlambat ?? 0) > 0 ? $log->menit_terlambat . ' mnt' : '—' }}
                            </td>
                            <td class="px-4 py-3.5 text-xs font-semibold text-slate-600 whitespace-nowrap tabular-nums">{{ $log->jarak !== null ? $log->jarak . ' m' : '-' }}</td>
                            <td class="px-4 py-3.5">
                                @php
                                    $urlMasuk = \App\Services\PrivateMediaUrl::make($log->foto_masuk);
                                    $urlPulang = \App\Services\PrivateMediaUrl::make($log->foto_pulang);
                                @endphp
                                <div class="flex items-center gap-2">
                                    @if($urlMasuk)
                                    <div class="relative group cursor-pointer"
                                        data-url="{{ $urlMasuk }}"
                                        data-title="Foto Masuk - {{ $nama }} ({{ $log->waktu_masuk ? \Carbon\Carbon::parse($log->waktu_masuk)->format('H:i') : '' }})"
                                        onclick="openPhotoModal(this.dataset.url, this.dataset.title)">
                                        <img src="{{ $urlMasuk }}"
                                            alt="Masuk"
                                            loading="lazy" decoding="async"
                                            class="w-9 h-9 rounded-lg object-cover border-2 border-emerald-400 shadow-xs hover:scale-110 transition-transform"
                                            onerror="this.onerror=null; this.parentElement.style.display='none';">
                                        <span class="absolute -bottom-1 -right-1 bg-emerald-600 text-white text-[8px] font-black px-1 rounded shadow">IN</span>
                                    </div>
                                    @endif
                                    @if($urlPulang)
                                    <div class="relative group cursor-pointer"
                                        data-url="{{ $urlPulang }}"
                                        data-title="Foto Pulang - {{ $nama }} ({{ $log->waktu_pulang ? \Carbon\Carbon::parse($log->waktu_pulang)->format('H:i') : '' }})"
                                        onclick="openPhotoModal(this.dataset.url, this.dataset.title)">
                                        <img src="{{ $urlPulang }}"
                                            alt="Pulang"
                                            loading="lazy" decoding="async"
                                            class="w-9 h-9 rounded-lg object-cover border-2 border-orange-400 shadow-xs hover:scale-110 transition-transform"
                                            onerror="this.onerror=null; this.parentElement.style.display='none';">
                                        <span class="absolute -bottom-1 -right-1 bg-orange-600 text-white text-[8px] font-black px-1 rounded shadow">OUT</span>
                                    </div>
                                    @endif
                                    @if(!$urlMasuk && !$urlPulang)
                                    <span class="text-slate-400 text-sm font-semibold">—</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-xs font-bold tabular-nums {{ $mLembur > 0 ? 'text-sky-700' : 'text-slate-400' }} whitespace-nowrap">
                                {{ $mLembur > 0 ? $mLembur . ' mnt' : '—' }}
                            </td>
                            <td class="px-4 py-3.5 text-xs font-bold tabular-nums {{ $mOncall > 0 ? 'text-indigo-700' : 'text-slate-400' }} whitespace-nowrap">
                                {{ $mOncall > 0 ? $mOncall . ' mnt' : '—' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="12" class="px-5 py-10 text-center text-sm text-slate-400 font-semibold">Belum ada data absensi pada unit ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-2xl border border-slate-200/80 p-14 text-center shadow-xs">
            <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                <i data-lucide="calendar-x" class="w-7 h-7"></i>
            </div>
            <p class="text-sm font-bold text-slate-600">Belum ada data absensi</p>
            <p class="text-xs text-slate-400 mt-1">Tidak ditemukan catatan absensi pada rentang tanggal yang dipilih.</p>
        </div>
        @endforelse
    </div>
</div>

{{-- MODAL PREVIEW FOTO ABSENSI --}}
<div id="photoPreviewModal" class="fixed inset-0 z-50 hidden bg-slate-950/75 backdrop-blur-sm flex items-center justify-center p-4" onclick="closePhotoModal()">
    <div class="relative max-w-lg w-full bg-white rounded-2xl overflow-hidden shadow-2xl border border-slate-200/80 p-5 text-center" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
            <h4 id="photoModalTitle" class="text-sm font-extrabold text-slate-800">Preview Foto Absensi</h4>
            <button type="button" onclick="closePhotoModal()" class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition-colors">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <img id="photoModalImage" src="" alt="Preview" class="w-full max-h-[70vh] object-contain rounded-xl mx-auto border border-slate-100 bg-slate-50">
        <div class="mt-4 flex justify-end">
            <a id="photoModalDownload" href="" target="_blank" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition-all">Buka Tab Baru &nearr;</a>
        </div>
    </div>
</div>

<script>
    if (typeof lucide !== 'undefined') lucide.createIcons();

    function openPhotoModal(url, title) {
        document.getElementById('photoModalImage').src = url;
        document.getElementById('photoModalTitle').innerText = title || 'Preview Foto Absensi';
        document.getElementById('photoModalDownload').href = url;
        document.getElementById('photoPreviewModal').classList.remove('hidden');
    }

    function closePhotoModal() {
        document.getElementById('photoPreviewModal').classList.add('hidden');
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closePhotoModal();
    });
</script>
@endsection
