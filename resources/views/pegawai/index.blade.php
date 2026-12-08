@extends('layouts.app')
@section('title', 'Master Pegawai')
@section('page_title', 'Manajemen Data Pegawai')

@section('content')
@php
$roleLabels = [
    'staf' => 'Staf',
    'kepala_unit' => 'Kepala Unit',
    'penanggung_jawab' => 'Penanggung Jawab',
    'manajer' => 'Manajer',
    'direktur' => 'Direktur',
    'hrd' => 'HRD',
    'superadmin' => 'Super Admin',
];
$roleColors = [
    'staf' => 'bg-slate-100 text-slate-700 border-slate-200',
    'kepala_unit' => 'bg-teal-50 text-teal-700 border-teal-200/80',
    'penanggung_jawab' => 'bg-cyan-50 text-cyan-700 border-cyan-200/80',
    'manajer' => 'bg-sky-50 text-sky-700 border-sky-200/80',
    'direktur' => 'bg-indigo-50 text-indigo-700 border-indigo-200/80',
    'hrd' => 'bg-purple-50 text-purple-700 border-purple-200/80',
    'superadmin' => 'bg-rose-50 text-rose-700 border-rose-200/80',
];
@endphp

<div class="space-y-5 mb-10">

    {{-- Header Command Banner --}}
    <div class="relative bg-gradient-to-br from-[#0b1220] via-slate-900 to-slate-800 rounded-2xl p-5 sm:p-6 shadow-lg shadow-slate-900/10 overflow-hidden text-white border border-slate-700/40">
        <div class="absolute -top-24 -right-24 w-72 h-72 bg-sky-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-16 w-64 h-64 bg-emerald-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-1.5">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-sky-500/15 text-sky-300 border border-sky-400/25">
                        <i data-lucide="users" class="w-3.5 h-3.5"></i>
                        <span class="tabular-nums">{{ $pegawai->count() }}</span> Pegawai
                    </span>
                    @if(request('unit'))
                    <span class="text-[11px] font-bold bg-white/10 text-sky-200 px-2.5 py-0.5 rounded-full border border-white/10">
                        Unit: {{ $units->firstWhere('id', request('unit'))?->nama_unit }}
                    </span>
                    @endif
                </div>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">Daftar Tenaga Medis &amp; Staf</h2>
                <p class="text-xs sm:text-sm text-slate-300 mt-1">
                    @if(request('q'))
                        Menampilkan hasil pencarian "<strong class="text-white">{{ request('q') }}</strong>" —
                    @endif
                    Kelola data personal, penempatan unit kerja, dan hak akses sistem.
                </p>
            </div>

            <div class="flex flex-wrap gap-2.5 shrink-0">
                <a href="/master-pegawai/import"
                    class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold shadow-lg shadow-emerald-500/20 transition-all active:scale-95 flex items-center gap-2">
                    <i data-lucide="upload" class="w-4 h-4"></i> Import CSV
                </a>
                <a href="/master-pegawai/create"
                    class="bg-sky-500 hover:bg-sky-600 text-white px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold shadow-lg shadow-sky-500/20 transition-all active:scale-95 flex items-center gap-2">
                    <i data-lucide="plus" class="w-4 h-4"></i> Tambah Pegawai
                </a>
            </div>
        </div>
    </div>

    {{-- Alerts --}}
    @if (session('success'))
    <div class="px-5 py-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-semibold flex items-center justify-between gap-3">
        <div class="flex items-center gap-2.5">
            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 text-lg leading-none">&times;</button>
    </div>
    @endif

    @if (session('import_errors') && count(session('import_errors')) > 0)
    <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl">
        <div class="flex items-center gap-2 mb-2">
            <i data-lucide="alert-triangle" class="w-5 h-5 text-amber-600"></i>
            <span class="font-bold text-amber-900 text-sm">Beberapa data gagal diimport:</span>
        </div>
        <ul class="list-disc list-inside text-xs sm:text-sm text-amber-800 space-y-1 max-h-40 overflow-y-auto">
            @foreach (session('import_errors') as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Main Card: Filter + Table --}}
    <div class="bg-white rounded-2xl shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.06)] border border-slate-200/80 overflow-hidden">

        {{-- Filter Bar --}}
        <div class="p-5 border-b border-slate-100 bg-slate-50/50">
            <form method="GET" action="/master-pegawai" class="flex flex-col lg:flex-row gap-3 lg:items-center">
                <div class="flex items-center gap-2">
                    <i data-lucide="filter" class="w-4 h-4 text-slate-400 shrink-0"></i>
                    <select name="unit" onchange="this.form.submit()"
                        class="px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-semibold text-slate-700 outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 cursor-pointer">
                        <option value="">Semua Unit ({{ $units->count() }} unit)</option>
                        @foreach($units as $u)
                        <option value="{{ $u->id }}" {{ request('unit')==$u->id ? 'selected' : '' }}>
                            {{ $u->nama_unit }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex-1 flex flex-wrap gap-2">
                    <div class="relative flex-1 min-w-[200px] max-w-md">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, username, atau NIK..."
                            class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-semibold text-slate-700 outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500">
                    </div>
                    <button type="submit"
                        class="bg-slate-900 hover:bg-slate-800 text-white px-5 py-2.5 rounded-xl text-sm font-bold transition-all active:scale-95">
                        Cari
                    </button>
                    @if(request('unit') || request('q'))
                    <a href="/master-pegawai"
                        class="bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 px-4 py-2.5 rounded-xl text-sm font-bold transition-all flex items-center gap-1.5">
                        <i data-lucide="rotate-ccw" class="w-4 h-4"></i> Reset
                    </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead>
                    <tr class="bg-slate-50/90 text-slate-500 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200/80">
                        <th class="px-6 py-3.5 text-left">Karyawan</th>
                        <th class="px-5 py-3.5 text-left">Unit Kerja</th>
                        <th class="px-5 py-3.5 text-left">Hak Akses</th>
                        <th class="px-5 py-3.5 text-left">Unit yang Dikelola</th>
                        <th class="px-5 py-3.5 text-left">Kontak</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($pegawai as $p)
                    @php
                        $fotoUrl = \App\Services\PrivateMediaUrl::make($p->foto_profil);
                    @endphp
                    <tr class="hover:bg-sky-50/35 transition-colors group">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3.5">
                                @if($fotoUrl)
                                    <img src="{{ $fotoUrl }}" alt="{{ $p->name }}" class="w-10 h-10 rounded-full object-cover border border-slate-200 shrink-0">
                                @else
                                    <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center font-bold text-sm group-hover:bg-sky-100 group-hover:text-sky-700 transition-colors shrink-0">
                                        {{ strtoupper(substr($p->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-bold text-slate-800">{{ $p->name }}</span>
                                        @if(!$p->is_active)
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-50 text-rose-600 border border-rose-200">Nonaktif</span>
                                        @endif
                                    </div>
                                    <div class="text-xs font-medium text-slate-400 mt-0.5">
                                        <span class="text-slate-500 font-semibold">{{ $p->username }}</span>
                                        @if($p->nik) · <span class="font-mono tabular-nums">NIK {{ $p->nik }}</span> @endif
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td class="px-5 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-sky-50 text-sky-700 border border-sky-200/70">
                                <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                                {{ $p->unitKerja?->nama_unit ?? 'Belum Diatur' }}
                            </span>
                        </td>

                        <td class="px-5 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $roleColors[$p->role] ?? 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                {{ $roleLabels[$p->role] ?? ucfirst($p->role) }}
                            </span>
                        </td>

                        <td class="px-5 py-4">
                            @forelse($p->managesUnits as $unit)
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 mb-1 mr-1 bg-indigo-50 text-indigo-700 border border-indigo-200/70 rounded-full text-[11px] font-bold">
                                <i data-lucide="briefcase" class="w-3 h-3"></i>
                                {{ $unit->nama_unit }}
                            </span>
                            @empty
                            <span class="text-xs text-slate-400 font-medium">—</span>
                            @endforelse
                        </td>

                        <td class="px-5 py-4 whitespace-nowrap text-xs font-medium text-slate-500">
                            <div class="flex flex-col gap-1">
                                <span class="inline-flex items-center gap-1.5 tabular-nums">
                                    <i data-lucide="phone" class="w-3.5 h-3.5 text-slate-400"></i>
                                    {{ $p->nomor_whatsapp ?? '—' }}
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <i data-lucide="mail" class="w-3.5 h-3.5 text-slate-400"></i>
                                    {{ $p->email ?? '—' }}
                                </span>
                            </div>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="/master-pegawai/{{ $p->id }}/edit"
                                    class="p-2 rounded-xl bg-amber-50 text-amber-600 hover:bg-amber-100 border border-amber-200/60 transition-colors inline-flex items-center justify-center"
                                    title="Edit">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                                <form action="/master-pegawai/{{ $p->id }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus pegawai ini?');" class="inline-block">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="p-2 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200/60 transition-colors inline-flex items-center justify-center"
                                        title="Hapus">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center gap-2.5">
                                <div class="w-14 h-14 bg-slate-100 rounded-2xl flex items-center justify-center text-slate-400">
                                    <i data-lucide="users" class="w-7 h-7"></i>
                                </div>
                                <p class="text-sm font-bold text-slate-600">Tidak ada data pegawai</p>
                                <p class="text-xs text-slate-400">
                                    @if(request('unit') || request('q'))
                                        Coba ubah filter atau reset pencarian.
                                    @else
                                        Tambahkan pegawai baru atau import via CSV.
                                    @endif
                                </p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
@endsection
