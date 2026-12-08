@extends('layouts.app')
@section('title', 'Matriks Roster')
@section('page_title', 'Roster Jadwal Operasional')

@section('content')
@php
$palette = [
    'bg-sky-100 text-sky-800',
    'bg-amber-100 text-amber-800',
    'bg-violet-100 text-violet-800',
    'bg-emerald-100 text-emerald-800',
    'bg-rose-100 text-rose-800',
    'bg-indigo-100 text-indigo-800',
    'bg-teal-100 text-teal-800',
    'bg-orange-100 text-orange-800',
];
$shiftStyle = [];
foreach ($shifts as $i => $s) {
    $shiftStyle[$s->id] = $palette[$i % count($palette)];
}
$shiftMap = ['' => ['label' => 'Libur', 'cls' => 'bg-slate-100 text-slate-400']];
foreach ($shifts as $s) {
    $shiftMap[(string) $s->id] = [
        'label' => \Illuminate\Support\Str::limit($s->nama_shift, 10),
        'full' => $s->nama_shift,
        'cls' => $shiftStyle[$s->id],
        'jam' => substr((string) $s->jam_masuk, 0, 5) . '–' . substr((string) $s->jam_pulang, 0, 5),
    ];
}
$totalPegawaiRoster = $stafGrouped->flatten(1)->count();
@endphp

