@extends('layouts.app')
@section('title', 'Rekap Lembur & Bank Jam')
@section('page_title', 'Rekap Lembur & Bank Jam')

@section('content')
@php
    $namaBulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $thNow = (int) date('Y');
@endphp

<div class="space-y-5 mb-10">

    {{-- Header Command Bar & Export Button --}}
    <div class="relative bg-gradient-to-br from-[#0b1220] via-slate-900 to-slate-800 rounded-2xl p-5 sm:p-6 shadow-lg shadow-slate-900/10 overflow-hidden text-white border border-slate-700/40">
        <div class="absolute -top-24 -right-24 w-72 h-72 bg-emerald-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-16 w-64 h-64 bg-indigo-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-indigo-500/20 text-indigo-200 border border-indigo-400/25 mb-2">
                    <i data-lucide="clock-alert" class="w-3.5 h-3.5"></i>
                    Validasi &amp; Kompensasi
                </span>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">Rekapitulasi Lembur &amp; Bank Jam</h2>
                <p class="text-xs sm:text-sm text-slate-300 mt-1">
                    Kelola pengajuan lembur berbayar (payroll), tabungan jam kompensasi, dan klaim pengambilan jam.
                </p>
            </div>
            <div class="shrink-0">
                <a href="{{ route('laporan-payroll.lembur.excel', request()->all()) }}"
                    class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold shadow-lg shadow-emerald-500/20 transition-all active:scale-95 flex items-center gap-2">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4"></i> Export Excel
                </a>
            </div>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
    <div class="px-5 py-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-sm font-semibold text-emerald-800 flex items-center justify-between gap-3">
        <div class="flex items-center gap-2.5">
            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 text-lg leading-none">&times;</button>
    </div>
    @endif

    @if($errors->any())
    <div class="px-5 py-3.5 rounded-xl bg-rose-50 border border-rose-200 text-sm font-semibold text-rose-800 flex items-center justify-between gap-3">
        <div class="flex items-center gap-2.5">
            <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600 shrink-0"></i>
            <span>{{ $errors->first() }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-800 text-lg leading-none">&times;</button>
    </div>
    @endif

    {{-- Filter Form & Navigation Tabs --}}
    <div class="bg-white rounded-2xl shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.06)] border border-slate-200/80 overflow-hidden">
        <form method="GET" action="{{ route('laporan-payroll.lembur') }}" class="p-5 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3.5">
            <input type="hidden" name="tab" value="{{ $tab }}">

            <div>
                <label class="block text-[11px] font-bold text-slate-500 mb-1.5 uppercase tracking-wider">Bulan</label>
                <select name="bulan" class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 outline-none focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500">
                    @for($m=1; $m<=12; $m++)
                        <option value="{{ $m }}" @selected($bulan == $m)>{{ $namaBulan[$m] }}</option>
                    @endfor
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-500 mb-1.5 uppercase tracking-wider">Tahun</label>
                <select name="tahun" class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 outline-none focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 tabular-nums">
                    @for($y=$thNow+1; $y>=$thNow-3; $y--)
                        <option value="{{ $y }}" @selected($tahun == $y)>{{ $y }}</option>
                    @endfor
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-500 mb-1.5 uppercase tracking-wider">Unit Kerja</label>
                <select name="unit_id" class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 outline-none focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500">
                    <option value="">Semua Unit</option>
                    @foreach($units as $u)
                        <option value="{{ $u->id }}" @selected($unitFilter == $u->id)>{{ $u->nama_unit }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-500 mb-1.5 uppercase tracking-wider">Status Validasi</label>
                <select name="status" class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 outline-none focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500">
                    <option value="">Semua Status</option>
                    <option value="Pending" @selected($statusFilter == 'Pending')>Pending</option>
                    <option value="Disetujui" @selected($statusFilter == 'Disetujui')>Disetujui</option>
                    <option value="Ditolak" @selected($statusFilter == 'Ditolak')>Ditolak</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-sm font-bold transition-all flex items-center justify-center gap-1.5 active:scale-95">
                    <i data-lucide="filter" class="w-4 h-4"></i> Filter
                </button>
                <a href="{{ route('laporan-payroll.lembur', ['tab' => $tab]) }}" class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-sm font-bold transition-all flex items-center justify-center" title="Reset Filter">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                </a>
            </div>
        </form>

        {{-- Navigation Tabs --}}
        <div class="px-5 pt-2 bg-slate-50/60 border-t border-slate-100 flex gap-2 overflow-x-auto">
            <a href="{{ route('laporan-payroll.lembur', array_merge(request()->all(), ['tab' => 'dibayar'])) }}"
                class="px-4 py-3 text-xs sm:text-sm font-bold border-b-2 flex items-center gap-2 whitespace-nowrap transition-all {{ $tab === 'dibayar' ? 'border-emerald-500 text-emerald-700 bg-white rounded-t-xl shadow-xs' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                <i data-lucide="banknote" class="w-4 h-4"></i>
                <span>1. Lembur Berbayar (Payroll)</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] tabular-nums {{ $tab === 'dibayar' ? 'bg-emerald-500 text-white' : 'bg-slate-200/80 text-slate-600' }}">
                    {{ count($rowsDibayar) }}
                </span>
            </a>

            <a href="{{ route('laporan-payroll.lembur', array_merge(request()->all(), ['tab' => 'bank_jam'])) }}"
                class="px-4 py-3 text-xs sm:text-sm font-bold border-b-2 flex items-center gap-2 whitespace-nowrap transition-all {{ $tab === 'bank_jam' ? 'border-indigo-500 text-indigo-700 bg-white rounded-t-xl shadow-xs' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                <i data-lucide="wallet" class="w-4 h-4"></i>
                <span>2. Saldo Bank Jam Pegawai</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] tabular-nums {{ $tab === 'bank_jam' ? 'bg-indigo-600 text-white' : 'bg-slate-200/80 text-slate-600' }}">
                    {{ count($rowsBankJam) }}
                </span>
            </a>

            <a href="{{ route('laporan-payroll.lembur', array_merge(request()->all(), ['tab' => 'pengambilan'])) }}"
                class="px-4 py-3 text-xs sm:text-sm font-bold border-b-2 flex items-center gap-2 whitespace-nowrap transition-all {{ $tab === 'pengambilan' ? 'border-amber-500 text-amber-700 bg-white rounded-t-xl shadow-xs' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                <i data-lucide="calendar-clock" class="w-4 h-4"></i>
                <span>3. Riwayat Pengambilan Jam</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] tabular-nums {{ $tab === 'pengambilan' ? 'bg-amber-500 text-white' : 'bg-slate-200/80 text-slate-600' }}">
                    {{ count($rowsPengambilan) }}
                </span>
            </a>
        </div>
    </div>

    {{-- ======================================================== --}}
    {{-- TAB 1: LEMBUR BERBAYAR (PAYROLL) --}}
    {{-- ======================================================== --}}
    @if($tab === 'dibayar')
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Pengajuan Lembur</div>
            <div class="text-2xl font-extrabold text-slate-900 mt-1.5 tabular-nums">{{ $statsDibayar->total_pengajuan ?? 0 }}</div>
            <div class="text-xs text-slate-400 mt-1">Unit kerja kebijakan lembur dibayar</div>
        </div>
        <div class="bg-white rounded-2xl border border-emerald-200/70 p-5 shadow-xs">
            <div class="text-[11px] font-bold text-emerald-600 uppercase tracking-wider">Total Menit Disetujui (Payroll)</div>
            <div class="text-2xl font-extrabold text-emerald-600 mt-1.5 tabular-nums">{{ number_format($totalMenitDibayarDisetujui ?? 0, 0, ',', '.') }} Menit</div>
            <div class="text-xs text-slate-400 mt-1">Dasar pembayaran kompensasi lembur</div>
        </div>
        <div class="bg-white rounded-2xl border border-amber-200/70 p-5 shadow-xs">
            <div class="text-[11px] font-bold text-amber-600 uppercase tracking-wider">Menunggu Validasi Atasan</div>
            <div class="text-2xl font-extrabold text-amber-600 mt-1.5 tabular-nums">{{ $statsDibayar->jml_pending ?? 0 }}</div>
            <div class="text-xs text-slate-400 mt-1">Belum diputuskan oleh atasan</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.06)] border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/90 text-slate-500 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200/80">
                        <th class="px-4 py-3.5 w-12 text-center">No</th>
                        <th class="px-4 py-3.5">Pegawai</th>
                        <th class="px-4 py-3.5">Unit Kerja</th>
                        <th class="px-4 py-3.5">Jenis</th>
                        <th class="px-4 py-3.5">Tanggal</th>
                        <th class="px-4 py-3.5">Jam Kerja</th>
                        <th class="px-4 py-3.5 text-center">Durasi (Mnt)</th>
                        <th class="px-4 py-3.5 text-center">Status</th>
                        <th class="px-4 py-3.5">Alasan</th>
                        <th class="px-4 py-3.5 text-center w-28">Aksi Web</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($rowsDibayar as $i => $r)
                    <tr class="hover:bg-sky-50/35 transition-colors">
                        <td class="px-4 py-3.5 text-slate-400 text-center font-bold tabular-nums">{{ $i + 1 }}</td>
                        <td class="px-4 py-3.5">
                            <span class="font-bold text-slate-800 block">{{ $r['nama'] }}</span>
                            <span class="text-[11px] text-slate-400 font-mono tabular-nums">{{ $r['nik'] }}</span>
                        </td>
                        <td class="px-4 py-3.5 font-semibold text-slate-600">{{ $r['unit'] }}</td>
                        <td class="px-4 py-3.5">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $r['jenis'] === 'On-Call' ? 'bg-rose-50 text-rose-600 border border-rose-200/80' : 'bg-sky-50 text-sky-700 border border-sky-200/80' }}">
                                {{ $r['jenis'] }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-slate-600 whitespace-nowrap">{{ $r['tanggal'] }}</td>
                        <td class="px-4 py-3.5 font-mono text-xs text-slate-700 whitespace-nowrap tabular-nums">{{ $r['jam_masuk'] }} - {{ $r['jam_keluar'] }}</td>
                        <td class="px-4 py-3.5 text-center font-extrabold text-slate-800 tabular-nums">{{ $r['durasi'] }}</td>
                        <td class="px-4 py-3.5 text-center">
                            @if($r['status'] === 'Disetujui')
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Disetujui</span>
                            @elseif($r['status'] === 'Ditolak')
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Ditolak</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Pending</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-slate-600 text-xs max-w-xs">{{ $r['alasan'] }}</td>
                        <td class="px-4 py-3.5 text-center">
                            @if($r['status'] === 'Pending')
                            <div class="flex items-center justify-center gap-1.5">
                                <form action="{{ route('laporan-payroll.lembur.validasi', $r['id']) }}" method="POST" onsubmit="return confirm('Setujui pengajuan lembur ini?');">
                                    @csrf
                                    <input type="hidden" name="status" value="Disetujui">
                                    <button type="submit" class="p-1.5 bg-emerald-50 text-emerald-600 hover:bg-emerald-100 rounded-lg border border-emerald-200/70 transition-all" title="Setujui">
                                        <i data-lucide="check" class="w-4 h-4"></i>
                                    </button>
                                </form>
                                <button type="button"
                                    data-type="lembur"
                                    data-id="{{ $r['id'] }}"
                                    data-nama="{{ $r['nama'] }}"
                                    onclick="openRejectModal(this.dataset.type, this.dataset.id, this.dataset.nama)"
                                    class="p-1.5 bg-rose-50 text-rose-600 hover:bg-rose-100 rounded-lg border border-rose-200/70 transition-all" title="Tolak">
                                    <i data-lucide="x" class="w-4 h-4"></i>
                                </button>
                            </div>
                            @else
                            <span class="text-[11px] font-medium text-slate-400">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="px-4 py-12 text-center text-slate-400 font-bold">
                            Tidak ada pengajuan lembur berbayar pada periode ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- ======================================================== --}}
    {{-- TAB 2: SALDO BANK JAM PEGAWAI (KOMPENSASI JAM) --}}
    {{-- ======================================================== --}}
    @if($tab === 'bank_jam')
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Pegawai Sistem Ganti Jam</div>
            <div class="text-2xl font-extrabold text-slate-900 mt-1.5 tabular-nums">{{ count($rowsBankJam) }} Pegawai</div>
            <div class="text-xs text-slate-400 mt-1">Pegawai unit non-bayar yang memiliki saldo jam kerja kompensasi</div>
        </div>
        <div class="bg-white rounded-2xl border border-indigo-200/70 p-5 shadow-xs">
            <div class="text-[11px] font-bold text-indigo-600 uppercase tracking-wider">Total Saldo Jam Aktif (Akumulasi Sepanjang Masa)</div>
            <div class="text-2xl font-extrabold text-indigo-600 mt-1.5 tabular-nums">{{ number_format($totalSaldoMenitSemua ?? 0, 0, ',', '.') }} Menit</div>
            <div class="text-xs text-slate-400 mt-1">Akumulasi tabungan menit kerja yang siap digunakan untuk kompensasi</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.06)] border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/90 text-slate-500 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200/80">
                        <th class="px-4 py-3.5 w-12 text-center">No</th>
                        <th class="px-4 py-3.5">Pegawai</th>
                        <th class="px-4 py-3.5">Unit Kerja</th>
                        <th class="px-4 py-3.5 text-center">Saldo Awal (+)</th>
                        <th class="px-4 py-3.5 text-center">Lembur App (+)</th>
                        <th class="px-4 py-3.5 text-center">Total Diperoleh (+)</th>
                        <th class="px-4 py-3.5 text-center">Digunakan (-)</th>
                        <th class="px-4 py-3.5 text-center">Saldo Tersedia (=)</th>
                        <th class="px-4 py-3.5 text-center w-32">Kelola Saldo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($rowsBankJam as $i => $b)
                    <tr class="hover:bg-sky-50/35 transition-colors">
                        <td class="px-4 py-3.5 text-slate-400 text-center font-bold tabular-nums">{{ $i + 1 }}</td>
                        <td class="px-4 py-3.5">
                            <span class="font-bold text-slate-800 block">{{ $b['nama'] }}</span>
                            <span class="text-[11px] text-slate-400 font-mono tabular-nums">{{ $b['nik'] }}</span>
                        </td>
                        <td class="px-4 py-3.5 font-semibold text-slate-600">{{ $b['unit'] }}</td>
                        <td class="px-4 py-3.5 text-center tabular-nums">
                            <span class="font-bold text-slate-700">{{ $b['saldo_awal_menit'] }} mnt</span>
                            @if(!empty($b['keterangan_saldo']))
                                <span class="block text-[10px] text-slate-400 truncate max-w-[130px] mx-auto" title="{{ $b['keterangan_saldo'] }}">{{ $b['keterangan_saldo'] }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-center font-bold text-sky-600 tabular-nums">
                            + {{ $b['menit_aplikasi'] }} mnt
                        </td>
                        <td class="px-4 py-3.5 text-center font-bold text-emerald-600 tabular-nums">
                            + {{ $b['menit_diperoleh'] }} mnt
                        </td>
                        <td class="px-4 py-3.5 text-center font-bold text-rose-500 tabular-nums">
                            - {{ $b['menit_digunakan'] }} mnt
                        </td>
                        <td class="px-4 py-3.5 text-center tabular-nums">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold {{ $b['saldo_menit'] > 0 ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-slate-100 text-slate-400' }}">
                                <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                                {{ $b['saldo_menit'] }} Menit
                            </span>
                            @if(!empty($b['saldo_jam_info']))
                                <span class="block text-[10px] text-slate-400 mt-0.5 font-semibold">({{ $b['saldo_jam_info'] }})</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            @if($canInputSaldo)
                            <button type="button"
                                data-user-id="{{ $b['user_id'] }}"
                                data-nama="{{ $b['nama'] }}"
                                data-unit="{{ $b['unit'] }}"
                                data-saldo-awal="{{ $b['saldo_awal_menit'] }}"
                                data-keterangan="{{ $b['keterangan_saldo'] ?? '' }}"
                                data-aplikasi="{{ $b['menit_aplikasi'] }}"
                                data-digunakan="{{ $b['menit_digunakan'] }}"
                                data-saldo="{{ $b['saldo_menit'] }}"
                                onclick="openSetSaldoModal(this.dataset.userId, this.dataset.nama, this.dataset.unit, this.dataset.saldoAwal, this.dataset.keterangan, this.dataset.aplikasi, this.dataset.digunakan, this.dataset.saldo)"
                                class="px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200/70 text-xs font-bold rounded-xl transition-all inline-flex items-center gap-1.5 active:scale-95"
                                title="Input saldo awal / penyesuaian">
                                <i data-lucide="edit-3" class="w-3.5 h-3.5"></i> Set Saldo
                            </button>
                            @else
                            <span class="text-xs text-slate-400">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-5 py-12 text-center text-slate-400 font-bold">
                            Belum ada pegawai pada unit kerja dengan kebijakan Ganti Jam Kerja.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- ======================================================== --}}
    {{-- TAB 3: RIWAYAT PENGAMBILAN WAKTU LEMBUR --}}
    {{-- ======================================================== --}}
    @if($tab === 'pengambilan')
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Klaim Waktu</div>
            <div class="text-2xl font-extrabold text-slate-900 mt-1.5 tabular-nums">{{ $statsPengambilan->total_pengajuan ?? 0 }}</div>
            <div class="text-xs text-slate-400 mt-1">Pengajuan datang lambat / pulang cepat</div>
        </div>
        <div class="bg-white rounded-2xl border border-indigo-200/70 p-5 shadow-xs">
            <div class="text-[11px] font-bold text-indigo-600 uppercase tracking-wider">Total Durasi Disetujui</div>
            <div class="text-2xl font-extrabold text-indigo-600 mt-1.5 tabular-nums">
                {{ number_format($statsPengambilan->total_menit_disetujui ?? 0, 0, ',', '.') }} Menit
            </div>
            <div class="text-xs text-slate-400 mt-1">{{ $statsPengambilan->total_menit_disetujui ?? 0 }} menit terpotong dari saldo bank jam</div>
        </div>
        <div class="bg-white rounded-2xl border border-amber-200/70 p-5 shadow-xs">
            <div class="text-[11px] font-bold text-amber-600 uppercase tracking-wider">Menunggu Validasi Atasan</div>
            <div class="text-2xl font-extrabold text-amber-600 mt-1.5 tabular-nums">{{ $statsPengambilan->jml_pending ?? 0 }}</div>
            <div class="text-xs text-slate-400 mt-1">Klaim waktu yang perlu disetujui</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.06)] border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/90 text-slate-500 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200/80">
                        <th class="px-4 py-3.5 w-12 text-center">No</th>
                        <th class="px-4 py-3.5">Pegawai</th>
                        <th class="px-4 py-3.5">Unit Kerja</th>
                        <th class="px-4 py-3.5">Tanggal Dinas</th>
                        <th class="px-4 py-3.5">Jenis Kompensasi</th>
                        <th class="px-4 py-3.5 text-center">Durasi Ambil</th>
                        <th class="px-4 py-3.5 text-center">Status</th>
                        <th class="px-4 py-3.5">Alasan Pegawai</th>
                        <th class="px-4 py-3.5">Validator</th>
                        <th class="px-4 py-3.5 text-center w-28">Aksi Web</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($rowsPengambilan as $i => $p)
                    <tr class="hover:bg-sky-50/35 transition-colors">
                        <td class="px-4 py-3.5 text-slate-400 text-center font-bold tabular-nums">{{ $i + 1 }}</td>
                        <td class="px-4 py-3.5">
                            <span class="font-bold text-slate-800 block">{{ $p['nama'] }}</span>
                            <span class="text-[11px] text-slate-400 font-mono tabular-nums">{{ $p['nik'] }}</span>
                        </td>
                        <td class="px-4 py-3.5 font-semibold text-slate-600">{{ $p['unit'] }}</td>
                        <td class="px-4 py-3.5 font-bold text-slate-700 whitespace-nowrap">{{ $p['tanggal'] }}</td>
                        <td class="px-4 py-3.5">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $p['tipe_raw'] === 'masuk_diperlambat' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-sky-50 text-sky-700 border border-sky-200' }}">
                                {{ $p['tipe_label'] }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-center font-extrabold text-indigo-700 tabular-nums">{{ $p['durasi_teks'] }}</td>
                        <td class="px-4 py-3.5 text-center">
                            @if($p['status'] === 'Disetujui')
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Disetujui</span>
                            @elseif($p['status'] === 'Ditolak')
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Ditolak</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Pending</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-slate-600 text-xs max-w-xs">{{ $p['keterangan'] }}</td>
                        <td class="px-4 py-3.5 text-xs text-slate-500">
                            {{ $p['validator_nama'] ?? '—' }}
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            @if($p['status'] === 'Pending')
                            <div class="flex items-center justify-center gap-1.5">
                                <form action="{{ route('laporan-payroll.lembur.validasi-pengambilan', $p['id']) }}" method="POST" onsubmit="return confirm('Setujui pengambilan waktu lembur ini?');">
                                    @csrf
                                    <input type="hidden" name="status" value="Disetujui">
                                    <button type="submit" class="p-1.5 bg-emerald-50 text-emerald-600 hover:bg-emerald-100 rounded-lg border border-emerald-200/70 transition-all" title="Setujui">
                                        <i data-lucide="check" class="w-4 h-4"></i>
                                    </button>
                                </form>
                                <button type="button"
                                    data-type="pengambilan"
                                    data-id="{{ $p['id'] }}"
                                    data-nama="{{ $p['nama'] }}"
                                    onclick="openRejectModal(this.dataset.type, this.dataset.id, this.dataset.nama)"
                                    class="p-1.5 bg-rose-50 text-rose-600 hover:bg-rose-100 rounded-lg border border-rose-200/70 transition-all" title="Tolak">
                                    <i data-lucide="x" class="w-4 h-4"></i>
                                </button>
                            </div>
                            @else
                            <span class="text-[11px] font-medium text-slate-400">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="px-4 py-12 text-center text-slate-400 font-bold">
                            Tidak ada pengajuan pengambilan waktu lembur pada periode ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>

{{-- MODAL TOLAK PENGAJUAN (WEB) --}}
<div id="modalReject" onclick="closeRejectModal()" class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4">
    <div onclick="event.stopPropagation()" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200/80">
        <div class="flex items-center gap-3 mb-4 pb-3 border-b border-slate-100">
            <div class="w-10 h-10 bg-rose-100 text-rose-600 rounded-xl flex items-center justify-center shrink-0">
                <i data-lucide="alert-circle" class="w-5 h-5"></i>
            </div>
            <div>
                <h4 class="text-base font-extrabold text-slate-900">Tolak Pengajuan</h4>
                <p id="rejectPegawaiText" class="text-xs text-slate-500">Pegawai: -</p>
            </div>
        </div>

        <form id="formReject" method="POST" action="">
            @csrf
            <input type="hidden" name="status" value="Ditolak">

            <div class="mb-4">
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Alasan Penolakan <span class="text-rose-500">*</span></label>
                <textarea name="catatan" id="catatanReject" rows="3" required placeholder="Tuliskan alasan penolakan..."
                    class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-semibold text-slate-700 outline-none focus:bg-white focus:ring-2 focus:ring-rose-500/20 focus:border-rose-400"></textarea>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeRejectModal()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-all">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-rose-600 hover:bg-rose-700 text-white transition-all shadow-md">
                    Tolak Pengajuan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL INPUT / PENYESUAIAN SALDO JAM LEMBUR --}}
