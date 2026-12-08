@extends('layouts.app')
@section('title', 'Master Shift')
@section('page_title', 'Master Shift')

@section('content')
<div class="space-y-5 mb-10">

    {{-- Header Command Banner --}}
    <div class="relative bg-gradient-to-br from-[#0b1220] via-slate-900 to-slate-800 rounded-2xl p-5 sm:p-6 shadow-lg shadow-slate-900/10 overflow-hidden text-white border border-slate-700/40">
        <div class="absolute -top-24 -right-24 w-72 h-72 bg-emerald-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-16 w-64 h-64 bg-sky-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-500/15 text-emerald-300 border border-emerald-400/25 mb-2">
                    <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                    <span class="tabular-nums">{{ $shifts->count() }}</span> Shift Terdaftar
                </span>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">Daftar Shift Operasional</h2>
                <p class="text-xs sm:text-sm text-slate-300 mt-1">Kelola aturan jam masuk, jam pulang, dan toleransi keterlambatan per unit kerja.</p>
            </div>

            <a href="{{ route('master-shift.create') }}"
                class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold shadow-lg shadow-emerald-500/20 transition-all active:scale-95 flex items-center gap-2 shrink-0">
                <i data-lucide="plus" class="w-4 h-4"></i> Tambah Shift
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

    {{-- Table Card --}}
    <div class="bg-white rounded-2xl shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.06)] border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/90 text-slate-500 text-[11px] font-bold uppercase tracking-wider border-b border-slate-200/80">
                        <th class="px-6 py-3.5">Nama Shift</th>
                        <th class="px-5 py-3.5">Unit Kerja</th>
                        <th class="px-5 py-3.5">Jam Dinas</th>
                        <th class="px-5 py-3.5">Toleransi</th>
                        <th class="px-6 py-3.5 text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($shifts as $shift)
                    <tr class="hover:bg-sky-50/35 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 border border-sky-200/70 flex items-center justify-center shrink-0">
                                    <i data-lucide="clock" class="w-4 h-4"></i>
                                </div>
                                <span class="text-sm font-bold text-slate-800">{{ $shift->nama_shift }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            @if($shift->unitKerja)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-sky-50 text-sky-700 border border-sky-200/70">
                                <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                                {{ $shift->unitKerja->nama_unit }}
                            </span>
                            @if($shift->unitKerja->deskripsi)
                            <span class="block text-[11px] text-slate-400 mt-0.5">{{ $shift->unitKerja->deskripsi }}</span>
                            @endif
                            @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                Umum / Semua Unit
                            </span>
                            @endif
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-slate-100 text-slate-800 font-mono text-xs font-bold tabular-nums">
                                {{ substr((string) $shift->jam_masuk, 0, 5) }} – {{ substr((string) $shift->jam_pulang, 0, 5) }}
                            </span>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold tabular-nums {{ ($shift->toleransi_terlambat_menit ?? 0) > 0 ? 'bg-amber-50 text-amber-700 border border-amber-200/70' : 'bg-slate-100 text-slate-500' }}">
                                {{ $shift->toleransi_terlambat_menit }} mnt
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center gap-1.5">
                                <a href="{{ route('master-shift.edit', $shift->id) }}"
                                    class="p-2 rounded-xl bg-amber-50 text-amber-600 hover:bg-amber-100 border border-amber-200/60 transition-all"
                                    title="Edit">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                                <form action="{{ route('master-shift.destroy', $shift->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus shift ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="p-2 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200/60 transition-all"
                                        title="Hapus">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center gap-2.5">
                                <div class="w-14 h-14 bg-slate-100 rounded-2xl flex items-center justify-center text-slate-400">
                                    <i data-lucide="clock" class="w-7 h-7"></i>
                                </div>
                                <p class="text-sm font-bold text-slate-600">Belum ada data shift</p>
                                <p class="text-xs text-slate-400">Klik tombol "Tambah Shift" untuk membuat aturan jam kerja baru.</p>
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
    if (typeof lucide !== 'undefined') lucide.createIcons();
</script>
@endsection