<div class="space-y-5 mb-10">

    {{-- ===== HEADER PERIODE (COMMAND BAR) ===== --}}
    <div class="relative bg-gradient-to-br from-[#0b1220] via-slate-900 to-slate-800 rounded-2xl p-5 sm:p-6 shadow-lg shadow-slate-900/10 overflow-hidden text-white border border-slate-700/40">
        <div class="absolute -top-24 -right-24 w-72 h-72 bg-sky-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-16 w-64 h-64 bg-purple-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-1.5">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-sky-500/15 text-sky-300 border border-sky-400/25">
                        <i data-lucide="calendar-days" class="w-3.5 h-3.5"></i>
                        Matriks Jadwal
                    </span>
                    <span class="text-[11px] font-bold bg-white/10 text-slate-200 px-2.5 py-0.5 rounded-full border border-white/10 tabular-nums">
                        {{ $totalPegawaiRoster }} Pegawai • {{ $shifts->count() }} Shift
                    </span>
                </div>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">
                    Periode: {{ \Carbon\Carbon::createFromDate($tahun, $bulan)->translatedFormat('F Y') }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-300 mt-1">
                    Mode cat cepat: pilih shift di palet lalu klik / tahan-geser pada sel matriks untuk mengisi jadwal.
                </p>
            </div>

            <form method="GET" action="/roster" class="flex flex-wrap items-center gap-2.5 shrink-0">
                <select name="bulan"
                    class="bg-slate-900/80 border border-white/20 rounded-xl text-xs sm:text-sm font-bold text-white focus:ring-2 focus:ring-sky-500/40 px-4 py-2.5 outline-none cursor-pointer">
                    @for($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}" {{ $bulan==$i ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}</option>
                    @endfor
                </select>
                <select name="tahun"
                    class="bg-slate-900/80 border border-white/20 rounded-xl text-xs sm:text-sm font-bold text-white focus:ring-2 focus:ring-sky-500/40 px-4 py-2.5 outline-none cursor-pointer tabular-nums">
                    @for($i = date('Y') - 1; $i <= date('Y') + 1; $i++)
                    <option value="{{ $i }}" {{ $tahun==$i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
                <button type="submit"
                    class="bg-sky-500 hover:bg-sky-600 text-white px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold shadow-md shadow-sky-500/20 transition-all active:scale-95 flex items-center gap-2">
                    <i data-lucide="filter" class="w-4 h-4"></i> Terapkan
                </button>
            </form>
        </div>
    </div>

    {{-- ===== WORKBENCH PANEL: PALET SHIFT + NAVIGASI + MATRIKS ===== --}}
    <div class="bg-white rounded-2xl shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.06)] border border-slate-200/80 p-5 sm:p-6">

        {{-- TOOLBAR PALET SHIFT & ALAT BANTU --}}
        <div class="mb-4 p-4 rounded-2xl border border-slate-200/80 bg-slate-50/70 flex flex-wrap items-center gap-2.5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 mr-1">Palet Shift:</span>

            {{-- Chip Libur --}}
            <button type="button" data-shift=""
                class="shift-chip px-3.5 py-2 rounded-xl text-xs font-bold border border-slate-200 bg-slate-100 text-slate-500 transition-all active:scale-95">
                Libur / Kosong
            </button>

            {{-- Chip setiap shift --}}
            @foreach($shifts as $s)
            <button type="button" data-shift="{{ $s->id }}"
                class="shift-chip px-3.5 py-1.5 rounded-xl text-xs font-bold border border-slate-200/80 {{ $shiftStyle[$s->id] }} transition-all active:scale-95 text-center">
                {{ $s->nama_shift }}
                <span class="block text-[10px] font-mono font-semibold opacity-75 mt-0.5 tabular-nums">
                    {{ substr((string) $s->jam_masuk, 0, 5) }}–{{ substr((string) $s->jam_pulang, 0, 5) }}
                </span>
            </button>
            @endforeach

            <div class="flex items-center gap-1.5 bg-white px-2.5 py-1.5 rounded-xl border border-slate-200/80">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 mr-1">Sesi:</span>
                <button type="button" data-sesi="1"
                    class="sesi-btn px-3 py-1 rounded-lg text-xs font-bold border border-slate-200 bg-slate-900 text-white">1</button>
                <button type="button" data-sesi="2"
                    class="sesi-btn px-3 py-1 rounded-lg text-xs font-bold border border-slate-200 bg-white text-slate-600 hover:bg-slate-100">2</button>
            </div>

            <div class="lg:ml-auto flex flex-wrap gap-2">
                <button type="button" id="btnCustomShift"
                    class="px-3.5 py-2 rounded-xl text-xs font-bold bg-gradient-to-r from-purple-600 to-fuchsia-600 text-white hover:from-purple-700 hover:to-fuchsia-700 shadow-xs transition-all active:scale-95 flex items-center gap-1.5">
                    <i data-lucide="edit" class="w-3.5 h-3.5"></i> Shift Custom
                </button>
                <button type="button" id="btnCopyPrev"
                    class="px-3.5 py-2 rounded-xl text-xs font-bold bg-slate-900 text-white hover:bg-slate-800 shadow-xs transition-all active:scale-95 flex items-center gap-1.5">
                    <i data-lucide="copy" class="w-3.5 h-3.5"></i> Salin Bulan Lalu
                </button>
                <button type="button" id="btnClear"
                    class="px-3.5 py-2 rounded-xl text-xs font-bold bg-white text-rose-600 border border-rose-200 hover:bg-rose-50 transition-all active:scale-95 flex items-center gap-1.5">
                    <i data-lucide="eraser" class="w-3.5 h-3.5"></i> Bersihkan Semua
                </button>
            </div>
        </div>

        <p class="text-[11px] text-slate-500 font-medium mb-3 flex flex-wrap items-center gap-x-2 gap-y-1">
            <span class="inline-flex items-center gap-1 font-bold text-sky-600"><i data-lucide="sparkles" class="w-3.5 h-3.5"></i> Tips:</span>
            <span><b>Klik / tahan &amp; geser</b> sel = cat jadwal</span>
            <span>•</span>
            <span><b>Klik nama pegawai</b> = isi penuh 1 baris</span>
            <span>•</span>
            <span><b>Klik nomor tanggal</b> = isi penuh 1 kolom</span>
            <span>•</span>
            <span><b>Shift Custom</b> = jam manual</span>
        </p>

        <div id="shift-info"
            class="hidden mb-4 px-4 py-2.5 rounded-xl bg-sky-50 border border-sky-200 text-xs font-semibold text-sky-800">
        </div>

        {{-- TOOLBAR NAVIGASI UNIT, PENCARIAN & MINGGU --}}
        <div class="mb-4 flex flex-col gap-3">
            <div class="flex flex-wrap items-center gap-1.5" id="unitTabs">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 mr-1">Unit:</span>
                <button type="button" data-unit="all"
                    class="unit-tab px-3 py-1.5 rounded-xl text-xs font-bold border border-slate-200 bg-slate-900 text-white transition-colors">
                    Semua Unit
                </button>
                @foreach($stafGrouped as $namaUnit => $groupStaf)
                <button type="button" data-unit="{{ $namaUnit }}"
                    class="unit-tab px-3 py-1.5 rounded-xl text-xs font-bold border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 transition-colors">
                    {{ $namaUnit }} <span class="opacity-65 tabular-nums">({{ $groupStaf->count() }})</span>
                </button>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="relative w-full sm:w-64">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="text" id="cariPegawai" placeholder="Cari nama pegawai..."
                        class="w-full pl-9 pr-4 py-2 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-semibold text-slate-700 outline-none focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all">
                </div>

                <div class="flex flex-wrap items-center gap-1.5" id="weekNav">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 mr-1">Tanggal:</span>
                </div>
            </div>
        </div>

        {{-- ===== MATRIKS ROSTER ===== --}}
        <form action="{{ url('/roster/bulk-store') }}" method="POST" id="rosterForm">
            @csrf
            <div class="overflow-auto max-h-[70vh] border border-slate-200/80 rounded-2xl shadow-xs">
                <table class="min-w-full border-separate border-spacing-0">
                    <thead>
                        <tr>
                            <th
                                class="sticky top-0 left-0 z-40 bg-slate-950 text-white px-5 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider w-64 shadow-[4px_4px_15px_-3px_rgba(0,0,0,0.3)] border-b border-slate-800">
                                Nama Pegawai
                            </th>
                            @for($i = 1; $i <= $jumlahHari; $i++)
                                @php
                                $dateStr = $tahun . '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT) . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);
                                $carbonTgl = \Carbon\Carbon::createFromDate($tahun, $bulan, $i);
                                $libur = $liburMap[$dateStr] ?? null;
                                $isWeekend = $carbonTgl->isWeekend();

                                if ($libur && $libur['jenis'] === 'nasional') {
                                    $headBg = 'bg-rose-600'; $labelTxt = 'LIBUR'; $labelCls = 'text-rose-100';
                                    $tooltip = 'LIBUR NASIONAL: ' . $libur['nama'];
                                } elseif ($libur && $libur['jenis'] === 'cuti_bersama') {
                                    $headBg = 'bg-purple-600'; $labelTxt = 'CUTI'; $labelCls = 'text-purple-100';
                                    $tooltip = 'CUTI BERSAMA: ' . $libur['nama'];
                                } elseif ($isWeekend) {
                                    $headBg = 'bg-amber-500'; $labelTxt = $carbonTgl->isoWeekday() === 6 ? 'SAB' : 'MIN';
                                    $labelCls = 'text-amber-50';
                                    $tooltip = 'Akhir pekan';
                                } else {
                                    $headBg = 'bg-slate-800'; $labelTxt = null; $labelCls = '';
                                    $tooltip = 'Hari kerja';
                                }
                                @endphp
                                <th data-date="{{ $dateStr }}" data-day="{{ $i }}"
                                    class="col-head sticky top-0 z-30 {{ $headBg }} hover:brightness-110 text-white px-2 py-2.5 text-center text-xs font-bold uppercase tracking-wider min-w-[84px] border-l border-slate-700/50 cursor-pointer transition-all tabular-nums"
                                    title="{{ $tooltip }} — klik untuk isi penuh kolom {{ $i }}">
                                    {{ $i }}
                                    @if($labelTxt)
                                    <span class="block text-[9px] font-extrabold {{ $labelCls }} mt-0.5 leading-tight">{{ $labelTxt }}</span>
                                    @endif
                                </th>
                            @endfor
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        @forelse($stafGrouped as $namaUnit => $groupStaf)
                        {{-- Baris Header Kelompok Unit --}}
                        <tr class="unit-head" data-unit="{{ $namaUnit }}">
                            <td colspan="{{ $jumlahHari + 1 }}"
                                class="bg-slate-900 text-white px-5 py-2.5 text-xs font-bold uppercase tracking-wider border-y border-slate-800">
                                {{ $namaUnit }}
                                <span class="ml-2 bg-white/10 px-2.5 py-0.5 rounded-full text-[10px] font-bold tabular-nums">
                                    {{ $groupStaf->count() }} pegawai
                                </span>
                            </td>
                        </tr>

                        {{-- Baris Staf --}}
                        @foreach($groupStaf as $pegawai)
                        <tr class="staff-row" data-unit="{{ $namaUnit }}" data-name="{{ mb_strtolower($pegawai->name) }}">
                            <td data-user="{{ $pegawai->id }}"
                                class="row-head sticky left-0 z-20 bg-white hover:bg-sky-50/70 px-5 py-2 whitespace-nowrap text-sm font-bold text-slate-800 border-b border-r border-slate-200/80 shadow-[4px_0_12px_-4px_rgba(15,23,42,0.08)] cursor-pointer transition-colors"
                                title="Klik untuk isi penuh baris {{ $pegawai->name }}">
                                {{ $pegawai->name }}
                                <span class="block text-[10px] font-semibold text-slate-400">{{ $namaUnit }}</span>
                            </td>
                            @for($i = 1; $i <= $jumlahHari; $i++)
                                @php
                                $tanggalSekarang = $tahun . '-' . str_pad($bulan, 2, '0', STR_PAD_LEFT) . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);
                                $cocokTgl = fn ($r) => \Carbon\Carbon::parse($r->tanggal_dinas)->format('Y-m-d') === $tanggalSekarang;
                                $r1 = $pegawai->rosters->first(fn ($r) => $cocokTgl($r) && (int) $r->sesi === 1);
                                $r2 = $pegawai->rosters->first(fn ($r) => $cocokTgl($r) && (int) $r->sesi === 2);

                                $fmtSesi = fn ($r) => $r
                                    ? substr((string) ($r->custom_jam_masuk ?? $r->shift?->jam_masuk), 0, 5) . '–' . substr((string) ($r->custom_jam_pulang ?? $r->shift?->jam_pulang), 0, 5)
                                    : null;
                                $t1 = $fmtSesi($r1);
                                $t2 = $fmtSesi($r2);

                                $cls1 = $r1
                                    ? ($r1->custom_jam_masuk ? 'bg-purple-100 text-purple-800' : ($shiftStyle[$r1->shift_id] ?? 'bg-slate-100 text-slate-600'))
                                    : ($r2
                                        ? ($r2->custom_jam_masuk ? 'bg-purple-100 text-purple-800' : ($shiftStyle[$r2->shift_id] ?? 'bg-slate-100 text-slate-600'))
                                        : 'bg-slate-100 text-slate-400');
                                @endphp
                                <td class="p-0 border-b border-l border-slate-100" data-day="{{ $i }}">
                                    <div class="roster-cell h-11 flex flex-col items-center justify-center text-[10px] font-mono font-bold tabular-nums cursor-pointer select-none {{ $cls1 }}"
                                        data-user="{{ $pegawai->id }}" data-date="{{ $tanggalSekarang }}"
                                        data-shift="{{ $r1?->shift_id ?? '' }}"
                                        data-custom="{{ $r1 && $r1->custom_jam_masuk ? 1 : 0 }}"
                                        data-c1-masuk="{{ $r1?->custom_jam_masuk }}"
                                        data-c1-pulang="{{ $r1?->custom_jam_pulang }}"
                                        data-c1-nama="{{ $r1?->custom_nama_shift }}"
                                        data-shift2="{{ $r2?->shift_id ?? '' }}"
                                        data-custom2="{{ $r2 && $r2->custom_jam_masuk ? 1 : 0 }}"
                                        data-c2-masuk="{{ $r2?->custom_jam_masuk }}"
                                        data-c2-pulang="{{ $r2?->custom_jam_pulang }}"
                                        data-c2-nama="{{ $r2?->custom_nama_shift }}">
                                        <span class="line1 leading-tight">{{ $t1 ?? '—' }}</span>
                                        @if($t2)
                                        <span class="line2 leading-tight text-[8px] opacity-80">②{{ $t2 }}</span>
                                        @endif
                                    </div>
                                </td>
                            @endfor
                        </tr>
                        @endforeach
                        @empty
                        <tr>
                            <td colspan="{{ $jumlahHari + 1 }}"
                                class="px-6 py-12 text-center text-sm font-bold text-slate-400">
                                Tidak ada unit yang Anda kelola.<br>
                                <span class="text-xs font-medium">Silakan centang "Unit yang Dikelola" pada menu Hak Akses / Data Pegawai terlebih dahulu.</span>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-3 border-t border-slate-100">
                <div class="flex flex-wrap items-center gap-4 text-[11px] font-semibold text-slate-500">
                    <span class="flex items-center gap-1.5"><span class="w-3.5 h-3.5 rounded bg-slate-800"></span> Hari Kerja</span>
                    <span class="flex items-center gap-1.5"><span class="w-3.5 h-3.5 rounded bg-amber-500"></span> Sabtu / Minggu</span>
                    <span class="flex items-center gap-1.5"><span class="w-3.5 h-3.5 rounded bg-rose-600"></span> Libur Nasional</span>
                    <span class="flex items-center gap-1.5"><span class="w-3.5 h-3.5 rounded bg-purple-600"></span> Cuti Bersama</span>
                    <span class="flex items-center gap-1.5"><span class="w-3.5 h-3.5 rounded bg-purple-100 border border-purple-300"></span> Shift Custom</span>
                </div>

                <button type="submit"
                    class="bg-sky-600 hover:bg-sky-700 text-white px-7 py-3 rounded-xl text-sm font-bold shadow-lg shadow-sky-600/20 transition-all active:scale-95 flex items-center justify-center gap-2 shrink-0">
                    <i data-lucide="cloud-upload" class="w-4 h-4"></i> Simpan &amp; Publikasikan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ===== MODAL SHIFT CUSTOM ===== --}}