<div id="modalSetSaldo" onclick="closeSetSaldoModal()" class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4">
    <div onclick="event.stopPropagation()" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200/80">
        <div class="flex items-center gap-3 mb-4 pb-3 border-b border-slate-100">
            <div class="w-10 h-10 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center shrink-0">
                <i data-lucide="wallet" class="w-5 h-5"></i>
            </div>
            <div>
                <h4 class="text-base font-extrabold text-slate-900">Set Saldo Jam Lembur</h4>
                <p id="setSaldoPegawaiText" class="text-xs text-slate-500">Pegawai: -</p>
            </div>
        </div>

        <div class="bg-slate-50 border border-slate-200/70 rounded-xl p-3.5 mb-4 text-xs space-y-1.5">
            <div class="flex justify-between text-slate-600">
                <span>Lembur Tercatat di Aplikasi:</span>
                <span id="setSaldoAplikasiText" class="font-bold text-slate-800 tabular-nums">0 menit</span>
            </div>
            <div class="flex justify-between text-slate-600">
                <span>Sudah Diambil (Disetujui):</span>
                <span id="setSaldoDiambilText" class="font-bold text-rose-600 tabular-nums">0 menit</span>
            </div>
            <div class="border-t border-slate-200 pt-1.5 flex justify-between font-bold text-indigo-700">
                <span>Estimasi Saldo Tersedia:</span>
                <span id="setSaldoTotalPreviewText" class="tabular-nums">0 menit</span>
            </div>
        </div>

        <form id="formSetSaldo" method="POST" action="">
            @csrf

            <div class="mb-4">
                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                    Saldo Awal / Penyesuaian Saldo (Menit) <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <input type="number" name="saldo_awal_menit" id="inputSaldoAwalMenit" min="0" required
                        oninput="updateSaldoPreview()"
                        class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-extrabold text-slate-800 outline-none focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 tabular-nums"
                        placeholder="Contoh: 180 (untuk 3 jam)">
                    <span class="absolute right-3.5 top-2.5 text-xs font-bold text-slate-400">Menit</span>
                </div>
                <p class="text-[11px] text-slate-400 mt-1">
                    Masukkan total akumulasi jam lembur tahun lalu atau lembur manual yang diberikan kepada pegawai.
                </p>
            </div>

            <div class="mb-5">
                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                    Keterangan / Alasan Penyesuaian
                </label>
                <input type="text" name="keterangan" id="inputKeteranganSaldo"
                    class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 outline-none focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500"
                    placeholder="Misal: Saldo akumulasi 2025 / kompensasi tugas">
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeSetSaldoModal()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-all">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-indigo-600 hover:bg-indigo-700 text-white transition-all shadow-md">
                    Simpan Saldo Lembur
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentAplikasiMenit = 0;
    let currentDiambilMenit = 0;

    function openSetSaldoModal(userId, nama, unit, saldoAwal, keterangan, menitAplikasi, menitDigunakan, saldoTotal) {
        const modal = document.getElementById('modalSetSaldo');
        const form = document.getElementById('formSetSaldo');
        const pegawaiText = document.getElementById('setSaldoPegawaiText');
        const inputSaldo = document.getElementById('inputSaldoAwalMenit');
        const inputKet = document.getElementById('inputKeteranganSaldo');
        const aplikasiText = document.getElementById('setSaldoAplikasiText');
        const diambilText = document.getElementById('setSaldoDiambilText');

        form.action = '/laporan-payroll/lembur/saldo-manual/' + userId;
        pegawaiText.innerText = nama + ' (' + unit + ')';
        inputSaldo.value = saldoAwal || 0;
        inputKet.value = keterangan || '';

        currentAplikasiMenit = parseInt(menitAplikasi) || 0;
        currentDiambilMenit = parseInt(menitDigunakan) || 0;

        aplikasiText.innerText = '+ ' + currentAplikasiMenit + ' menit';
        diambilText.innerText = '- ' + currentDiambilMenit + ' menit';

        updateSaldoPreview();
        modal.classList.remove('hidden');
    }

    function closeSetSaldoModal() {
        document.getElementById('modalSetSaldo').classList.add('hidden');
    }

    function updateSaldoPreview() {
        const inputSaldo = document.getElementById('inputSaldoAwalMenit');
        const previewText = document.getElementById('setSaldoTotalPreviewText');
        const val = parseInt(inputSaldo.value) || 0;
        const total = Math.max(0, (val + currentAplikasiMenit) - currentDiambilMenit);
        const jam = Math.floor(total / 60);
        const mnt = total % 60;
        const jamStr = jam > 0 ? (jam + ' jam ') : '';
        previewText.innerText = total + ' menit (' + jamStr + mnt + ' mnt)';
    }

    function openRejectModal(type, id, nama) {
        const modal = document.getElementById('modalReject');
        const form = document.getElementById('formReject');
        const pegawaiText = document.getElementById('rejectPegawaiText');
        const catatan = document.getElementById('catatanReject');

        catatan.value = '';
        pegawaiText.innerText = 'Pegawai: ' + nama;

        if (type === 'lembur') {
            form.action = '/laporan-payroll/lembur/validasi/' + id;
        } else {
            form.action = '/laporan-payroll/lembur/validasi-pengambilan/' + id;
        }

        modal.classList.remove('hidden');
    }

    function closeRejectModal() {
        document.getElementById('modalReject').classList.add('hidden');
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeRejectModal();
            closeSetSaldoModal();
        }
    });

    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
@endsection
