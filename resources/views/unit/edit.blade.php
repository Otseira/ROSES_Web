@extends('layouts.app')
@section('title', 'Edit Unit Kerja')
@section('page_title', 'Master Unit Kerja')

@section('content')
<div class="max-w-2xl mx-auto mb-10 space-y-5">

    <div>
        <a href="{{ route('master-unit.index') }}" class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-slate-500 hover:text-slate-900 transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Master Unit Kerja
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.06)] border border-slate-200/80 overflow-hidden">
        <div class="p-6 sm:p-8 border-b border-slate-100 flex items-center gap-4 bg-slate-50/50">
            <div class="w-12 h-12 bg-amber-500 text-white rounded-2xl flex items-center justify-center shadow-md shadow-amber-500/20 shrink-0">
                <i data-lucide="edit-3" class="w-6 h-6"></i>
            </div>
            <div>
                <h3 class="text-lg font-extrabold text-slate-900">Edit Unit Kerja</h3>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Perbarui informasi dan kebijakan lembur: <strong class="text-slate-700">{{ $unit->nama_unit }}</strong></p>
            </div>
        </div>

        <div class="p-6 sm:p-8">
            @if($errors->any())
            <div class="mb-5 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-sm font-semibold text-rose-700 flex items-center gap-2">
                <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600 shrink-0"></i>
                <span>{{ $errors->first() }}</span>
            </div>
            @endif

            <form method="POST" action="{{ route('master-unit.update', $unit->id) }}" class="space-y-6"
                x-data="{ jenis: @json(old('jenis_lembur', $unit->jenis_lembur ?? 'dibayar')) }">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Nama Unit Kerja <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="nama_unit" value="{{ old('nama_unit', $unit->nama_unit) }}" required
                        placeholder="Contoh: IGD, Rawat Inap, ICU, Farmasi, Keuangan"
                        class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 outline-none focus:bg-white focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition-all">
                    <p class="text-[11px] text-slate-400 mt-1.5">Nama unit kerja harus unik dan jelas.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                        Kebijakan Kompensasi Lembur <span class="text-rose-500">*</span>
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <label :class="jenis === 'dibayar' ? 'border-emerald-500 bg-emerald-50/40 ring-2 ring-emerald-500/20' : 'border-slate-200 bg-white hover:bg-slate-50'"
                            class="relative flex flex-col p-4 border-2 rounded-2xl cursor-pointer transition-all">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="banknote" class="w-5 h-5 text-emerald-600"></i>
                                    <span class="text-sm font-extrabold text-slate-800">Lembur Dibayar</span>
                                </div>
                                <input type="radio" name="jenis_lembur" value="dibayar" x-model="jenis"
                                    class="w-4 h-4 text-emerald-600 focus:ring-emerald-500">
                            </div>
                            <p class="text-xs text-slate-500 leading-relaxed">
                                Lembur dan On-Call dikompensasikan berupa uang insentif/honor lembur pada payroll.
                            </p>
                        </label>

                        <label :class="jenis === 'ganti_jam' ? 'border-amber-500 bg-amber-50/40 ring-2 ring-amber-500/20' : 'border-slate-200 bg-white hover:bg-slate-50'"
                            class="relative flex flex-col p-4 border-2 rounded-2xl cursor-pointer transition-all">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="clock" class="w-5 h-5 text-amber-600"></i>
                                    <span class="text-sm font-extrabold text-slate-800">Ganti Jam Kerja</span>
                                </div>
                                <input type="radio" name="jenis_lembur" value="ganti_jam" x-model="jenis"
                                    class="w-4 h-4 text-amber-600 focus:ring-amber-500">
                            </div>
                            <p class="text-xs text-slate-500 leading-relaxed">
                                Lembur tidak dibayar uang, melainkan diganti dispensasi jam datang lambat atau pulang cepat.
                            </p>
                        </label>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-2">Kebijakan ini akan menentukan alur verifikasi lembur pegawai pada unit ini.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Deskripsi / Keterangan</label>
                    <textarea name="deskripsi" rows="3"
                        placeholder="Contoh: Instalasi Gawat Darurat dan penanganan medis darurat 24 jam"
                        class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl text-sm font-semibold text-slate-700 outline-none focus:bg-white focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition-all">{{ old('deskripsi', $unit->deskripsi) }}</textarea>
                    <p class="text-[11px] text-slate-400 mt-1.5">Opsional. Penjelasan singkat mengenai fungsi atau lokasi unit.</p>
                </div>

                <div class="flex justify-end gap-3 pt-5 border-t border-slate-100">
                    <a href="{{ route('master-unit.index') }}"
                        class="px-5 py-2.5 rounded-xl text-sm font-bold text-slate-600 border border-slate-200 hover:bg-slate-50 transition-all">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-6 py-2.5 rounded-xl text-sm font-bold bg-amber-500 hover:bg-amber-600 text-white shadow-lg shadow-amber-500/20 transition-all active:scale-95 flex items-center gap-2">
                        <i data-lucide="check" class="w-4 h-4"></i> Perbarui Unit Kerja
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