<div id="customShiftModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200/80 w-full max-w-md p-6">
        <div class="flex items-center gap-3 pb-3 border-b border-slate-100 mb-4">
            <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center shrink-0">
                <i data-lucide="palette" class="w-5 h-5"></i>
            </div>
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Shift Custom</h3>
                <p class="text-xs text-slate-500">Untuk jadwal khusus di luar palet shift standar.</p>
            </div>
        </div>

        <div class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5">Nama Shift (opsional)</label>
                <input type="text" id="customNamaShift" placeholder="Contoh: Jaga Siang Khusus"
                    class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-semibold text-slate-700 outline-none focus:bg-white focus:ring-2 focus:ring-purple-500/20 focus:border-purple-500">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Jam Masuk <span class="text-rose-500">*</span></label>
                    <input type="time" id="customJamMasuk"
                        class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-semibold text-slate-700 outline-none focus:bg-white focus:ring-2 focus:ring-purple-500/20 focus:border-purple-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5">Jam Pulang <span class="text-rose-500">*</span></label>
                    <input type="time" id="customJamPulang"
                        class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-semibold text-slate-700 outline-none focus:bg-white focus:ring-2 focus:ring-purple-500/20 focus:border-purple-500">
                </div>
            </div>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="button" id="btnCancelCustom"
                class="flex-1 px-4 py-2.5 rounded-xl text-sm font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-all">
                Batal
            </button>
            <button type="button" id="btnSaveCustom"
                class="flex-1 px-4 py-2.5 rounded-xl text-sm font-bold bg-gradient-to-r from-purple-600 to-fuchsia-600 text-white hover:from-purple-700 hover:to-fuchsia-700 transition-all">
                Aktifkan &amp; Cat
            </button>
        </div>
    </div>
