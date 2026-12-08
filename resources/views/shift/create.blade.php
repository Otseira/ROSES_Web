@extends('layouts.app')
@section('title', 'Tambah Shift')
@section('page_title', 'Master Shift')

@section('content')
<div class="max-w-2xl mx-auto mb-10 space-y-5">

    <div>
        <a href="{{ route('master-shift.index') }}" class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-slate-500 hover:text-slate-900 transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Master Shift
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.06)] border border-slate-200/80 overflow-hidden">
        <div class="p-6 sm:p-8 border-b border-slate-100 flex items-center gap-4 bg-slate-50/50">
            <div class="w-12 h-12 bg-emerald-500 text-white rounded-2xl flex items-center justify-center shadow-md shadow-emerald-500/20 shrink-0">
                <i data-lucide="clock" class="w-6 h-6"></i>
            </div>
            <div>
                <h3 class="text-lg font-extrabold text-slate-900">Tambah Shift Baru</h3>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Buat aturan jam kerja operasional untuk jadwal dinas.</p>
            </div>
        </div>

        <div class="p-6 sm:p-8">
            @if($errors->any())
            <div class="mb-5 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-sm font-semibold text-rose-700 flex items-center gap-2">
                <i data-lucide="alert-triangle" class="w-4 h-4 text-rose-600 shrink-0"></i>
                <span>{{ $errors->first() }}</span>
            </div>
            @endif

            <form method="POST" action="{{ route('master-shift.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nama Shift <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_shift" value="{{ old('nama_shift') }}" required
                        placeholder="Contoh: RANAP - Pagi"
                        class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 outline-none focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Unit Kerja</label>
                    <select name="unit_kerja_id"
                        class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 outline-none focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 cursor-pointer transition-all">
                        <option value="">— Umum / Semua Unit —</option>
                        @foreach($units as $u)
                        <option value="{{ $u->id }}" {{ old('unit_kerja_id')==$u->id ? 'selected' : '' }}>
                            {{ $u->nama_unit }} @if($u->deskripsi) • {{ $u->deskripsi }} @endif
                        </option>
                        @endforeach
                    </select>
                    <p class="text-[11px] text-slate-400 mt-1.5">Shift hanya akan muncul di palet roster unit yang dipilih.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Jam Masuk <span class="text-rose-500">*</span></label>
                        <input type="time" name="jam_masuk" value="{{ old('jam_masuk') }}" required
                            class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-mono font-bold text-slate-800 outline-none focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Jam Pulang <span class="text-rose-500">*</span></label>
                        <input type="time" name="jam_pulang" value="{{ old('jam_pulang') }}" required
                            class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-mono font-bold text-slate-800 outline-none focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Toleransi Keterlambatan (Menit)</label>
                    <input type="number" name="toleransi_terlambat_menit" value="{{ old('toleransi_terlambat_menit', 5) }}" min="0"
                        class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-mono font-bold text-slate-800 outline-none focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all tabular-nums">
                    <p class="text-[11px] text-slate-400 mt-1.5">Isi 0 jika karyawan tidak diberikan toleransi keterlambatan.</p>
                </div>

                <div class="flex justify-end gap-3 pt-5 border-t border-slate-100">
                    <a href="{{ route('master-shift.index') }}"
                        class="px-5 py-2.5 rounded-xl text-sm font-bold text-slate-600 border border-slate-200 hover:bg-slate-50 transition-all">Batal</a>
                    <button type="submit"
                        class="px-6 py-2.5 rounded-xl text-sm font-bold bg-emerald-600 hover:bg-emerald-700 text-white shadow-lg shadow-emerald-600/20 transition-all active:scale-95 flex items-center gap-2">
                        <i data-lucide="save" class="w-4 h-4"></i> Simpan Shift
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    if (typeof lucide !== 'undefined') lucide.createIcons();
</script>
@endsection
