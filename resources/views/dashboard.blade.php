@extends('layouts.app')
@section('title', 'Dashboard')
@section('page_title', 'Ringkasan Dashboard')

@push('styles')
<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(6px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fadeIn 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
</style>
@endpush

@section('content')
{{-- Notifikasi Sukses / Pesan --}}
@if(session('success'))
<div class="bg-emerald-50/90 backdrop-blur-sm border border-emerald-200 text-emerald-800 px-5 py-3 rounded-2xl text-sm mb-5 flex items-center justify-between shadow-sm animate-fade-in">
    <div class="flex items-center gap-3">
        <div class="w-8 h-8 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0 shadow-sm shadow-emerald-500/30">
            <i data-lucide="check" class="w-4 h-4"></i>
        </div>
        <span class="font-semibold">{{ session('success') }}</span>
    </div>
    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 text-lg leading-none">&times;</button>
</div>
@endif

@if(session('error'))
<div class="bg-rose-50/90 backdrop-blur-sm border border-rose-200 text-rose-800 px-5 py-3 rounded-2xl text-sm mb-5 flex items-center justify-between shadow-sm animate-fade-in">
    <div class="flex items-center gap-3">
        <div class="w-8 h-8 rounded-xl bg-rose-500 text-white flex items-center justify-center shrink-0 shadow-sm shadow-rose-500/30">
            <i data-lucide="alert-circle" class="w-4 h-4"></i>
        </div>
        <span class="font-semibold">{{ session('error') }}</span>
    </div>
    <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-800 text-lg leading-none">&times;</button>
</div>
@endif

<div x-data="{ activeTab: 'operasional' }">
    {{-- ===== 1. COMPACT EXECUTIVE HEADER BAR ===== --}}
    <div class="relative bg-gradient-to-br from-slate-900 via-slate-800 to-primary rounded-2xl p-4 sm:p-5 shadow-lg shadow-slate-900/10 mb-5 overflow-hidden text-white border border-slate-700/40">
        <div class="absolute -top-24 -right-24 w-72 h-72 bg-accent/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-16 w-64 h-64 bg-emerald-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col xl:flex-row xl:items-center justify-between gap-4">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2 mb-1.5">
                    <span class="inline-flex items-center gap-1.5 bg-white/10 border border-white/15 px-2.5 py-0.5 rounded-full text-[11px] font-semibold text-emerald-300">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        ROSES Executive
                    </span>
                    <span class="text-[11px] font-bold uppercase tracking-wider bg-white/10 text-slate-200 px-2 py-0.5 rounded-md border border-white/10">
                        {{ $userLogin->role }}
                    </span>
                    @if($canSeeManagement)
                    <span id="kk-scope" class="text-[11px] font-bold text-sky-300 bg-sky-500/15 border border-sky-400/20 px-2.5 py-0.5 rounded-full">
                        {{ $scopeLabel }}
                    </span>
                    @endif
                </div>

                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white truncate">
                    {{ $salam }}, {{ $userLogin->name }}
                </h2>
                <p class="text-xs text-slate-300 mt-0.5 flex flex-wrap items-center gap-x-3 gap-y-1">
                    <span class="inline-flex items-center gap-1.5">
                        <i data-lucide="calendar" class="w-3.5 h-3.5 text-accent"></i>
                        {{ \Carbon\Carbon::parse($hariIni)->translatedFormat('l, d F Y') }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-emerald-300 font-mono font-bold tabular-nums">
                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                        <span id="live-clock">--:--:--</span> WIB
                    </span>
                </p>
            </div>

            {{-- Kontrol Filter Unit, Tab Switcher, & Live Refresh --}}
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                @if($canSeeManagement && $availableUnits->count() > 1)
                <form method="GET" action="{{ route('dashboard') }}" class="flex items-center">
                    <select name="unit_id" onchange="this.form.submit()"
                        aria-label="Filter Unit Kerja"
                        class="bg-slate-900/70 hover:bg-slate-900 text-white text-xs font-semibold border border-white/20 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-accent cursor-pointer">
                        <option value="">Semua Unit ({{ $availableUnits->count() }})</option>
                        @foreach($availableUnits as $uOpt)
                        <option value="{{ $uOpt->id }}" {{ (int) ($unitFilter ?? 0) === (int) $uOpt->id ? 'selected' : '' }}>
                            {{ $uOpt->nama_unit }}
                        </option>
                        @endforeach
                    </select>
                </form>
                @endif

                @if($canSeeManagement)
                <div class="inline-flex items-center gap-2 bg-white/10 border border-white/15 rounded-xl px-3 py-1.5 text-xs">
                    <span class="text-slate-300 hidden sm:inline">Diperbarui <strong id="kk-updated-at" class="text-white tabular-nums">{{ $lastUpdatedTime }}</strong> WIB</span>
                    <button type="button" id="btn-refresh-stats" title="Segarkan Data Realtime"
                        class="p-1 rounded-lg bg-white/10 hover:bg-white/20 text-white transition-all">
                        <i data-lucide="rotate-cw" class="w-3.5 h-3.5"></i>
                    </button>
                </div>
                @endif

                @if($canSeeManagement && !$userLogin->isSuperadmin())
                <div class="inline-flex bg-slate-900/60 p-1 rounded-xl border border-white/15 text-xs font-bold">
                    <button type="button" @click="activeTab = 'operasional'"
                        :class="activeTab === 'operasional' ? 'bg-accent text-white shadow-sm' : 'text-slate-300 hover:text-white'"
                        class="px-3 py-1.5 rounded-lg transition-all">
                        Operasional RS
                    </button>
                    <button type="button" @click="activeTab = 'pribadi'"
                        :class="activeTab === 'pribadi' ? 'bg-accent text-white shadow-sm' : 'text-slate-300 hover:text-white'"
                        class="px-3 py-1.5 rounded-lg transition-all">
                        Presensi Saya
                    </button>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ===== 2. TAB OPERASIONAL MANAJEMEN ===== --}}
    @if($canSeeManagement)
    <div x-show="activeTab === 'operasional'" id="kk-section" class="space-y-6">

        {{-- ACTION CENTER (Tugas Mendesak & On-Call Aktif) --}}
        @if($pendingLemburCount > 0 || $pendingPengambilanCount > 0 || $activeOnCallList->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5 animate-fade-in">
            @if($pendingLemburCount > 0)
            <a href="{{ route('laporan-payroll.lembur', ['tab' => 'dibayar']) }}"
                class="group bg-amber-50/90 hover:bg-amber-100/80 border border-amber-200 rounded-2xl p-3.5 flex items-center justify-between gap-3 transition-all shadow-xs">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-sm">
                        <i data-lucide="bell-ring" class="w-4 h-4"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-extrabold text-slate-900 truncate">Validasi Lembur</p>
                        <p class="text-[11px] text-amber-800 font-medium">
                            <strong id="ac-pending-lembur" class="tabular-nums">{{ $pendingLemburCount }}</strong> pengajuan menunggu
                        </p>
                    </div>
                </div>
                <i data-lucide="chevron-right" class="w-4 h-4 text-amber-600 group-hover:translate-x-0.5 transition-transform shrink-0"></i>
            </a>
            @endif

            @if($pendingPengambilanCount > 0)
            <a href="{{ route('laporan-payroll.lembur', ['tab' => 'pengambilan']) }}"
                class="group bg-indigo-50/90 hover:bg-indigo-100/80 border border-indigo-200 rounded-2xl p-3.5 flex items-center justify-between gap-3 transition-all shadow-xs">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                        <i data-lucide="hourglass" class="w-4 h-4"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-extrabold text-slate-900 truncate">Validasi Bank Jam</p>
                        <p class="text-[11px] text-indigo-800 font-medium">
                            <strong id="ac-pending-ambil" class="tabular-nums">{{ $pendingPengambilanCount }}</strong> klaim waktu menunggu
                        </p>
                    </div>
                </div>
                <i data-lucide="chevron-right" class="w-4 h-4 text-indigo-600 group-hover:translate-x-0.5 transition-transform shrink-0"></i>
            </a>
            @endif

            @if($activeOnCallList->isNotEmpty())
            <a href="{{ route('monitoring.index') }}"
                class="group bg-sky-50/90 hover:bg-sky-100/80 border border-sky-200 rounded-2xl p-3.5 flex items-center justify-between gap-3 transition-all shadow-xs">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-sky-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                        <i data-lucide="phone-call" class="w-4 h-4"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-extrabold text-slate-900 truncate">
                            On-Call Aktif (<span id="ac-oncall-count" class="tabular-nums">{{ $activeOnCallList->count() }}</span>)
                        </p>
                        <p class="text-[11px] text-sky-800 font-medium truncate">
                            {{ $activeOnCallList->first()['nama'] }} ({{ $activeOnCallList->first()['unit'] }} • {{ $activeOnCallList->first()['mulai'] }})
                        </p>
                    </div>
                </div>
                <i data-lucide="chevron-right" class="w-4 h-4 text-sky-600 group-hover:translate-x-0.5 transition-transform shrink-0"></i>
            </a>
            @endif
        </div>
        @endif

        {{-- 6 METRIC CARDS (Shift-Aware & Active-Employee Scoped) --}}
        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4">
            {{-- Total Staf Aktif --}}
            <button type="button" data-kk="total"
                class="kk-card group text-left bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-sm hover:shadow-md hover:border-slate-300 hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3 w-full">
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Staf Aktif</span>
                    <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 group-hover:bg-slate-200 transition-colors">
                        <i data-lucide="users" class="w-4 h-4"></i>
                    </div>
                </div>
                <div>
                    <p class="text-2xl sm:text-3xl font-black text-slate-900 tabular-nums" id="kk-total">{{ $summary['total'] ?? 0 }}</p>
                    <p class="text-[11px] text-slate-400 font-medium mt-1 flex items-center gap-1">
                        <span>Pegawai aktif</span>
                        <i data-lucide="chevron-right" class="w-3 h-3 text-slate-400 group-hover:translate-x-0.5 transition-transform"></i>
                    </p>
                </div>
            </button>

            {{-- Jadwal Dinas Hari Ini --}}
            <button type="button" data-kk="dinas"
                class="kk-card group text-left bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-sm hover:shadow-md hover:border-sky-300 hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3 w-full">
                    <span class="text-[11px] font-bold text-sky-600 uppercase tracking-wider">Jadwal Dinas</span>
                    <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0 group-hover:bg-sky-100 transition-colors">
                        <i data-lucide="calendar-check" class="w-4 h-4"></i>
                    </div>
                </div>
                <div>
                    <p class="text-2xl sm:text-3xl font-black text-sky-700 tabular-nums" id="kk-dinas">{{ $summary['dinas'] ?? 0 }}</p>
                    <p class="text-[11px] text-sky-600 font-medium mt-1 flex items-center gap-1">
                        <span>Shift terjadwal</span>
                        <i data-lucide="chevron-right" class="w-3 h-3 text-sky-400 group-hover:translate-x-0.5 transition-transform"></i>
                    </p>
                </div>
            </button>

            {{-- Sudah Hadir --}}
            <button type="button" data-kk="hadir"
                class="kk-card group text-left bg-white rounded-2xl p-4 sm:p-5 border border-emerald-100/90 shadow-sm hover:shadow-md hover:border-emerald-300 hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3 w-full">
                    <span class="text-[11px] font-bold text-emerald-600 uppercase tracking-wider">Sudah Hadir</span>
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 group-hover:bg-emerald-100 transition-colors">
                        <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                    </div>
                </div>
                <div>
                    <div class="flex items-baseline gap-2">
                        <p class="text-2xl sm:text-3xl font-black text-emerald-600 tabular-nums" id="kk-hadir">{{ $summary['hadir'] ?? 0 }}</p>
                        <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200/80 px-1.5 py-0.5 rounded tabular-nums" id="kk-persen-label">
                            {{ $summary['persen'] ?? 0 }}%
                        </span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-1.5 mt-2 overflow-hidden">
                        <div id="kk-progress-bar" class="bg-emerald-500 h-1.5 rounded-full transition-all duration-500" style="width: {{ min(100, $summary['persen'] ?? 0) }}%"></div>
                    </div>
                </div>
            </button>

            {{-- Terlambat --}}
            <button type="button" data-kk="terlambat"
                class="kk-card group text-left bg-white rounded-2xl p-4 sm:p-5 border border-amber-100/90 shadow-sm hover:shadow-md hover:border-amber-300 hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3 w-full">
                    <span class="text-[11px] font-bold text-amber-600 uppercase tracking-wider">Terlambat</span>
                    <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 group-hover:bg-amber-100 transition-colors">
                        <i data-lucide="clock-alert" class="w-4 h-4"></i>
                    </div>
                </div>
                <div>
                    <p class="text-2xl sm:text-3xl font-black text-amber-600 tabular-nums" id="kk-terlambat">{{ $summary['terlambat'] ?? 0 }}</p>
                    <p class="text-[11px] text-amber-700/80 font-medium mt-1 flex items-center gap-1">
                        <span>Masuk lewat jam</span>
                        <i data-lucide="chevron-right" class="w-3 h-3 text-amber-400 group-hover:translate-x-0.5 transition-transform"></i>
                    </p>
                </div>
            </button>

            {{-- Belum Absen (Shift Berjalan) + Pill Shift Mendatang --}}
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-rose-100/90 shadow-sm hover:shadow-md hover:border-rose-300 hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between">
                <button type="button" data-kk="belum_aktif" class="kk-card group text-left w-full">
                    <div class="flex items-center justify-between mb-3 w-full">
                        <span class="text-[11px] font-bold text-rose-500 uppercase tracking-wider">Belum Absen</span>
                        <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center shrink-0 group-hover:bg-rose-100 transition-colors">
                            <i data-lucide="user-x" class="w-4 h-4"></i>
                        </div>
                    </div>
                    <p class="text-2xl sm:text-3xl font-black text-rose-500 tabular-nums" id="kk-belum-aktif">{{ $summary['belum_aktif'] ?? 0 }}</p>
                    <p class="text-[11px] text-rose-600/80 font-medium mt-0.5 flex items-center gap-1">
                        <span>Shift berjalan</span>
                        <i data-lucide="chevron-right" class="w-3 h-3 text-rose-400 group-hover:translate-x-0.5 transition-transform"></i>
                    </p>
                </button>
                <button type="button" data-kk="belum_mendatang" id="kk-belum-mendatang-btn"
                    class="kk-card mt-2 inline-flex items-center gap-1 text-[10px] font-bold text-slate-500 hover:text-sky-700 bg-slate-100 hover:bg-sky-50 px-2 py-0.5 rounded-full w-fit transition-colors">
                    +<span id="kk-belum-mendatang" class="tabular-nums">{{ $summary['belum_mendatang'] ?? 0 }}</span> shift mendatang
                </button>
            </div>

            {{-- Tidak Dinas / Libur --}}
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3 w-full">
                    <span class="text-[11px] font-bold text-indigo-500 uppercase tracking-wider">Tidak Dinas</span>
                    <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-500 flex items-center justify-center shrink-0">
                        <i data-lucide="moon" class="w-4 h-4"></i>
                    </div>
                </div>
                <div>
                    <p class="text-2xl sm:text-3xl font-black text-indigo-600 tabular-nums" id="kk-libur">{{ $summary['tidak_dinas'] ?? 0 }}</p>
                    <p class="text-[11px] text-indigo-600/70 font-medium mt-1">Status Libur / Off</p>
                </div>
            </div>
        </div>

        {{-- WORKSPACE UTAMA 12 KOLOM --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            {{-- KOLOM KIRI (8/12): TREN 7 HARI + AKTIVITAS TERKINI --}}
            <div class="lg:col-span-8 space-y-6">
                {{-- Grafik Tren Kehadiran 7 Hari Terakhir --}}
                <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-sm">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                        <div>
                            <h4 class="font-extrabold text-slate-900 text-sm sm:text-base flex items-center gap-2">
                                <i data-lucide="bar-chart-3" class="w-4 h-4 text-accent"></i>
                                Tren Kehadiran 7 Hari Terakhir
                            </h4>
                            <p class="text-xs text-slate-400 mt-0.5">Perbandingan jumlah staf tepat waktu, terlambat, dan tidak/belum hadir per hari dinas.</p>
                        </div>
                        <a href="{{ route('laporan-payroll.index', $unitFilter ? ['unit' => $unitFilter] : []) }}"
                            class="text-xs font-bold text-accent hover:text-blue-700 inline-flex items-center gap-1 shrink-0">
                            <span>Detail Laporan</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                    <div class="relative h-56 sm:h-64">
                        <canvas id="trend7Chart"></canvas>
                        <div id="trend7Fallback" class="hidden h-full items-center justify-center text-xs text-slate-400">
                            Grafik membutuhkan koneksi CDN Chart.js atau belum ada jadwal 7 hari terakhir.
                        </div>
                    </div>
                </div>

                {{-- Aktivitas Presensi Terkini Hari Ini --}}
                <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                            <div class="flex items-center gap-2.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                <h4 class="font-extrabold text-slate-900 text-sm sm:text-base">Aktivitas Presensi Terkini Hari Ini</h4>
                            </div>
                            <a href="{{ route('monitoring.index') }}" class="text-xs font-bold text-accent hover:text-blue-700 flex items-center gap-1 transition-colors">
                                <span>Layar Monitoring</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>

                        <div id="recent-activity-container">
                            @if($recentAbsensiFormatted->isEmpty())
                            <div class="text-center py-10 text-slate-400">
                                <div class="w-12 h-12 bg-slate-50 text-slate-300 rounded-2xl flex items-center justify-center mx-auto mb-2.5">
                                    <i data-lucide="clock" class="w-6 h-6"></i>
                                </div>
                                <p class="text-sm font-semibold text-slate-600">Belum ada absensi yang tercatat hari ini</p>
                                <p class="text-xs text-slate-400 mt-1">Data kedatangan akan otomatis tampil saat staf melakukan clock-in.</p>
                            </div>
                            @else
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-xs">
                                    <thead>
                                        <tr class="text-slate-400 uppercase font-semibold border-b border-slate-100">
                                            <th class="py-2 pr-3">Pegawai</th>
                                            <th class="py-2 px-3">Unit & Shift</th>
                                            <th class="py-2 px-3 text-center">Masuk / Pulang</th>
                                            <th class="py-2 pl-3 text-right">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-50">
                                        @foreach($recentAbsensiFormatted as $item)
                                        <tr class="hover:bg-slate-50/70 transition-colors">
                                            <td class="py-2.5 pr-3">
                                                <div class="flex items-center gap-2.5">
                                                    @if($item['foto_profil'])
                                                    <img src="{{ $item['foto_profil'] }}" alt="{{ $item['nama'] }}"
                                                        class="w-8 h-8 rounded-full object-cover border border-slate-200 shrink-0">
                                                    @else
                                                    <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-700 font-bold flex items-center justify-center text-xs shrink-0 border border-slate-200">
                                                        {{ $item['inisial'] }}
                                                    </div>
                                                    @endif
                                                    <div class="min-w-0">
                                                        <p class="font-bold text-slate-900 truncate max-w-[160px] sm:max-w-[210px]">{{ $item['nama'] }}</p>
                                                        <p class="text-[10px] text-slate-400">NIK: {{ $item['nik'] }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-2.5 px-3">
                                                <p class="font-medium text-slate-700 truncate max-w-[150px]">{{ $item['unit'] }}</p>
                                                <span class="inline-block bg-slate-100 text-slate-600 text-[10px] font-semibold px-2 py-0.5 rounded mt-0.5">
                                                    {{ $item['shift'] }}
                                                </span>
                                            </td>
                                            <td class="py-2.5 px-3 text-center font-mono font-bold text-slate-800 tabular-nums whitespace-nowrap">
                                                <span>{{ $item['waktu_masuk'] }}</span>
                                                <span class="text-slate-300 mx-0.5">/</span>
                                                <span class="{{ $item['waktu_pulang'] ? 'text-indigo-600' : 'text-slate-400 font-normal' }}">{{ $item['waktu_pulang'] ?? '--:--' }}</span>
                                            </td>
                                            <td class="py-2.5 pl-3 text-right whitespace-nowrap">
                                                @if($item['is_telat'])
                                                <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-700 border border-amber-200/80 px-2 py-0.5 rounded-full text-[10px] font-bold">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                    Telat {{ $item['menit_terlambat'] }}m
                                                </span>
                                                @else
                                                <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 border border-emerald-200/80 px-2 py-0.5 rounded-full text-[10px] font-bold">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                    Tepat Waktu
                                                </span>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 mt-3 flex items-center justify-between text-xs text-slate-400">
                        <span>Auto-refresh tiap 60 detik</span>
                        <a href="{{ route('monitoring.index') }}" class="font-semibold text-slate-600 hover:text-slate-900">
                            Buka Pantauan Lengkap &rarr;
                        </a>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN (4/12): TINGKAT KEHADIRAN, PERFORMA UNIT, & PINTASAN --}}
            <div class="lg:col-span-4 space-y-6">
                {{-- Widget Tingkat Kehadiran Dinas --}}
                <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-sm">
                    <h4 class="font-extrabold text-slate-900 text-sm mb-3 flex items-center gap-2">
                        <i data-lucide="pie-chart" class="w-4 h-4 text-emerald-600"></i>
                        Tingkat Kehadiran Dinas
                    </h4>

                    @php
                        $dinasVal = $summary['dinas'] ?? 0;
                        $hadirVal = $summary['hadir'] ?? 0;
                        $tepatVal = $summary['tepat_waktu'] ?? 0;
                        $telatVal = $summary['terlambat'] ?? 0;
                        $belumAktifVal = $summary['belum_aktif'] ?? 0;
                        $mendatangVal = $summary['belum_mendatang'] ?? 0;
                    @endphp

                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-semibold text-slate-500">Hadir / Target Dinas</span>
                        <span id="widget-persen-target" class="text-xs font-black text-slate-800 tabular-nums">{{ $hadirVal }} / {{ $dinasVal }} Orang</span>
                    </div>

                    <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden flex mb-4">
                        <div id="widget-bar-tepat" class="bg-emerald-500 h-full transition-all duration-500" style="width: {{ $dinasVal > 0 ? round(($tepatVal / $dinasVal) * 100, 1) : 0 }}%" title="Tepat Waktu"></div>
                        <div id="widget-bar-telat" class="bg-amber-400 h-full transition-all duration-500" style="width: {{ $dinasVal > 0 ? round(($telatVal / $dinasVal) * 100, 1) : 0 }}%" title="Terlambat"></div>
                        <div id="widget-bar-belum" class="bg-rose-400 h-full transition-all duration-500" style="width: {{ $dinasVal > 0 ? round(($belumAktifVal / $dinasVal) * 100, 1) : 0 }}%" title="Belum Absen (Shift Aktif)"></div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100 text-center">
                        <div class="bg-emerald-50/70 rounded-xl p-2 border border-emerald-100">
                            <p class="text-[10px] uppercase font-bold text-emerald-700">Tepat Waktu</p>
                            <p id="widget-tepat" class="text-base font-black text-emerald-700 tabular-nums">{{ $tepatVal }}</p>
                        </div>
                        <div class="bg-amber-50/70 rounded-xl p-2 border border-amber-100">
                            <p class="text-[10px] uppercase font-bold text-amber-700">Terlambat</p>
                            <p id="widget-telat" class="text-base font-black text-amber-700 tabular-nums">{{ $telatVal }}</p>
                        </div>
                        <div class="bg-rose-50/70 rounded-xl p-2 border border-rose-100">
                            <p class="text-[10px] uppercase font-bold text-rose-600">Belum (Aktif)</p>
                            <p id="widget-belum-aktif" class="text-base font-black text-rose-600 tabular-nums">{{ $belumAktifVal }}</p>
                        </div>
                        <div class="bg-sky-50/70 rounded-xl p-2 border border-sky-100">
                            <p class="text-[10px] uppercase font-bold text-sky-700">Mendatang</p>
                            <p id="widget-mendatang" class="text-base font-black text-sky-700 tabular-nums">{{ $mendatangVal }}</p>
                        </div>
                    </div>
                </div>

                {{-- Panel Performa Kehadiran per Unit (Multi-Unit / Global) --}}
                @if($unitPerformance->isNotEmpty())
                <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-sm">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="font-extrabold text-slate-900 text-sm flex items-center gap-2">
                            <i data-lucide="building-2" class="w-4 h-4 text-sky-600"></i>
                            Kehadiran per Unit Hari Ini
                        </h4>
                        @if($unitFilter)
                        <a href="{{ route('dashboard') }}" class="text-[11px] font-bold text-accent hover:underline">Reset Filter</a>
                        @endif
                    </div>
                    <div class="space-y-3 max-h-64 overflow-y-auto pr-1">
                        @foreach($unitPerformance as $up)
                        <a href="{{ route('dashboard', ['unit_id' => $up['unit_id']]) }}"
                            class="block p-2.5 rounded-xl border {{ (int) ($unitFilter ?? 0) === (int) $up['unit_id'] ? 'border-accent bg-sky-50/60' : 'border-slate-100 hover:border-slate-200 hover:bg-slate-50/70' }} transition-all">
                            <div class="flex items-center justify-between gap-2 text-xs mb-1.5">
                                <span class="font-bold text-slate-800 truncate">{{ $up['nama_unit'] }}</span>
                                <span class="font-mono font-bold text-slate-600 shrink-0 tabular-nums">{{ $up['hadir'] }}/{{ $up['dinas'] }} ({{ $up['persen'] }}%)</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden mb-1.5">
                                <div class="bg-emerald-500 h-1.5 rounded-full" style="width: {{ min(100, $up['persen']) }}%"></div>
                            </div>
                            <div class="flex items-center justify-between text-[10px] font-semibold">
                                <span class="{{ $up['terlambat'] > 0 ? 'text-amber-600' : 'text-slate-400' }}">Telat: {{ $up['terlambat'] }}</span>
                                <span class="{{ $up['belum_aktif'] > 0 ? 'text-rose-600' : 'text-slate-400' }}">Belum (Aktif): {{ $up['belum_aktif'] }}</span>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Pintasan Cepat Operasional --}}
                <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-sm">
                    <h4 class="font-extrabold text-slate-900 text-sm mb-3 flex items-center gap-2">
                        <i data-lucide="zap" class="w-4 h-4 text-amber-500"></i>
                        Pintasan Cepat Operasional
                    </h4>

                    <div class="grid grid-cols-2 gap-2.5">
                        <a href="{{ route('roster.index') }}" class="group p-3 rounded-2xl bg-slate-50 hover:bg-sky-50 border border-slate-100 hover:border-sky-200 transition-all">
                            <div class="w-8 h-8 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center mb-2 group-hover:scale-105 transition-transform">
                                <i data-lucide="calendar-days" class="w-4 h-4"></i>
                            </div>
                            <p class="font-bold text-slate-900 text-xs group-hover:text-sky-700">Roster Dinas</p>
                            <p class="text-[10px] text-slate-400 mt-0.5">Kelola jadwal</p>
                        </a>

                        <a href="{{ route('monitoring.index') }}" class="group p-3 rounded-2xl bg-slate-50 hover:bg-emerald-50 border border-slate-100 hover:border-emerald-200 transition-all">
                            <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center mb-2 group-hover:scale-105 transition-transform">
                                <i data-lucide="monitor" class="w-4 h-4"></i>
                            </div>
                            <p class="font-bold text-slate-900 text-xs group-hover:text-emerald-700">Monitoring</p>
                            <p class="text-[10px] text-slate-400 mt-0.5">Cek selfie & GPS</p>
                        </a>

                        <a href="{{ route('laporan-payroll.index') }}" class="group p-3 rounded-2xl bg-slate-50 hover:bg-indigo-50 border border-slate-100 hover:border-indigo-200 transition-all">
                            <div class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center mb-2 group-hover:scale-105 transition-transform">
                                <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
                            </div>
                            <p class="font-bold text-slate-900 text-xs group-hover:text-indigo-700">Rekap Absensi</p>
                            <p class="text-[10px] text-slate-400 mt-0.5">Excel & PDF</p>
                        </a>

                        <a href="{{ route('laporan-payroll.lembur') }}" class="group p-3 rounded-2xl bg-slate-50 hover:bg-amber-50 border border-slate-100 hover:border-amber-200 transition-all">
                            <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center mb-2 group-hover:scale-105 transition-transform">
                                <i data-lucide="clock-3" class="w-4 h-4"></i>
                            </div>
                            <p class="font-bold text-slate-900 text-xs group-hover:text-amber-700">Rekap Lembur</p>
                            <p class="text-[10px] text-slate-400 mt-0.5">Validasi & Bank Jam</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ===== 3. TAB PRESENSI PRIBADI SAYA (Disembunyikan untuk Superadmin) ===== --}}
    @if(!$userLogin->isSuperadmin())
    <div @if($canSeeManagement) x-show="activeTab === 'pribadi'" x-cloak @endif class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                    <i data-lucide="user-check" class="w-5 h-5 text-accent"></i>
                    Jadwal & Riwayat Presensi Saya
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Informasi penugasan shift dan akumulasi kehadiran pribadi Anda bulan berjalan.</p>
            </div>
            <span class="text-xs font-bold text-slate-500 bg-white border border-slate-200 px-3 py-1 rounded-full">
                Bulan: {{ \Carbon\Carbon::parse($hariIni)->translatedFormat('F Y') }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            {{-- Kartu Shift Hari Ini --}}
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Shift Hari Ini</span>
                    <span class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center">
                        <i data-lucide="calendar" class="w-4 h-4"></i>
                    </span>
                </div>
                @if($myJadwalHariIni)
                    <div>
                        <h4 class="text-lg font-black text-slate-900">{{ $myJadwalHariIni->custom_nama_shift ?: ($myJadwalHariIni->shift?->nama_shift ?? 'Shift Terjadwal') }}</h4>
                        <p class="text-xs text-slate-500 font-mono mt-0.5">
                            Jam: {{ $myJadwalHariIni->custom_jam_masuk ?? ($myJadwalHariIni->shift?->jam_masuk ?? '-') }} - {{ $myJadwalHariIni->custom_jam_pulang ?? ($myJadwalHariIni->shift?->jam_pulang ?? '-') }} WIB
                        </p>
                    </div>
                    <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-400">Status Presensi:</span>
                        @if($myJadwalHariIni->logAbsensi && $myJadwalHariIni->logAbsensi->waktu_masuk)
                            <span class="font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                                Masuk {{ optional($myJadwalHariIni->logAbsensi->waktu_masuk)->format('H:i') }}
                            </span>
                        @else
                            <span class="font-bold text-rose-500 bg-rose-50 px-2 py-0.5 rounded-full border border-rose-200">
                                Belum Clock-In
                            </span>
                        @endif
                    </div>
                @else
                    <div>
                        <h4 class="text-base font-extrabold text-slate-700">Tidak Ada Jadwal / Off</h4>
                        <p class="text-xs text-slate-400 mt-0.5">Hari ini Anda tidak tercatat memiliki jadwal dinas aktif.</p>
                    </div>
                    <div class="mt-3 pt-3 border-t border-slate-100 text-xs text-slate-400 font-medium">
                        Status: <span class="font-bold text-indigo-600">Libur / Lepas Dinas</span>
                    </div>
                @endif
            </div>

            {{-- Kartu Shift Besok --}}
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Jadwal Besok</span>
                    <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <i data-lucide="clock-forward" class="w-4 h-4"></i>
                    </span>
                </div>
                @if($myJadwalBesok)
                    <div>
                        <h4 class="text-lg font-black text-slate-900">{{ $myJadwalBesok->custom_nama_shift ?: ($myJadwalBesok->shift?->nama_shift ?? 'Shift Terjadwal') }}</h4>
                        <p class="text-xs text-slate-500 font-mono mt-0.5">
                            Jam: {{ $myJadwalBesok->custom_jam_masuk ?? ($myJadwalBesok->shift?->jam_masuk ?? '-') }} - {{ $myJadwalBesok->custom_jam_pulang ?? ($myJadwalBesok->shift?->jam_pulang ?? '-') }} WIB
                        </p>
                    </div>
                    <div class="mt-3 pt-3 border-t border-slate-100 text-xs text-slate-500">
                        Bersiap untuk jadwal dinas besok hari.
                    </div>
                @else
                    <div>
                        <h4 class="text-base font-extrabold text-slate-700">Libur / Belum Dibuat</h4>
                        <p class="text-xs text-slate-400 mt-0.5">Tidak ada jadwal tercatat untuk besok.</p>
                    </div>
                    <div class="mt-3 pt-3 border-t border-slate-100 text-xs text-slate-400 font-medium">
                        Status: <span class="font-bold text-slate-600">Off / Bebas Tugas</span>
                    </div>
                @endif
            </div>

            {{-- Kartu Akumulasi Bulan Ini --}}
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Akumulasi Saya Bulan Ini</span>
                    <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <i data-lucide="award" class="w-4 h-4"></i>
                    </span>
                </div>
                <div class="grid grid-cols-3 gap-2 text-center">
                    <div class="bg-slate-50 rounded-xl p-2 border border-slate-100">
                        <p class="text-[10px] font-bold text-slate-500 uppercase">Hadir</p>
                        <p class="text-base font-black text-emerald-600 tabular-nums">{{ $myRekap['hadir'] }} <span class="text-[10px] font-normal text-slate-400">hr</span></p>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-2 border border-slate-100">
                        <p class="text-[10px] font-bold text-slate-500 uppercase">Telat</p>
                        <p class="text-base font-black text-amber-600 tabular-nums">{{ $myRekap['telat'] }} <span class="text-[10px] font-normal text-slate-400">mnt</span></p>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-2 border border-slate-100">
                        <p class="text-[10px] font-bold text-slate-500 uppercase">Lembur</p>
                        <p class="text-base font-black text-sky-600 tabular-nums">{{ round($myRekap['lembur'], 1) }} <span class="text-[10px] font-normal text-slate-400">jam</span></p>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-t border-slate-100 text-[11px] text-slate-400 text-center">
                    Data presensi pribadi terverifikasi
                </div>
            </div>
        </div>

        @if($myRecentAbsensi->isNotEmpty())
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <h4 class="font-extrabold text-slate-900 text-sm mb-3 flex items-center gap-2">
                <i data-lucide="history" class="w-4 h-4 text-slate-400"></i>
                Riwayat 5 Presensi Terakhir Saya
            </h4>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-slate-400 uppercase font-semibold border-b border-slate-100">
                            <th class="py-2 pr-3">Tanggal</th>
                            <th class="py-2 px-3">Shift</th>
                            <th class="py-2 px-3 text-center">Masuk</th>
                            <th class="py-2 px-3 text-center">Pulang</th>
                            <th class="py-2 pl-3 text-right">Status Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($myRecentAbsensi as $abs)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-2.5 pr-3 font-semibold text-slate-800">
                                {{ optional($abs->tanggal_dinas ?? $abs->waktu_masuk)->translatedFormat('d M Y') }}
                            </td>
                            <td class="py-2.5 px-3 text-slate-600">
                                {{ $abs->roster?->custom_nama_shift ?: ($abs->roster?->shift?->nama_shift ?? '-') }}
                            </td>
                            <td class="py-2.5 px-3 text-center font-mono font-medium text-slate-700 tabular-nums">
                                {{ optional($abs->waktu_masuk)->format('H:i') ?? '-' }}
                            </td>
                            <td class="py-2.5 px-3 text-center font-mono font-medium text-slate-700 tabular-nums">
                                {{ optional($abs->waktu_pulang)->format('H:i') ?? '-' }}
                            </td>
                            <td class="py-2.5 pl-3 text-right">
                                @if(($abs->menit_terlambat ?? 0) > 0)
                                <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-700 border border-amber-200/80 px-2 py-0.5 rounded-full text-[10px] font-bold">
                                    Terlambat {{ $abs->menit_terlambat }}m
                                </span>
                                @else
                                <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 border border-emerald-200/80 px-2 py-0.5 rounded-full text-[10px] font-bold">
                                    Tepat Waktu
                                </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
    @endif
</div>

{{-- ===== 4. MODAL INTERAKTIF DAFTAR KARYAWAN (Live Search + Salin WA) ===== --}}
<div id="kk-modal" style="display:none" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-fade-in">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[85vh] flex flex-col border border-slate-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-slate-50/60">
            <div>
                <h4 id="kk-modal-title" class="font-black text-slate-900 text-base">Daftar Karyawan</h4>
                <p id="kk-modal-subtitle" class="text-xs text-slate-400 mt-0.5">Memuat data...</p>
            </div>
            <button type="button" id="kk-modal-close" class="w-8 h-8 rounded-full bg-white border border-slate-200 text-slate-400 hover:text-slate-700 flex items-center justify-center hover:bg-slate-100 transition-all text-xl leading-none">
                &times;
            </button>
        </div>

        <div class="px-6 py-3 border-b border-slate-100 bg-white">
            <div class="relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" id="modal-search" placeholder="Cari nama karyawan, NIK, unit kerja, atau shift..."
                    class="w-full pl-10 pr-4 py-2 text-xs rounded-xl bg-slate-50 border border-slate-200/80 focus:bg-white focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent transition-all">
            </div>
        </div>

        <div id="kk-modal-body" class="p-6 overflow-y-auto text-xs flex-1">
            <p class="text-slate-400 text-center py-8">Memuat data karyawan...</p>
        </div>

        <div class="px-6 py-3.5 border-t border-slate-100 bg-slate-50 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
            <span id="modal-counter" class="tabular-nums">Menampilkan 0 karyawan</span>
            <div class="flex items-center gap-2">
                <button type="button" id="btn-copy-wa"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl transition-colors">
                    <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                    <span id="btn-copy-wa-label">Salin WA</span>
                </button>
                <button type="button" onclick="document.getElementById('kk-modal').style.display='none'"
                    class="px-4 py-1.5 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold rounded-xl transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
    (function () {
        // --- 1. LIVE DIGITAL CLOCK (Tersinkron dengan jam server) ---
        const serverIso = @js($serverTimeIso);
        const serverOffsetMs = new Date(serverIso).getTime() - Date.now();

        function updateClock() {
            const clockEl = document.getElementById('live-clock');
            if (!clockEl) return;
            const now = new Date(Date.now() + serverOffsetMs);
            const h = String(now.getHours()).padStart(2, '0');
            const m = String(now.getMinutes()).padStart(2, '0');
            const s = String(now.getSeconds()).padStart(2, '0');
            clockEl.textContent = `${h}:${m}:${s}`;
        }
        setInterval(updateClock, 1000);
        updateClock();

        // --- 2. GRAFIK TREN KEHADIRAN 7 HARI (Chart.js) ---
        const trendData = @js($trend7Hari);
        const chartCanvas = document.getElementById('trend7Chart');
        const chartFallback = document.getElementById('trend7Fallback');

        if (chartCanvas && Array.isArray(trendData) && trendData.length > 0 && typeof window.Chart !== 'undefined') {
            new Chart(chartCanvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: trendData.map(d => d.label),
                    datasets: [
                        {
                            label: 'Tepat Waktu',
                            data: trendData.map(d => d.tepat),
                            backgroundColor: '#10b981',
                            borderRadius: 6,
                        },
                        {
                            label: 'Terlambat',
                            data: trendData.map(d => d.terlambat),
                            backgroundColor: '#f59e0b',
                            borderRadius: 6,
                        },
                        {
                            label: 'Belum / Tidak Hadir',
                            data: trendData.map(d => d.belum),
                            backgroundColor: '#f43f5e',
                            borderRadius: 6,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 10, boxHeight: 10, usePointStyle: true, font: { size: 11, weight: '600' } }
                        }
                    },
                    scales: {
                        x: { stacked: true, grid: { display: false }, ticks: { font: { size: 11 } } },
                        y: { stacked: true, beginAtZero: true, ticks: { precision: 0, font: { size: 11 } } }
                    }
                }
            });
        } else if (chartCanvas && chartFallback) {
            chartCanvas.classList.add('hidden');
            chartFallback.classList.remove('hidden');
            chartFallback.classList.add('flex');
        }

        // --- 3. HELPER XSS ESCAPING ---
        function escapeHtml(value) {
            return String(value ?? '-')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        // --- 4. AJAX REFRESH & LIVE POLLING 60 DETIK ---
        const URL_RING = @js(route('dashboard.ringkasanKaryawan'));
        const URL_LIST = @js(route('dashboard.karyawanHariIni'));
        const UNIT_FILTER = @js($unitFilter);
        const HARI_INI = @js($hariIni);

        const set = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };

        function renderRecentActivity(items) {
            const container = document.getElementById('recent-activity-container');
            if (!container) return;

            if (!items || !items.length) {
                container.innerHTML = '<div class="text-center py-10 text-slate-400"><p class="text-sm font-semibold text-slate-600">Belum ada absensi yang tercatat hari ini</p><p class="text-xs text-slate-400 mt-1">Data kedatangan akan otomatis tampil saat staf melakukan clock-in.</p></div>';
                return;
            }

            let html = '<div class="overflow-x-auto"><table class="w-full text-left text-xs"><thead>'
                + '<tr class="text-slate-400 uppercase font-semibold border-b border-slate-100">'
                + '<th class="py-2 pr-3">Pegawai</th>'
                + '<th class="py-2 px-3">Unit & Shift</th>'
                + '<th class="py-2 px-3 text-center">Masuk / Pulang</th>'
                + '<th class="py-2 pl-3 text-right">Status</th>'
                + '</tr></thead><tbody class="divide-y divide-slate-50">';

            items.forEach(item => {
                const avatarHtml = item.foto_profil
                    ? `<img src="${escapeHtml(item.foto_profil)}" alt="${escapeHtml(item.nama)}" class="w-8 h-8 rounded-full object-cover border border-slate-200 shrink-0">`
                    : `<div class="w-8 h-8 rounded-full bg-slate-100 text-slate-700 font-bold flex items-center justify-center text-xs shrink-0 border border-slate-200">${escapeHtml(item.inisial || '?')}</div>`;

                const menitTelat = Number.isFinite(Number(item.menit_terlambat)) ? Number(item.menit_terlambat) : 0;
                const statusBadge = item.is_telat
                    ? `<span class="inline-flex items-center gap-1 bg-amber-50 text-amber-700 border border-amber-200/80 px-2 py-0.5 rounded-full text-[10px] font-bold"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Telat ${escapeHtml(menitTelat)}m</span>`
                    : '<span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 border border-emerald-200/80 px-2 py-0.5 rounded-full text-[10px] font-bold"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Tepat Waktu</span>';

                const pulangClass = item.waktu_pulang ? 'text-indigo-600' : 'text-slate-400 font-normal';

                html += '<tr class="hover:bg-slate-50/70 transition-colors">'
                    + `<td class="py-2.5 pr-3"><div class="flex items-center gap-2.5">${avatarHtml}<div class="min-w-0"><p class="font-bold text-slate-900 truncate max-w-[160px] sm:max-w-[210px]">${escapeHtml(item.nama)}</p><p class="text-[10px] text-slate-400">NIK: ${escapeHtml(item.nik)}</p></div></div></td>`
                    + `<td class="py-2.5 px-3"><p class="font-medium text-slate-700 truncate max-w-[150px]">${escapeHtml(item.unit)}</p><span class="inline-block bg-slate-100 text-slate-600 text-[10px] font-semibold px-2 py-0.5 rounded mt-0.5">${escapeHtml(item.shift)}</span></td>`
                    + `<td class="py-2.5 px-3 text-center font-mono font-bold text-slate-800 tabular-nums whitespace-nowrap"><span>${escapeHtml(item.waktu_masuk)}</span><span class="text-slate-300 mx-0.5">/</span><span class="${pulangClass}">${escapeHtml(item.waktu_pulang || '--:--')}</span></td>`
                    + `<td class="py-2.5 pl-3 text-right whitespace-nowrap">${statusBadge}</td>`
                    + '</tr>';
            });

            html += '</tbody></table></div>';
            container.innerHTML = html;
        }

        function refreshStats() {
            const refreshBtn = document.getElementById('btn-refresh-stats');
            if (refreshBtn) refreshBtn.classList.add('animate-spin');

            const query = UNIT_FILTER ? ('?unit_id=' + encodeURIComponent(UNIT_FILTER)) : '';
            fetch(URL_RING + query, { headers: { 'Accept': 'application/json' } })
                .then(r => r.json())
                .then(d => {
                    if (refreshBtn) refreshBtn.classList.remove('animate-spin');
                    if (!d || !d.can_see) return;

                    set('kk-scope', d.scope_label || 'Seluruh Unit RS');
                    set('kk-total', d.total);
                    set('kk-dinas', d.dinas ?? 0);
                    set('kk-hadir', d.hadir);
                    set('kk-terlambat', d.terlambat ?? 0);
                    set('kk-belum-aktif', d.belum_aktif ?? 0);
                    set('kk-belum-mendatang', d.belum_mendatang ?? 0);
                    set('kk-libur', d.tidak_dinas);
                    set('kk-updated-at', d.updated_at || '--:--');

                    set('ac-pending-lembur', d.pending_lembur ?? 0);
                    set('ac-pending-ambil', d.pending_pengambilan ?? 0);
                    set('ac-oncall-count', d.oncall_aktif_count ?? 0);

                    if (d.persen !== undefined) {
                        set('kk-persen-label', d.persen + '%');
                        const pBar = document.getElementById('kk-progress-bar');
                        if (pBar) pBar.style.width = Math.min(100, d.persen) + '%';
                    }

                    const dinas = Number(d.dinas || 0);
                    const tepat = Number(d.tepat_waktu || 0);
                    const telat = Number(d.terlambat || 0);
                    const belumAktif = Number(d.belum_aktif || 0);
                    const mendatang = Number(d.belum_mendatang || 0);

                    set('widget-persen-target', `${Number(d.hadir || 0)} / ${dinas} Orang`);
                    set('widget-tepat', tepat);
                    set('widget-telat', telat);
                    set('widget-belum-aktif', belumAktif);
                    set('widget-mendatang', mendatang);

                    const setW = (id, pct) => {
                        const el = document.getElementById(id);
                        if (el) el.style.width = pct + '%';
                    };
                    if (dinas > 0) {
                        setW('widget-bar-tepat', Math.min(100, ((tepat / dinas) * 100).toFixed(1)));
                        setW('widget-bar-telat', Math.min(100, ((telat / dinas) * 100).toFixed(1)));
                        setW('widget-bar-belum', Math.min(100, ((belumAktif / dinas) * 100).toFixed(1)));
                    } else {
                        setW('widget-bar-tepat', 0);
                        setW('widget-bar-telat', 0);
                        setW('widget-bar-belum', 0);
                    }

                    if (Array.isArray(d.recent_absensi)) {
                        renderRecentActivity(d.recent_absensi);
                    }
                })
                .catch(() => {
                    if (refreshBtn) refreshBtn.classList.remove('animate-spin');
                });
        }

        const btnRefresh = document.getElementById('btn-refresh-stats');
        if (btnRefresh) btnRefresh.addEventListener('click', refreshStats);

        setInterval(() => {
            if (!document.hidden) refreshStats();
        }, 60000);

        // --- 5. MODAL DAFTAR KARYAWAN + LIVE SEARCH + SALIN WHATSAPP ---
        const modal = document.getElementById('kk-modal');
        const mBody = document.getElementById('kk-modal-body');
        const mTitle = document.getElementById('kk-modal-title');
        const mSub = document.getElementById('kk-modal-subtitle');
        const mCounter = document.getElementById('modal-counter');
        const searchInput = document.getElementById('modal-search');
        const btnCopyWa = document.getElementById('btn-copy-wa');
        const btnCopyWaLabel = document.getElementById('btn-copy-wa-label');

        let currentRows = [];
        let displayedRows = [];
        let activeModalTitle = 'Daftar Karyawan';

        const openModal = () => { if (modal) modal.style.display = 'flex'; };
        const closeModal = () => { if (modal) modal.style.display = 'none'; };

        const closeBtn = document.getElementById('kk-modal-close');
        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (modal) modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

        const TITLES = {
            total: { title: 'Total Staf Aktif', sub: 'Daftar pegawai aktif dalam cakupan unit kerja Anda' },
            dinas: { title: 'Karyawan Berdinas Hari Ini', sub: 'Daftar pegawai yang memiliki jadwal dinas aktif hari ini' },
            hadir: { title: 'Karyawan Sudah Hadir', sub: 'Daftar staf yang telah melakukan absensi masuk' },
            terlambat: { title: 'Karyawan Terlambat Masuk', sub: 'Daftar staf yang masuk melewati jadwal shift' },
            belum: { title: 'Karyawan Belum Absen', sub: 'Seluruh staf terjadwal hari ini yang belum clock-in' },
            belum_aktif: { title: 'Belum Absen (Shift Berjalan)', sub: 'Staf yang shift-nya sudah dimulai tetapi belum clock-in' },
            belum_mendatang: { title: 'Shift Mendatang Hari Ini', sub: 'Staf terjadwal shift berikutnya yang belum masuk jam dinas' }
        };

        function renderRows(rows) {
            displayedRows = rows || [];
            if (!mBody) return;
            if (!displayedRows.length) {
                mBody.innerHTML = '<div class="text-center py-8 text-slate-400"><p class="font-semibold">Tidak ada karyawan yang sesuai dengan kriteria.</p></div>';
                if (mCounter) mCounter.textContent = 'Menampilkan 0 karyawan';
                return;
            }

            if (mCounter) mCounter.textContent = `Menampilkan ${displayedRows.length} karyawan`;

            let h = '<div class="overflow-x-auto"><table class="w-full text-left"><thead>'
                + '<tr class="text-slate-400 uppercase font-semibold text-[10px] border-b border-slate-100 pb-2">'
                + '<th class="py-2 pr-3">Karyawan</th>'
                + '<th class="py-2 px-3">Unit Kerja</th>'
                + '<th class="py-2 px-3">Shift</th>'
                + '<th class="py-2 px-3 text-center">Masuk</th>'
                + '<th class="py-2 pl-3 text-right">Status</th>'
                + '</tr></thead><tbody class="divide-y divide-slate-50">';

            displayedRows.forEach(r => {
                let badgeStatus = '';
                const menitTelat = Number.isFinite(Number(r.menit_telat)) ? Number(r.menit_telat) : 0;
                if (r.status === 'Tepat Waktu') {
                    badgeStatus = '<span class="bg-emerald-50 text-emerald-700 border border-emerald-200 px-2 py-0.5 rounded-full font-bold text-[10px]">Tepat Waktu</span>';
                } else if (r.status === 'Terlambat' || menitTelat > 0) {
                    badgeStatus = `<span class="bg-amber-50 text-amber-700 border border-amber-200 px-2 py-0.5 rounded-full font-bold text-[10px]">Telat ${escapeHtml(menitTelat)}m</span>`;
                } else if (r.status === 'Belum Absen') {
                    badgeStatus = '<span class="bg-rose-50 text-rose-600 border border-rose-200 px-2 py-0.5 rounded-full font-bold text-[10px]">Belum Absen</span>';
                } else {
                    badgeStatus = `<span class="bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full font-bold text-[10px]">${escapeHtml(r.status || '-')}</span>`;
                }

                h += '<tr class="hover:bg-slate-50/70 transition-colors">'
                    + '<td class="py-2.5 pr-3">'
                    + '<p class="font-bold text-slate-800">' + escapeHtml(r.nama || '-') + '</p>'
                    + '<p class="text-[10px] text-slate-400">NIK: ' + escapeHtml(r.nik || '-') + '</p>'
                    + '</td>'
                    + '<td class="py-2.5 px-3 text-slate-600">' + escapeHtml(r.unit || '-') + '</td>'
                    + '<td class="py-2.5 px-3 text-slate-600"><span class="bg-slate-100 text-slate-700 px-1.5 py-0.5 rounded text-[10px] font-semibold">' + escapeHtml(r.shift || '-') + '</span></td>'
                    + '<td class="py-2.5 px-3 text-center font-mono font-bold text-slate-700 tabular-nums">' + escapeHtml(r.jam_masuk || '-') + '</td>'
                    + '<td class="py-2.5 pl-3 text-right">' + badgeStatus + '</td>'
                    + '</tr>';
            });

            h += '</tbody></table></div>';
            mBody.innerHTML = h;
            if (window.lucide) lucide.createIcons();
        }

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const kw = this.value.toLowerCase().trim();
                if (!kw) {
                    renderRows(currentRows);
                    return;
                }
                const filtered = currentRows.filter(r => {
                    const nama = (r.nama || '').toLowerCase();
                    const nik = (r.nik || '').toLowerCase();
                    const unit = (r.unit || '').toLowerCase();
                    const shift = (r.shift || '').toLowerCase();
                    return nama.includes(kw) || nik.includes(kw) || unit.includes(kw) || shift.includes(kw);
                });
                renderRows(filtered);
            });
        }

        if (btnCopyWa) {
            btnCopyWa.addEventListener('click', async () => {
                if (!displayedRows.length) return;
                const lines = displayedRows.map((r, idx) => {
                    const st = r.menit_terlambat > 0 ? `Telat ${r.menit_terlambat}m` : (r.status || '-');
                    return `${idx + 1}. ${r.nama} (${r.unit} • ${r.shift}) - ${st}`;
                });
                const text = `*${activeModalTitle} (${HARI_INI})*\n` + lines.join('\n');

                try {
                    await navigator.clipboard.writeText(text);
                    if (btnCopyWaLabel) btnCopyWaLabel.textContent = 'Tersalin!';
                    setTimeout(() => {
                        if (btnCopyWaLabel) btnCopyWaLabel.textContent = 'Salin WA';
                    }, 1800);
                } catch (_) {
                    if (btnCopyWaLabel) btnCopyWaLabel.textContent = 'Gagal salin';
                }
            });
        }

        document.querySelectorAll('.kk-card').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const f = btn.getAttribute('data-kk');
                const info = TITLES[f] || { title: 'Daftar Karyawan', sub: 'Informasi status kehadiran' };
                activeModalTitle = info.title;

                if (mTitle) mTitle.textContent = info.title;
                if (mSub) mSub.textContent = info.sub;
                if (searchInput) searchInput.value = '';
                if (mBody) mBody.innerHTML = '<div class="text-center py-10 text-slate-400"><div class="w-8 h-8 rounded-full border-2 border-accent border-t-transparent animate-spin mx-auto mb-2"></div><p class="font-medium text-xs">Mengambil data dari server...</p></div>';

                openModal();

                let url = URL_LIST + '?filter=' + encodeURIComponent(f);
                if (UNIT_FILTER) {
                    url += '&unit_id=' + encodeURIComponent(UNIT_FILTER);
                }

                fetch(url, { headers: { 'Accept': 'application/json' } })
                    .then(r => r.json())
                    .then(d => {
                        currentRows = d.rows || [];
                        renderRows(currentRows);
                    })
                    .catch(() => {
                        if (mBody) mBody.innerHTML = '<p class="text-rose-500 text-center py-8 font-semibold">Gagal memuat data karyawan. Silakan coba lagi.</p>';
                    });
            });
        });
    })();
</script>
@endpush