</div>

{{-- Penampung data untuk JavaScript --}}
<div id="roster-data" class="hidden" data-bulan="{{ $bulan }}" data-tahun="{{ $tahun }}" data-days="{{ $jumlahHari }}"
    data-copy-url="{{ url('/roster/copy-previous') }}" data-shift-map='@json($shiftMap)'></div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const dataEl = document.getElementById('roster-data');
        const SHIFT_MAP = JSON.parse(dataEl.dataset.shiftMap);
        const BULAN = parseInt(dataEl.dataset.bulan, 10);
        const TAHUN = parseInt(dataEl.dataset.tahun, 10);
        const COPY_URL = dataEl.dataset.copyUrl;
        const TOTAL_DAYS = parseInt(dataEl.dataset.days || '31', 10);

        let activeShift = '';
        let painting = false;
        let activeSesi = '1';
        let customActive = false;
        let customData = null;

        const chips = document.querySelectorAll('.shift-chip');
        const infoBox = document.getElementById('shift-info');
        const btnCustom = document.getElementById('btnCustomShift');

        function escapeHtml(value) {
            return String(value ?? '-')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        const ALL_CELL_CLASSES = ['bg-purple-100', 'text-purple-800'];
        Object.values(SHIFT_MAP).forEach(function (m) {
            m.cls.split(' ').forEach(function (c) { ALL_CELL_CLASSES.push(c); });
        });

        function setActiveShift(value) {
            activeShift = value;
            chips.forEach(function (c) {
                c.classList.remove('ring-2', 'ring-sky-500', 'ring-offset-1', 'scale-[1.03]');
                if (c.dataset.shift === value) c.classList.add('ring-2', 'ring-sky-500', 'ring-offset-1', 'scale-[1.03]');
            });

            if (infoBox) {
                const key = (value === '' || value === null || value === undefined) ? '' : String(value);
                const info = SHIFT_MAP[key];
                if (key === '' || !info) {
                    infoBox.classList.add('hidden');
                } else {
                    infoBox.classList.remove('hidden');
                    infoBox.innerHTML = 'Shift Aktif: <b>' + escapeHtml(info.full) + '</b> &nbsp;•&nbsp; Jam Dinas: <b>' + escapeHtml(info.jam || '-') + '</b>';
                }
            }
        }

        function resetCustom() {
            customActive = false;
            customData = null;
            btnCustom.classList.remove('ring-2', 'ring-purple-400', 'ring-offset-1', 'scale-[1.03]');
        }

        chips.forEach(function (chip) {
            chip.addEventListener('click', function () {
                resetCustom();
                setActiveShift(chip.dataset.shift);
            });
        });

        const sesiBtns = document.querySelectorAll('.sesi-btn');
        sesiBtns.forEach(function (b) {
            b.addEventListener('click', function () {
                activeSesi = b.dataset.sesi;
                sesiBtns.forEach(function (x) {
                    x.className = 'sesi-btn px-3 py-1 rounded-lg text-xs font-bold border border-slate-200 ' +
                        (x.dataset.sesi === activeSesi ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 hover:bg-slate-100');
                });
                if (infoBox) {
                    infoBox.classList.remove('hidden');
                    infoBox.innerHTML = 'Mode cat: <b>SESI ' + escapeHtml(activeSesi) + '</b> — klik / geser sel untuk mengisi jadwal sesi ini.';
                }
            });
        });

        if (chips.length > 0) { setActiveShift(chips[0].dataset.shift); } else { setActiveShift(''); }

        function addHidden(parent, name, value) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = name;
            input.value = value;
            parent.appendChild(input);
        }

        function readSesi(cell, sesi) {
            const suf = (sesi === 1) ? '' : '2';
            const key = cell.dataset['shift' + suf] ?? '';
            const isCst = cell.dataset['custom' + suf] === '1';

            if (isCst) {
                const m = cell.dataset['c' + sesi + 'Masuk'];
                const p = cell.dataset['c' + sesi + 'Pulang'];
                if (!m) return null;
                return { text: m.slice(0, 5) + '–' + p.slice(0, 5), cls: 'bg-purple-100 text-purple-800' };
            }
            if (key === '') return null;
            const info = SHIFT_MAP[key];
            return info ? { text: info.jam || info.label, cls: info.cls } : null;
        }

        function renderCell(cell) {
            const s1 = readSesi(cell, 1);
            const s2 = readSesi(cell, 2);

            const l2old = cell.querySelector('.line2');
            if (l2old) l2old.remove();

            let l1 = cell.querySelector('.line1');
            if (!l1) {
                l1 = document.createElement('span');
                l1.className = 'line1 leading-tight';
                cell.appendChild(l1);
            }
            l1.textContent = s1 ? s1.text : (s2 ? s2.text : '—');

            if (s1 && s2) {
                const sp = document.createElement('span');
                sp.className = 'line2 leading-tight text-[8px] opacity-80';
                sp.textContent = '②' + s2.text;
                cell.appendChild(sp);
            }

            ALL_CELL_CLASSES.forEach(function (c) { cell.classList.remove(c); });
            const base = s1 || s2;
            if (base) {
                base.cls.split(' ').forEach(function (c) { cell.classList.add(c); });
            } else {
                SHIFT_MAP[''].cls.split(' ').forEach(function (c) { cell.classList.add(c); });
            }
        }

        function syncInputs(cell) {
            const parent = cell.parentElement;
            const uid = cell.dataset.user;
            const date = cell.dataset.date;

            parent.querySelectorAll('input[type="hidden"]').forEach(function (i) { i.remove(); });

            if (cell.dataset.custom === '1' && cell.dataset.c1Masuk) {
                addHidden(parent, 'roster[' + uid + '][' + date + '][shift_id]', '');
                addHidden(parent, 'roster[' + uid + '][' + date + '][custom_jam_masuk]', cell.dataset.c1Masuk);
                addHidden(parent, 'roster[' + uid + '][' + date + '][custom_jam_pulang]', cell.dataset.c1Pulang);
                addHidden(parent, 'roster[' + uid + '][' + date + '][custom_nama_shift]', cell.dataset.c1Nama || '');
            } else {
                addHidden(parent, 'roster[' + uid + '][' + date + ']', cell.dataset.shift || '');
            }

            if (cell.dataset.custom2 === '1' && cell.dataset.c2Masuk) {
                addHidden(parent, 'roster2[' + uid + '][' + date + '][shift_id]', '');
                addHidden(parent, 'roster2[' + uid + '][' + date + '][custom_jam_masuk]', cell.dataset.c2Masuk);
                addHidden(parent, 'roster2[' + uid + '][' + date + '][custom_jam_pulang]', cell.dataset.c2Pulang);
                addHidden(parent, 'roster2[' + uid + '][' + date + '][custom_nama_shift]', cell.dataset.c2Nama || '');
            } else {
                addHidden(parent, 'roster2[' + uid + '][' + date + ']', cell.dataset.shift2 || '');
            }
        }

        function styleCell(cell, shiftId) {
            const suf = (activeSesi === '1') ? '' : '2';

            if (customActive && customData) {
                cell.dataset['shift' + suf] = '';
                cell.dataset['custom' + suf] = '1';
                cell.dataset['c' + activeSesi + 'Masuk'] = customData.jam_masuk;
                cell.dataset['c' + activeSesi + 'Pulang'] = customData.jam_pulang;
                cell.dataset['c' + activeSesi + 'Nama'] = customData.nama;
            } else {
                const key = (shiftId === '' || shiftId === null || shiftId === undefined) ? '' : String(shiftId);
                cell.dataset['shift' + suf] = key;
                cell.dataset['custom' + suf] = '0';
                if (activeSesi === '1') {
                    delete cell.dataset.c1Masuk; delete cell.dataset.c1Pulang; delete cell.dataset.c1Nama;
                } else {
                    delete cell.dataset.c2Masuk; delete cell.dataset.c2Pulang; delete cell.dataset.c2Nama;
                }
            }

            syncInputs(cell);
            renderCell(cell);
        }

        function resetCell(cell) {
            cell.dataset.shift = ''; cell.dataset.custom = '0';
            cell.dataset.shift2 = ''; cell.dataset.custom2 = '0';
            delete cell.dataset.c1Masuk; delete cell.dataset.c1Pulang; delete cell.dataset.c1Nama;
            delete cell.dataset.c2Masuk; delete cell.dataset.c2Pulang; delete cell.dataset.c2Nama;
            syncInputs(cell);
            renderCell(cell);
        }

        document.addEventListener('mousedown', function (e) {
            const cell = e.target.closest('.roster-cell');
            if (cell) {
                e.preventDefault();
                painting = true;
                styleCell(cell, activeShift);
            }
        });
        document.addEventListener('mouseover', function (e) {
            if (!painting) return;
            const cell = e.target.closest('.roster-cell');
            if (cell) styleCell(cell, activeShift);
        });
        window.addEventListener('mouseup', function () { painting = false; });

        document.querySelectorAll('.row-head').forEach(function (head) {
            head.addEventListener('click', function () {
                document.querySelectorAll('.roster-cell[data-user="' + head.dataset.user + '"]')
                    .forEach(function (cell) { styleCell(cell, activeShift); });
            });
        });

        document.querySelectorAll('.col-head').forEach(function (head) {
            head.addEventListener('click', function () {
                document.querySelectorAll('.roster-cell[data-date="' + head.dataset.date + '"]')
                    .forEach(function (cell) { styleCell(cell, activeShift); });
            });
        });

        document.getElementById('btnClear').addEventListener('click', async function () {
            const conf = await Swal.fire({
                icon: 'warning',
                title: 'Bersihkan Semua?',
                text: 'Seluruh jadwal pada matriks ini akan diubah menjadi Libur (belum disimpan ke database).',
                showCancelButton: true,
                confirmButtonText: 'Ya, Bersihkan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#EF4444'
            });
            if (!conf.isConfirmed) return;
            resetCustom();
            document.querySelectorAll('.roster-cell').forEach(function (cell) { resetCell(cell); });
        });

        document.getElementById('btnCopyPrev').addEventListener('click', async function () {
            const conf = await Swal.fire({
                icon: 'question',
                title: 'Salin Bulan Lalu?',
                text: 'Jadwal periode sebelumnya akan disalin ke periode ini (tanggal yang sama), termasuk shift custom. Jadwal yang sudah ada akan ditimpa.',
                showCancelButton: true,
                confirmButtonText: 'Ya, Salin',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#3B82F6'
            });
            if (!conf.isConfirmed) return;

            Swal.fire({ title: 'Menyalin...', allowOutsideClick: false, didOpen: function () { Swal.showLoading(); } });

            try {
                const response = await fetch(COPY_URL, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({ bulan: BULAN, tahun: TAHUN })
                });
                const result = await response.json();

                if (response.ok && result.success) {
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: result.message, confirmButtonColor: '#3B82F6' })
                        .then(function () { window.location.reload(); });
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: result.message || 'Terjadi kesalahan.', confirmButtonColor: '#EF4444' });
                }
            } catch (err) {
                Swal.fire({ icon: 'error', title: 'Kesalahan Jaringan', text: 'Tidak dapat terhubung ke server.', confirmButtonColor: '#EF4444' });
            }
        });

        const customModal = document.getElementById('customShiftModal');
        const btnCancelCustom = document.getElementById('btnCancelCustom');
        const btnSaveCustom = document.getElementById('btnSaveCustom');
        const customNama = document.getElementById('customNamaShift');
        const customMasuk = document.getElementById('customJamMasuk');
        const customPulang = document.getElementById('customJamPulang');

        btnCustom.addEventListener('click', function () {
            customModal.classList.remove('hidden');
            customModal.classList.add('flex');
            customNama.value = '';
            customMasuk.value = '';
            customPulang.value = '';
        });

        btnCancelCustom.addEventListener('click', function () {
            customModal.classList.add('hidden');
            customModal.classList.remove('flex');
        });

        btnSaveCustom.addEventListener('click', function () {
            if (!customMasuk.value || !customPulang.value) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Jam wajib diisi',
                    text: 'Jam masuk dan jam pulang harus diisi.',
                    confirmButtonColor: '#3B82F6'
                });
                return;
            }

            customData = {
                nama: customNama.value.trim() || 'Custom',
                jam_masuk: customMasuk.value,
                jam_pulang: customPulang.value,
            };
            customActive = true;

            chips.forEach(function (c) { c.classList.remove('ring-2', 'ring-sky-500', 'ring-offset-1', 'scale-[1.03]'); });
            btnCustom.classList.add('ring-2', 'ring-purple-400', 'ring-offset-1', 'scale-[1.03]');

            if (infoBox) {
                infoBox.classList.remove('hidden');
                infoBox.innerHTML = '<b>Shift Custom Aktif:</b> ' + escapeHtml(customData.nama) +
                    ' &nbsp;•&nbsp; Jam: <b>' + escapeHtml(customData.jam_masuk) + '–' + escapeHtml(customData.jam_pulang) + '</b>' +
                    ' &nbsp;— klik / geser sel untuk mengecat.';
            }

            customModal.classList.add('hidden');
            customModal.classList.remove('flex');
        });

        const form = document.getElementById('rosterForm');
        if (form) {
            form.addEventListener('submit', async function (e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Menyimpan Jadwal...',
                    text: 'Sistem sedang memproses matriks roster ke database.',
                    allowOutsideClick: false,
                    didOpen: function () { Swal.showLoading(); }
                });

                try {
                    const formData = new FormData(form);
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                        },
                        body: formData
                    });

                    const result = await response.json();

                    if (response.ok && result.success) {
                        Swal.fire({ icon: 'success', title: 'Tersimpan!', text: result.message, confirmButtonColor: '#3B82F6' })
                            .then(function () { window.location.reload(); });
                    } else {
                        Swal.fire({ icon: 'error', title: 'Gagal Menyimpan', text: result.message, confirmButtonColor: '#EF4444' });
                    }
                } catch (error) {
                    Swal.fire({ icon: 'error', title: 'Kesalahan Jaringan', text: 'Tidak dapat terhubung ke server.', confirmButtonColor: '#EF4444' });
                }
            });
        }

        const unitTabs = document.querySelectorAll('.unit-tab');
        const unitHeads = document.querySelectorAll('tr.unit-head');
        const staffRows = document.querySelectorAll('tr.staff-row');
        const dayEls = document.querySelectorAll('[data-day]');
        const weekNav = document.getElementById('weekNav');
        const searchBox = document.getElementById('cariPegawai');

        let activeUnit = 'all';
        let activeWeek = 'all';
        let query = '';

        (function buildWeeks() {
            const mk = (val, label) => {
                const b = document.createElement('button');
                b.type = 'button';
                b.dataset.week = val;
                b.textContent = label;
                b.className = 'week-btn px-3 py-1.5 rounded-xl text-xs font-bold border border-slate-200 transition-colors ' +
                    (val === 'all' ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 hover:bg-slate-100');
                return b;
            };
            weekNav.appendChild(mk('all', 'Semua'));
            for (let s = 1; s <= TOTAL_DAYS; s += 7) {
                const e = Math.min(s + 6, TOTAL_DAYS);
                weekNav.appendChild(mk(s + '-' + e, s + '–' + e));
            }
        })();

        function applyViewFilters() {
            unitHeads.forEach(function (tr) {
                const unitMatch = (activeUnit === 'all' || tr.dataset.unit === activeUnit);
                tr.style.display = query ? 'none' : (unitMatch ? '' : 'none');
            });

            staffRows.forEach(function (tr) {
                const okUnit = (activeUnit === 'all' || tr.dataset.unit === activeUnit);
                const okName = !query || (tr.dataset.name || '').includes(query);
                tr.style.display = (okUnit && okName) ? '' : 'none';
            });

            let lo = 1, hi = TOTAL_DAYS;
            if (activeWeek !== 'all') {
                const p = activeWeek.split('-');
                lo = parseInt(p[0], 10);
                hi = parseInt(p[1], 10);
            }

            dayEls.forEach(function (el) {
                const d = parseInt(el.dataset.day, 10);
                el.style.display = (activeWeek === 'all' || (d >= lo && d <= hi)) ? '' : 'none';
            });
        }

        unitTabs.forEach(function (b) {
            b.addEventListener('click', function () {
                activeUnit = b.dataset.unit;
                unitTabs.forEach(function (x) {
                    x.className = 'unit-tab px-3 py-1.5 rounded-xl text-xs font-bold border border-slate-200 transition-colors ' +
                        (x.dataset.unit === activeUnit ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 hover:bg-slate-100');
                });
                applyViewFilters();
            });
        });

        weekNav.addEventListener('click', function (e) {
            const b = e.target.closest('.week-btn');
            if (!b) return;
            activeWeek = b.dataset.week;
            weekNav.querySelectorAll('.week-btn').forEach(function (x) {
                x.className = 'week-btn px-3 py-1.5 rounded-xl text-xs font-bold border border-slate-200 transition-colors ' +
                    (x.dataset.week === activeWeek ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 hover:bg-slate-100');
            });
            applyViewFilters();
        });

        if (searchBox) {
            searchBox.addEventListener('input', function () {
                query = searchBox.value.trim().toLowerCase();
                applyViewFilters();
            });
        }

    });
</script>
@endsection
