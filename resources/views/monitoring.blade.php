@extends('layouts.app')
@section('title', 'Live Monitoring Presensi')
@section('page_title', 'Live Monitoring')

@section('content')
<div class="space-y-5">

    {{-- HEADER COMMAND BAR --}}
    <div class="relative bg-gradient-to-br from-[#0b1220] via-slate-900 to-slate-800 rounded-2xl p-5 sm:p-6 shadow-lg shadow-slate-900/10 overflow-hidden text-white border border-slate-700/40">
        <div class="absolute -top-24 -right-24 w-72 h-72 bg-emerald-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-16 w-64 h-64 bg-sky-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2.5 mb-1.5">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-500/15 text-emerald-300 border border-emerald-400/25">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                        </span>
                        LIVE AKTUAL
                    </span>
                    <span class="text-xs font-medium text-slate-300">
                        {{ \Carbon\Carbon::parse($tanggalPilihan)->translatedFormat('l, d F Y') }}
                    </span>
                </div>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">Live Monitoring Presensi</h2>
                <p class="text-xs sm:text-sm text-slate-300 mt-1">
                    Pantau kehadiran, keterlambatan, sesi dinas aktif di RS, dan panggilan on-call secara real-time.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                {{-- Live Digital Clock --}}
                <div class="bg-slate-950/60 border border-white/15 px-4 py-2 rounded-xl flex items-center gap-3">
                    <i data-lucide="clock" class="w-4 h-4 text-emerald-400 shrink-0"></i>
                    <div>
                        <div id="liveClock" class="font-mono font-bold text-sm tracking-widest text-emerald-300 leading-none tabular-nums">--:--:-- WIB</div>
                        <div class="text-[10px] text-slate-400 mt-1 leading-none">Waktu Server / Lokal</div>
                    </div>
                </div>

                {{-- Auto Refresh Toggle & Manual Button --}}
                <div class="flex items-center gap-1.5 bg-white/10 border border-white/15 rounded-xl p-1">
                    <button type="button" id="btnToggleAutoRefresh" onclick="toggleAutoRefresh()"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 bg-emerald-500 text-white shadow-sm">
                        <i data-lucide="radio" class="w-3.5 h-3.5"></i>
                        <span id="autoRefreshText" class="tabular-nums">Auto (30s)</span>
                    </button>
                    <button type="button" onclick="location.reload()"
                        class="p-1.5 hover:bg-white/15 text-slate-200 hover:text-white rounded-lg transition-all" title="Refresh Sekarang">
                        <i data-lucide="rotate-cw" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- FILTER TOOLBAR CARD --}}
    <div class="bg-white rounded-2xl shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.06)] border border-slate-200/80 p-5">
        <form method="GET" action="{{ route('monitoring.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3.5">
            <div>
                <label class="block text-[11px] font-bold text-slate-500 mb-1.5 uppercase tracking-wider">Tanggal</label>
                <input type="date" name="tanggal" value="{{ $tanggalPilihan }}"
                    class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 outline-none focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all">
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-500 mb-1.5 uppercase tracking-wider">Cari Pegawai</label>
                <div class="relative">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="text" name="q" value="{{ $searchQuery }}" placeholder="Nama atau NIK..."
                        class="w-full pl-9 pr-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 outline-none focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all">
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-500 mb-1.5 uppercase tracking-wider">Unit Kerja</label>
                <select name="unit_id" class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 outline-none focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all">
                    <option value="">Semua Unit</option>
                    @foreach($units as $u)
                        <option value="{{ $u->id }}" @selected($unitFilter == $u->id)>{{ $u->nama_unit }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-500 mb-1.5 uppercase tracking-wider">Shift</label>
                <select name="shift_id" class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 outline-none focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all">
                    <option value="">Semua Shift</option>
                    @foreach($shifts as $s)
                        <option value="{{ $s->id }}" @selected($shiftFilter == $s->id)>{{ $s->nama_shift }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-500 mb-1.5 uppercase tracking-wider">Status Kehadiran</label>
                <select name="status" class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 outline-none focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all">
                    <option value="">Semua Status</option>
                    <option value="tepat_waktu" @selected($statusFilter == 'tepat_waktu')>Hadir Tepat Waktu</option>
                    <option value="terlambat" @selected($statusFilter == 'terlambat')>Hadir Terlambat</option>
                    <option value="sedang_dinas" @selected($statusFilter == 'sedang_dinas')>Sedang Bertugas (Di RS)</option>
                    <option value="sudah_pulang" @selected($statusFilter == 'sudah_pulang')>Sudah Pulang</option>
                    <option value="belum_hadir" @selected($statusFilter == 'belum_hadir')>Belum Hadir</option>
                    <option value="ganti_jam" @selected($statusFilter == 'ganti_jam')>Dispensasi Ganti Jam</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-sm font-bold transition-all flex items-center justify-center gap-1.5 shadow-sm active:scale-95">
                    <i data-lucide="filter" class="w-4 h-4"></i> Terapkan
                </button>
                <a href="{{ route('monitoring.index') }}" class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-sm font-bold transition-all flex items-center justify-center" title="Reset Filter">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                </a>
            </div>
        </form>
    </div>

    {{-- STATISTIK REAL-TIME CARDS (8 Metrik Lengkap) --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 xl:grid-cols-8 gap-3">
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Terjadwal</span>
                <div class="w-7 h-7 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-slate-900 mt-2.5 tabular-nums">{{ $totalJadwal }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Pegawai dinas</div>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-emerald-200/70 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">Tepat Waktu</span>
                <div class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-emerald-600 mt-2.5 tabular-nums">{{ $tepatCount }}</div>
            <div class="text-[11px] text-emerald-600 font-semibold mt-0.5 tabular-nums">{{ $totalJadwal > 0 ? round(($tepatCount/$totalJadwal)*100) : 0 }}% disiplin</div>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-amber-200/70 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold uppercase tracking-wider text-amber-600">Terlambat</span>
                <div class="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i data-lucide="clock-alert" class="w-3.5 h-3.5"></i>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-amber-600 mt-2.5 tabular-nums">{{ $telatCount }}</div>
            <div class="text-[11px] text-amber-600 font-semibold mt-0.5">Lewat toleransi</div>
        </div>

        <div class="bg-gradient-to-br from-sky-600 to-cyan-600 text-white rounded-2xl p-4 shadow-md shadow-sky-500/20 flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold uppercase tracking-wider text-sky-100">Sedang Di RS</span>
                <div class="w-7 h-7 rounded-lg bg-white/15 text-white flex items-center justify-center">
                    <i data-lucide="activity" class="w-3.5 h-3.5"></i>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-white mt-2.5 tabular-nums">{{ $sedangDinasCount }}</div>
            <div class="text-[11px] text-sky-100 font-medium mt-0.5">Aktif di instalasi</div>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-indigo-200/70 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold uppercase tracking-wider text-indigo-600">Sudah Pulang</span>
                <div class="w-7 h-7 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-indigo-600 mt-2.5 tabular-nums">{{ $sudahPulangCount }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Selesai tugas</div>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-rose-200/70 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold uppercase tracking-wider text-rose-500">Belum Hadir</span>
                <div class="w-7 h-7 rounded-lg bg-rose-50 text-rose-500 flex items-center justify-center">
                    <i data-lucide="user-x" class="w-3.5 h-3.5"></i>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-rose-600 mt-2.5 tabular-nums">{{ $belumHadirCount }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Belum clock-in</div>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-purple-200/70 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold uppercase tracking-wider text-purple-600">On-Call Aktif</span>
                <div class="w-7 h-7 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                    <i data-lucide="phone-call" class="w-3.5 h-3.5"></i>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-purple-600 mt-2.5 tabular-nums">{{ count($onCallAktifList) }}</div>
            <div class="text-[11px] text-purple-600 font-semibold mt-0.5">Panggilan aktif</div>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-violet-200/70 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold uppercase tracking-wider text-violet-600">Ganti Jam</span>
                <div class="w-7 h-7 rounded-lg bg-violet-50 text-violet-600 flex items-center justify-center">
                    <i data-lucide="hourglass" class="w-3.5 h-3.5"></i>
                </div>
            </div>
            <div class="text-2xl font-extrabold text-violet-600 mt-2.5 tabular-nums">{{ $gantiJamCount }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Kompensasi waktu</div>
        </div>
    </div>

    {{-- ALERT BANNER: ON-CALL DARURAT SEDANG BERJALAN --}}
    @if(count($onCallAktifList) > 0)
    <div class="bg-gradient-to-r from-purple-950 via-purple-900 to-indigo-900 rounded-2xl p-5 text-white shadow-lg border border-purple-700/40 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-11 h-11 bg-purple-500/25 border border-purple-400/40 rounded-xl flex items-center justify-center font-bold text-lg animate-pulse shrink-0">
                <i data-lucide="siren" class="w-5 h-5 text-purple-200"></i>
            </div>
            <div>
                <h4 class="font-extrabold text-sm sm:text-base text-purple-100">Sedang Berlangsung {{ count($onCallAktifList) }} Tugas On-Call Darurat</h4>
                <p class="text-xs text-purple-300 mt-0.5">Pegawai berikut sedang merespons panggilan darurat di rumah sakit saat ini:</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @foreach($onCallAktifList as $oc)
            <div class="bg-white/10 border border-white/15 rounded-xl px-3 py-1.5 text-xs flex items-center gap-2">
                <span class="font-bold text-white">{{ $oc->user?->name ?? 'Pegawai' }}</span>
                <span class="text-[11px] text-purple-200">({{ $oc->user?->unitKerja?->nama_unit ?? '-' }})</span>
                <span class="px-2 py-0.5 rounded-md bg-emerald-400/20 text-emerald-300 font-mono text-[10px] tabular-nums">
                    Mulai {{ optional($oc->waktu_mulai_lembur)->format('H:i') }}
                </span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- TABEL LIVE MONITORING PRESENSI --}}
    <div class="bg-white rounded-2xl shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.06)] border border-slate-200/80 overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
            <div>
                <h4 class="text-base sm:text-lg font-extrabold text-slate-900">Daftar Kehadiran Aktual</h4>
                <p class="text-xs text-slate-500 mt-0.5">Menampilkan <span class="font-bold text-slate-700 tabular-nums">{{ count($rows) }}</span> pegawai terjadwal.</p>
            </div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/70 text-xs font-semibold">
                <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600"></i>
                <span>Terverifikasi Geofence GPS &amp; Face Selfie</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/90 text-slate-500 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200/80">
                        <th class="px-4 py-3.5 w-12 text-center">No</th>
                        <th class="px-4 py-3.5">Pegawai</th>
                        <th class="px-4 py-3.5">Unit Kerja</th>
                        <th class="px-4 py-3.5">Jadwal Shift</th>
                        <th class="px-4 py-3.5">Absen Masuk</th>
                        <th class="px-4 py-3.5">Absen Pulang</th>
                        <th class="px-4 py-3.5 text-center">Durasi Kerja</th>
                        <th class="px-4 py-3.5 text-center">Status &amp; Dispensasi</th>
                        <th class="px-4 py-3.5 text-center w-24">Lokasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($rows as $index => $row)
                    <tr class="hover:bg-sky-50/35 transition-colors">
                        <td class="px-4 py-3.5 text-slate-400 text-center font-bold tabular-nums">{{ $index + 1 }}</td>

                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-3">
                                @if($row['foto_profil'])
                                <img src="{{ $row['foto_profil'] }}" alt="{{ $row['nama'] }}" class="w-9 h-9 rounded-full object-cover border border-slate-200 shrink-0">
                                @else
                                <div class="w-9 h-9 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center font-bold text-xs shrink-0">
                                    {{ strtoupper(substr($row['nama'], 0, 1)) }}
                                </div>
                                @endif
                                <div>
                                    <span class="font-bold text-slate-800 block leading-tight">{{ $row['nama'] }}</span>
                                    <span class="text-[11px] text-slate-400 font-mono tabular-nums">{{ $row['nik'] }}</span>
                                </div>
                            </div>
                        </td>

                        <td class="px-4 py-3.5">
                            <span class="font-semibold text-slate-700 block leading-tight">{{ $row['unit'] }}</span>
                            @if($row['jenis_lembur_unit'] === 'ganti_jam')
                            <span class="inline-block mt-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200/70">
                                Sistem Ganti Jam
                            </span>
                            @else
                            <span class="inline-block mt-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                Lembur Dibayar
                            </span>
                            @endif
                        </td>

                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <span class="font-bold text-slate-800 block">{{ $row['shift_nama'] }}</span>
                            <span class="text-xs text-slate-500 font-mono tabular-nums">{{ $row['jam_masuk_jadwal'] }} - {{ $row['jam_pulang_jadwal'] }}</span>
                        </td>

                        <td class="px-4 py-3.5 whitespace-nowrap">
                            @if($row['is_hadir'])
                                <div class="flex items-center gap-2.5">
                                    @if($row['foto_masuk_url'])
                                    <img src="{{ $row['foto_masuk_url'] }}"
                                        data-url="{{ $row['foto_masuk_url'] }}"
                                        data-title="Foto Masuk: {{ $row['nama'] }}"
                                        onclick="openImageModal(this.dataset.url, this.dataset.title)"
                                        class="w-9 h-9 rounded-xl object-cover cursor-pointer hover:scale-105 transition-transform border border-emerald-300 shadow-xs" title="Klik untuk perbesar">
                                    @endif
                                    <div>
                                        <span class="font-bold text-slate-800 font-mono tabular-nums">{{ $row['waktu_masuk_fmt'] }}</span>
                                        <span class="block text-[11px] text-slate-400">Jarak: {{ $row['jarak_masuk'] }}</span>
                                    </div>
                                </div>
                            @else
                                <span class="text-slate-400 font-medium text-xs">— Belum Absen —</span>
                            @endif
                        </td>

                        <td class="px-4 py-3.5 whitespace-nowrap">
                            @if($row['is_sudah_pulang'])
                                <div class="flex items-center gap-2.5">
                                    @if($row['foto_pulang_url'])
                                    <img src="{{ $row['foto_pulang_url'] }}"
                                        data-url="{{ $row['foto_pulang_url'] }}"
                                        data-title="Foto Pulang: {{ $row['nama'] }}"
                                        onclick="openImageModal(this.dataset.url, this.dataset.title)"
                                        class="w-9 h-9 rounded-xl object-cover cursor-pointer hover:scale-105 transition-transform border border-indigo-300 shadow-xs" title="Klik untuk perbesar">
                                    @endif
                                    <div>
                                        <span class="font-bold text-indigo-700 font-mono tabular-nums">{{ $row['waktu_pulang_fmt'] }}</span>
                                        <span class="block text-[11px] text-slate-400">Selesai</span>
                                    </div>
                                </div>
                            @elseif($row['is_sedang_dinas'])
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-sky-50 text-sky-700 border border-sky-200/80">
                                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500 animate-pulse"></span>
                                    Sedang Bertugas
                                </span>
                            @else
                                <span class="text-slate-400 font-medium text-xs">—</span>
                            @endif
                        </td>

                        <td class="px-4 py-3.5 text-center font-mono font-bold text-slate-700 tabular-nums whitespace-nowrap">
                            {{ $row['durasi_kerja'] }}
                        </td>

                        <td class="px-4 py-3.5 text-center whitespace-nowrap">
                            @if(!$row['is_hadir'])
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-600 border border-rose-200/80">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    Belum Hadir
                                </span>
                            @elseif($row['is_terlambat'])
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200/80 tabular-nums">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Terlambat {{ $row['menit_terlambat'] }} mnt
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Tepat Waktu
                                </span>
                            @endif

                            @if($row['ganti_jam'])
                            <span class="block mt-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-violet-50 text-violet-700 border border-violet-200/80"
                                title="{{ $row['ganti_jam']['keterangan'] }}">
                                {{ $row['ganti_jam']['tipe_label'] }} ({{ $row['ganti_jam']['durasi_menit'] }}m)
                            </span>
                            @endif
                        </td>

                        <td class="px-4 py-3.5 text-center">
                            @if($row['lat_masuk'] && $row['lng_masuk'])
                            <a href="https://www.google.com/maps?q={{ $row['lat_masuk'] }},{{ $row['lng_masuk'] }}" target="_blank"
                                class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition-colors" title="Buka Koordinat GPS">
                                <i data-lucide="map-pin" class="w-3.5 h-3.5 text-rose-500"></i> Peta
                            </a>
                            @else
                            <span class="text-slate-300 text-xs">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-4 py-16 text-center">
                            <div class="flex flex-col items-center justify-center gap-2.5">
                                <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center">
                                    <i data-lucide="inbox" class="w-7 h-7"></i>
                                </div>
                                <p class="text-sm font-bold text-slate-600">Tidak ada data kehadiran</p>
                                <p class="text-xs text-slate-400">Tidak ada jadwal dinas atau kehadiran yang cocok dengan filter yang dipilih.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL PREVIEW FOTO SELFIE / BUKTI --}}
<div id="imagePreviewModal" onclick="closeImageModal()" class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div onclick="event.stopPropagation()" class="bg-white rounded-2xl max-w-md w-full p-5 shadow-2xl border border-slate-200/80">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h5 id="imageModalTitle" class="text-sm font-extrabold text-slate-800">Foto Bukti Presensi</h5>
            <button type="button" onclick="closeImageModal()" class="p-1.5 hover:bg-slate-100 text-slate-400 hover:text-slate-700 rounded-lg transition-colors">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div class="mt-4 flex justify-center bg-slate-50 rounded-xl border border-slate-100 p-2">
            <img id="imageModalSrc" src="" alt="Bukti Presensi" class="rounded-xl max-h-96 w-full object-contain">
        </div>
        <div class="mt-4 flex justify-end">
            <button type="button" onclick="closeImageModal()" class="px-5 py-2 rounded-xl text-xs font-bold bg-slate-900 text-white hover:bg-slate-800 transition-all">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    function updateClock() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        const el = document.getElementById('liveClock');
        if (el) {
            el.innerText = `${hours}:${minutes}:${seconds} WIB`;
        }
    }
    setInterval(updateClock, 1000);
    updateClock();

    let autoRefreshActive = true;
    let refreshSeconds = 30;
    let countdownInterval;

    function startAutoRefresh() {
        countdownInterval = setInterval(() => {
            if (!autoRefreshActive) return;
            refreshSeconds--;
            const textEl = document.getElementById('autoRefreshText');
            if (textEl) {
                textEl.innerText = `Auto (${refreshSeconds}s)`;
            }
            if (refreshSeconds <= 0) {
                location.reload();
            }
        }, 1000);
    }

    function toggleAutoRefresh() {
        autoRefreshActive = !autoRefreshActive;
        const btn = document.getElementById('btnToggleAutoRefresh');
        const text = document.getElementById('autoRefreshText');
        if (autoRefreshActive) {
            refreshSeconds = 30;
            btn.className = "px-3 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 bg-emerald-500 text-white shadow-sm";
            text.innerText = `Auto (30s)`;
        } else {
            btn.className = "px-3 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 bg-white/15 text-slate-300";
            text.innerText = "Auto (Off)";
        }
    }

    startAutoRefresh();

    function openImageModal(url, title) {
        document.getElementById('imageModalSrc').src = url;
        document.getElementById('imageModalTitle').innerText = title;
        document.getElementById('imagePreviewModal').classList.remove('hidden');
    }

    function closeImageModal() {
        document.getElementById('imagePreviewModal').classList.add('hidden');
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeImageModal();
    });

    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
@endsection
