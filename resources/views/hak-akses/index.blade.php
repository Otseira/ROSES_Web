@extends('layouts.app')
@section('title', 'Hak Akses')
@section('page_title', 'Pengaturan Hak Akses (ACL)')

@section('content')
<div class="space-y-5 mb-10">

    {{-- Header Command Banner (Super Admin) --}}
    <div class="relative bg-gradient-to-br from-[#0b1220] via-slate-900 to-rose-950/80 rounded-2xl p-5 sm:p-6 shadow-lg shadow-slate-900/10 overflow-hidden text-white border border-rose-500/20">
        <div class="absolute -top-24 -right-24 w-72 h-72 bg-rose-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-16 w-64 h-64 bg-sky-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-1.5">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-500/20 text-rose-200 border border-rose-400/30">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                        Zona Super Admin
                    </span>
                    <span class="text-[11px] font-bold bg-white/10 text-slate-200 px-2.5 py-0.5 rounded-full border border-white/10 tabular-nums">
                        {{ $users->count() }} Akun Terdaftar
                    </span>
                </div>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">Otorisasi Modul Sistem (ACL)</h2>
                <p class="text-xs sm:text-sm text-slate-300 mt-1">Pantau dan kelola hak akses modul fitur untuk setiap pegawai terdaftar.</p>
            </div>
        </div>
    </div>

    {{-- Alert --}}
    @if(session('success'))
    <div class="px-5 py-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-sm font-semibold text-emerald-800 flex items-center justify-between gap-3">
        <div class="flex items-center gap-2.5">
            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 text-lg leading-none">&times;</button>
    </div>
    @endif

    {{-- Table Card --}}
    <div class="bg-white rounded-2xl shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.06)] border border-slate-200/80 overflow-hidden">

        {{-- Instant Client Filter Bar --}}
        <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="relative w-full sm:max-w-sm">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" id="cari-acl" placeholder="Cari nama, NIK, atau unit pegawai..."
                    class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-semibold text-slate-700 outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-400 transition-all">
            </div>
            <p class="text-xs text-slate-500 font-medium">Klik <strong>Atur Akses</strong> untuk menyesuaikan modul setiap akun.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead>
                    <tr class="bg-slate-50/90 text-slate-500 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200/80">
                        <th class="px-6 py-3.5 text-left w-1/3">Pegawai</th>
                        <th class="px-5 py-3.5 text-left w-1/2">Modul yang Dimiliki</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach($users as $u)
                    @php
                        $fotoUrl = \App\Services\PrivateMediaUrl::make($u->foto_profil);
                        $searchToken = mb_strtolower(($u->name ?? '') . ' ' . ($u->nik ?? '') . ' ' . ($u->unitKerja->nama_unit ?? ''));
                    @endphp
                    <tr class="acl-row hover:bg-rose-50/25 transition-colors group" data-search="{{ $searchToken }}">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3.5">
                                @if($fotoUrl)
                                    <img src="{{ $fotoUrl }}" alt="{{ $u->name }}" class="w-10 h-10 rounded-full object-cover border border-slate-200 shrink-0">
                                @else
                                    <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center font-bold text-sm group-hover:bg-rose-100 group-hover:text-rose-600 transition-colors shrink-0">
                                        {{ strtoupper(substr($u->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <div class="text-sm font-bold text-slate-800">{{ $u->name }}</div>
                                    <div class="text-xs font-medium text-slate-400 mt-0.5">
                                        <span class="font-mono tabular-nums">{{ $u->nik }}</span> • {{ $u->unitKerja->nama_unit ?? '-' }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex flex-wrap gap-1.5">
                                @forelse($u->moduls as $modul)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-slate-50 text-slate-700 border border-slate-200/80 group-hover:border-sky-300/70 group-hover:bg-sky-50/50 transition-colors">
                                        <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-sky-600"></i> {{ $modul->nama_modul }}
                                    </span>
                                @empty
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold bg-rose-50 text-rose-600 border border-rose-200/80">
                                        <i data-lucide="x-circle" class="w-3.5 h-3.5"></i> Belum ada akses
                                    </span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <a href="/hak-akses/{{ $u->id }}/edit" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 hover:border-rose-400 hover:text-rose-600 text-slate-700 rounded-xl text-xs sm:text-sm font-bold shadow-xs transition-all">
                                <i data-lucide="sliders-horizontal" class="w-4 h-4"></i> Atur Akses
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    (function () {
        const searchInput = document.getElementById('cari-acl');
        const rows = document.querySelectorAll('.acl-row');
        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const q = searchInput.value.trim().toLowerCase();
                rows.forEach(function (tr) {
                    const hay = tr.dataset.search || '';
                    tr.style.display = (!q || hay.includes(q)) ? '' : 'none';
                });
            });
        }
        if (typeof lucide !== 'undefined') lucide.createIcons();
    })();
</script>
@endsection
