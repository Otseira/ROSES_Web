@extends('layouts.app')
@section('title', 'Edit Pegawai')
@section('page_title', 'Ubah Data Pegawai')

@section('content')
<div class="max-w-4xl mx-auto mb-10 space-y-5">

    <div class="flex items-center justify-between">
        <a href="/master-pegawai" class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-slate-500 hover:text-slate-900 transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Data Pegawai
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.06)] border border-slate-200/80 overflow-hidden">

        <div class="p-6 sm:p-8 border-b border-slate-100 flex items-center gap-4 bg-slate-50/50">
            <div class="w-12 h-12 bg-amber-500 text-white rounded-2xl flex items-center justify-center shadow-md shadow-amber-500/20 shrink-0">
                <i data-lucide="user-cog" class="w-6 h-6"></i>
            </div>
            <div>
                <span class="inline-block bg-amber-50 text-amber-700 border border-amber-200/70 text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-md mb-1">
                    Mode Perubahan Data
                </span>
                <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">Ubah Data Pegawai: {{ $master_pegawai->name }}</h3>
            </div>
        </div>

        <div class="p-6 sm:p-8">
            @if ($errors->any())
            <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm">
                <div class="flex items-center gap-2 font-bold mb-1">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0"></i>
                    <span>Mohon periksa kembali form inputan Anda:</span>
                </div>
                <ul class="list-disc list-inside text-xs space-y-0.5">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="/master-pegawai/{{ $master_pegawai->id }}" method="POST" class="space-y-8" x-data="{ showPassword: false }">
                @csrf
                @method('PUT')

                {{-- Section 1: Identitas Pegawai --}}
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4 flex items-center gap-2">
                        <i data-lucide="id-card" class="w-4 h-4 text-sky-600"></i> Identitas Pegawai
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">NIK Karyawan</label>
                            <input type="text" name="nik" value="{{ old('nik', $master_pegawai->nik) }}"
                                class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 outline-none transition-all text-sm font-semibold text-slate-800 font-mono">
                            @error('nik') <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $master_pegawai->name) }}" required
                                class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 outline-none transition-all text-sm font-semibold text-slate-800">
                            @error('name') <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Utama</label>
                            <input type="email" name="email" value="{{ old('email', $master_pegawai->email) }}"
                                class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 outline-none transition-all text-sm font-semibold text-slate-800">
                            @error('email') <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor WhatsApp</label>
                            <input type="text" name="nomor_whatsapp" value="{{ old('nomor_whatsapp', $master_pegawai->nomor_whatsapp) }}"
                                class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 outline-none transition-all text-sm font-semibold text-slate-800 tabular-nums">
                            @error('nomor_whatsapp') <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                {{-- Section 2: Akun & Penempatan --}}
                <div class="pt-6 border-t border-slate-100">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4 flex items-center gap-2">
                        <i data-lucide="key-round" class="w-4 h-4 text-sky-600"></i> Akun &amp; Penempatan
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Username Login <span class="text-rose-500">*</span></label>
                            <input type="text" name="username" value="{{ old('username', $master_pegawai->username) }}" required
                                class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all text-sm font-bold text-slate-800 outline-none">
                            @error('username') <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                Kata Sandi Baru <span class="text-[11px] text-slate-400 font-normal">(Kosongkan jika tidak diubah)</span>
                            </label>
                            <div class="relative">
                                <input :type="showPassword ? 'text' : 'password'" name="password" placeholder="Kosongkan jika tetap"
                                    class="w-full pl-3.5 pr-10 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 outline-none transition-all text-sm font-semibold text-slate-800">
                                <button type="button" @click="showPassword = !showPassword" tabindex="-1"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                                    <i :data-lucide="showPassword ? 'eye-off' : 'eye'" class="w-4 h-4"></i>
                                </button>
                            </div>
                            @error('password') <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Unit Kerja Utama (Domisili) <span class="text-rose-500">*</span></label>
                            <select name="unit_kerja_id" required
                                class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 outline-none transition-all text-sm font-semibold text-slate-800">
                                <option value="">-- Pilih Unit --</option>
                                @foreach($unitKerja as $unit)
                                <option value="{{ $unit->id }}" {{ old('unit_kerja_id', $master_pegawai->unit_kerja_id) == $unit->id ? 'selected' : '' }}>
                                    {{ $unit->nama_unit }}
                                </option>
                                @endforeach
                            </select>
                            @error('unit_kerja_id') <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Hak Akses Sistem <span class="text-rose-500">*</span></label>
                            <select name="role" id="role_select" required
                                class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 outline-none transition-all text-sm font-semibold text-slate-800">
                                <option value="staf" {{ old('role', $master_pegawai->role) == 'staf' ? 'selected' : '' }}>Staf / Karyawan Pelaksana (Akses Mobile Saja)</option>
                                <option value="kepala_unit" {{ old('role', $master_pegawai->role) == 'kepala_unit' ? 'selected' : '' }}>Kepala Unit Kerja</option>
                                <option value="penanggung_jawab" {{ old('role', $master_pegawai->role) == 'penanggung_jawab' ? 'selected' : '' }}>Penanggung Jawab Shift</option>
                                <option value="manajer" {{ old('role', $master_pegawai->role) == 'manajer' ? 'selected' : '' }}>Manajer (Multi-Unit)</option>
                                <option value="direktur" {{ old('role', $master_pegawai->role) == 'direktur' ? 'selected' : '' }}>Direktur (Akses Global)</option>
                                <option value="hrd" {{ old('role', $master_pegawai->role) == 'hrd' ? 'selected' : '' }}>HRD / Payroll</option>
                                @if(auth()->user()->role === 'superadmin' || $master_pegawai->role === 'superadmin')
                                <option value="superadmin" {{ old('role', $master_pegawai->role) == 'superadmin' ? 'selected' : '' }}>Administrator</option>
                                @endif
                            </select>
                            @error('role') <span class="text-xs text-rose-500 font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <!-- UNIT YANG DIKELOLA -->
                <div id="unit_kelola_container"
                    class="hidden bg-sky-50/60 border border-sky-200/80 rounded-2xl p-5 sm:p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-9 h-9 bg-sky-600 text-white rounded-xl flex items-center justify-center shrink-0">
                            <i data-lucide="building-2" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm">Unit Kerja yang Dikelola</h4>
                            <p class="text-xs text-slate-600">Pilih satu atau lebih unit yang akan diawasi oleh pegawai ini.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2.5 max-h-60 overflow-y-auto p-3 bg-white rounded-xl border border-sky-200/70">
                        @foreach($unitKerja as $unit)
                        <label class="flex items-center gap-2.5 p-2.5 bg-slate-50/80 hover:bg-sky-50 rounded-xl cursor-pointer transition-all border border-slate-200/70 hover:border-sky-300">
                            <input type="checkbox" name="manages_units[]" value="{{ $unit->id }}"
                                class="w-4 h-4 text-sky-600 bg-white border-slate-300 rounded focus:ring-sky-500"
                                {{ in_array($unit->id, old('manages_units', $master_pegawai->managesUnits->pluck('id')->toArray())) ? 'checked' : '' }}>
                            <span class="text-xs sm:text-sm font-semibold text-slate-700">{{ $unit->nama_unit }}</span>
                        </label>
                        @endforeach
                    </div>
                    @error('manages_units') <span class="text-xs text-rose-500 font-semibold mt-2 block">{{ $message }}</span> @enderror
                </div>

                <div class="flex justify-end gap-3 pt-6 border-t border-slate-100">
                    <a href="/master-pegawai"
                        class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl text-sm font-bold hover:bg-slate-50 transition-all">Batal</a>
                    <button type="submit"
                        class="bg-amber-500 hover:bg-amber-600 text-white px-7 py-2.5 rounded-xl text-sm font-bold flex items-center gap-2 shadow-lg shadow-amber-500/20 transition-all active:scale-95">
                        <i data-lucide="save" class="w-4 h-4"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const roleSelect = document.getElementById('role_select');
        const unitKelolaContainer = document.getElementById('unit_kelola_container');
        const rolesWithUnitManagement = ['kepala_unit', 'penanggung_jawab', 'manajer'];

        function toggleUnitKelola() {
            if (rolesWithUnitManagement.includes(roleSelect.value)) {
                unitKelolaContainer.classList.remove('hidden');
            } else {
                unitKelolaContainer.classList.add('hidden');
            }
        }

        roleSelect.addEventListener('change', toggleUnitKelola);
        toggleUnitKelola();

        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>
@endsection
