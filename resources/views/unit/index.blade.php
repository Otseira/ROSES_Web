@extends('layouts.app')
@section('title', 'Master Unit Kerja')
@section('page_title', 'Master Unit Kerja')

@section('content')
<div class="space-y-5 mb-10">

    {{-- Header Command Banner --}}
    <div class="relative bg-gradient-to-br from-[#0b1220] via-slate-900 to-slate-800 rounded-2xl p-5 sm:p-6 shadow-lg shadow-slate-900/10 overflow-hidden text-white border border-slate-700/40">
        <div class="absolute -top-24 -right-24 w-72 h-72 bg-emerald-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-16 w-64 h-64 bg-sky-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-500/15 text-emerald-300 border border-emerald-400/25 mb-2">
                    <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                    <span class="tabular-nums">{{ $units->total() }}</span> Unit Kerja
                </span>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">Daftar Unit Kerja</h2>
                <p class="text-xs sm:text-sm text-slate-300 mt-1">Kelola departemen, instalasi, dan kebijakan kompensasi lembur rumah sakit.</p>
            </div>

            <a href="{{ route('master-unit.create') }}"
                class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold shadow-lg shadow-emerald-500/20 transition-all active:scale-95 flex items-center gap-2 shrink-0">
                <i data-lucide="plus" class="w-4 h-4"></i> Tambah Unit Kerja
            </a>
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

    {{-- Main Card --}}
    <div class="bg-white rounded-2xl shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.06)] border border-slate-200/80 overflow-hidden">

        {{-- Search Bar --}}
        <div class="p-5 border-b border-slate-100 bg-slate-50/50">
            <form method="GET" action="{{ route('master-unit.index') }}" class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama unit kerja atau deskripsi..."
                        class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-semibold text-slate-700 outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all">
                </div>
                <div class="flex gap-2">
                    <button type="submit"
                        class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-sm font-bold transition-all flex items-center gap-2 active:scale-95">
                        <i data-lucide="filter" class="w-4 h-4"></i> Cari
                    </button>
                    @if(request('search'))
                    <a href="{{ route('master-unit.index') }}"
                        class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-100 text-slate-600 rounded-xl text-sm font-bold transition-all flex items-center gap-1.5">
                        <i data-lucide="x" class="w-4 h-4"></i> Reset
                    </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/90 text-slate-500 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200/80">
                        <th class="px-5 py-3.5 w-14 text-center">No</th>
                        <th class="px-5 py-3.5">Nama Unit Kerja</th>
                        <th class="px-5 py-3.5">Deskripsi / Keterangan</th>
                        <th class="px-5 py-3.5 text-center">Kebijakan Lembur</th>
                        <th class="px-5 py-3.5 text-center">Jumlah Pegawai</th>
                        <th class="px-6 py-3.5 text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($units as $index => $unit)
                    <tr class="hover:bg-sky-50/35 transition-colors">
                        <td class="px-5 py-4 text-sm font-bold text-slate-400 text-center tabular-nums">
                            {{ $units->firstItem() + $index }}
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-200/70 flex items-center justify-center shrink-0">
                                    <i data-lucide="building-2" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <span class="text-sm font-bold text-slate-800 block">{{ $unit->nama_unit }}</span>
                                    <span class="text-[11px] text-slate-400 font-mono tabular-nums">ID: #{{ $unit->id }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="text-sm font-medium text-slate-600">
                                {{ $unit->deskripsi ?: '— Tidak ada keterangan —' }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-center">
                            @if(($unit->jenis_lembur ?? 'dibayar') === 'ganti_jam')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200/80">
                                <i data-lucide="clock" class="w-3.5 h-3.5 text-amber-600"></i>
                                Ganti Jam Kerja
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                <i data-lucide="banknote" class="w-3.5 h-3.5 text-emerald-600"></i>
                                Lembur Dibayar
                            </span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-center">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold tabular-nums {{ $unit->users_count > 0 ? 'bg-sky-50 text-sky-700 border border-sky-200/70' : 'bg-slate-100 text-slate-400' }}">
                                <i data-lucide="users" class="w-3.5 h-3.5"></i>
                                {{ $unit->users_count }} Pegawai
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center gap-1.5">
                                <a href="{{ route('master-unit.edit', $unit->id) }}"
                                    class="p-2 rounded-xl bg-amber-50 text-amber-600 hover:bg-amber-100 border border-amber-200/60 transition-all"
                                    title="Edit Unit">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                                <form action="{{ route('master-unit.destroy', $unit->id) }}" method="POST"
                                    data-unit-name="{{ $unit->nama_unit }}"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus unit kerja \'' + this.dataset.unitName + '\'?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="p-2 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200/60 transition-all"
                                        title="Hapus Unit">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center justify-center gap-2.5">
                                <div class="w-14 h-14 bg-slate-100 rounded-2xl flex items-center justify-center text-slate-400">
                                    <i data-lucide="inbox" class="w-7 h-7"></i>
                                </div>
                                <p class="text-sm font-bold text-slate-600">Belum ada data unit kerja</p>
                                <p class="text-xs text-slate-400">Tambahkan unit kerja baru atau sesuaikan kata kunci pencarian.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($units->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/40">
            {{ $units->links() }}
        </div>
        @endif
    </div>
</div>

<script>
    if (typeof lucide !== 'undefined') lucide.createIcons();
</script>
@endsection
