@extends('layouts.app')
@section('title', 'Pengaturan Sistem')
@section('page_title', 'Pengaturan Global Aplikasi')

@section('content')
<div class="max-w-5xl mx-auto space-y-5 mb-10">

    {{-- Header Command Banner (Super Admin) --}}
    <div class="relative bg-gradient-to-br from-[#0b1220] via-slate-900 to-rose-950/80 rounded-2xl p-5 sm:p-6 shadow-lg shadow-slate-900/10 overflow-hidden text-white border border-rose-500/20">
        <div class="absolute -top-24 -right-24 w-72 h-72 bg-rose-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-16 w-64 h-64 bg-sky-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex items-center gap-4">
            <div class="w-12 h-12 bg-rose-500 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-rose-500/30 shrink-0">
                <i data-lucide="settings-2" class="w-6 h-6"></i>
            </div>
            <div>
                <span class="inline-flex items-center gap-1.5 bg-rose-500/20 text-rose-200 border border-rose-400/30 text-[10px] font-bold uppercase tracking-widest px-2.5 py-0.5 rounded-full mb-1.5">
                    <i data-lucide="crown" class="w-3 h-3"></i> Zona Super Admin
                </span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">Branding &amp; Konfigurasi Aplikasi</h2>
                <p class="text-xs sm:text-sm text-slate-300 mt-0.5">Atur identitas rumah sakit, koordinat geofence GPS absensi, dan tampilan splash screen aplikasi mobile.</p>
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

    <form action="/pengaturan/update" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        {{-- SECTION 1: BRANDING & IDENTITAS --}}
        <div class="bg-white rounded-2xl shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.06)] border border-slate-200/80 p-6 sm:p-8">
            <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-800 mb-5 pb-3 border-b border-slate-100 flex items-center gap-2">
                <i data-lucide="building-2" class="w-4 h-4 text-rose-500"></i> Identitas &amp; Logo Instansi
            </h3>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-1">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Logo Rumah Sakit</label>
                    <div class="border-2 border-dashed border-slate-200 rounded-2xl p-5 text-center bg-slate-50/50 hover:bg-slate-50 transition-colors">
                        <img id="logoPreviewImg"
                            src="{{ $pengaturan->logo ? asset('storage/' . $pengaturan->logo) : '' }}"
                            alt="Logo Instansi"
                            class="h-28 object-contain mx-auto mb-4 drop-shadow-sm {{ $pengaturan->logo ? '' : 'hidden' }}">
                        <div id="logoPlaceholder" class="h-28 bg-slate-100 rounded-xl flex items-center justify-center mb-4 {{ $pengaturan->logo ? 'hidden' : '' }}">
                            <i data-lucide="image" class="w-10 h-10 text-slate-300"></i>
                        </div>

                        <input type="file" name="logo" id="logo" accept="image/*" class="hidden">
                        <label for="logo"
                            class="cursor-pointer bg-white border border-slate-200 text-slate-700 px-4 py-2 rounded-xl text-xs font-bold hover:border-sky-400 hover:text-sky-600 transition-colors inline-flex items-center gap-1.5 shadow-xs">
                            <i data-lucide="upload" class="w-3.5 h-3.5"></i> Unggah Logo Baru
                        </label>
                        <p class="text-[11px] text-slate-400 mt-2 font-medium">Format: JPG, PNG (Maks 2MB)</p>
                    </div>
                </div>

                <div class="lg:col-span-2 space-y-5">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nama Instansi / Rumah Sakit <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="building-2" class="w-4 h-4"></i>
                            </div>
                            <input type="text" name="nama_instansi" value="{{ $pengaturan->nama_instansi }}" required
                                class="w-full pl-10 pr-4 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 outline-none text-sm font-bold text-slate-800 transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Tagline Aplikasi (opsional)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="sparkles" class="w-4 h-4"></i>
                            </div>
                            <input type="text" name="tagline" value="{{ $pengaturan->tagline }}"
                                placeholder="Contoh: Sistem Informasi Absensi"
                                class="w-full pl-10 pr-4 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 outline-none text-sm font-semibold text-slate-800 transition-all">
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1.5">Tampil di bawah nama instansi pada splash screen &amp; halaman login aplikasi.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECTION 2: GEOFENCING GPS --}}
        <div class="bg-white rounded-2xl shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.06)] border border-slate-200/80 p-6 sm:p-8">
            <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-800 mb-5 pb-3 border-b border-slate-100 flex items-center gap-2">
                <i data-lucide="map-pin" class="w-4 h-4 text-sky-600"></i> Konfigurasi GPS (Geofencing)
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Titik Latitude <span class="text-rose-500">*</span></label>
                    <input type="text" name="latitude" value="{{ $pengaturan->latitude }}" required
                        class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 outline-none text-sm font-mono font-bold text-slate-700 tabular-nums">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Titik Longitude <span class="text-rose-500">*</span></label>
                    <input type="text" name="longitude" value="{{ $pengaturan->longitude }}" required
                        class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 outline-none text-sm font-mono font-bold text-slate-700 tabular-nums">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Radius Absensi <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <input type="number" name="radius_meter" value="{{ $pengaturan->radius_meter }}" required
                            class="w-full pl-3.5 pr-16 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 outline-none text-sm font-mono font-bold text-slate-800 tabular-nums">
                        <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-xs font-bold text-slate-400">meter</span>
                    </div>
                </div>
            </div>
            <p class="text-xs text-slate-500 mt-3">Jarak maksimal pegawai diizinkan menekan tombol absen dari titik koordinat rumah sakit.</p>
        </div>

        {{-- SECTION 3: SPLASH SCREEN MOBILE --}}
        <div class="bg-white rounded-2xl shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.06)] border border-slate-200/80 p-6 sm:p-8">
            <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-800 mb-1.5 flex items-center gap-2">
                <i data-lucide="smartphone" class="w-4 h-4 text-emerald-600"></i> Tampilan Splash Screen Aplikasi Mobile
            </h3>
            <p class="text-xs text-slate-500 mb-5 pb-3 border-b border-slate-100">Logo &amp; nama mengikuti isian di atas. Atur gambar atau warna latar belakang layar pembuka aplikasi karyawan.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Gambar Background (opsional, maks 3MB)</label>
                    <div class="border-2 border-dashed border-slate-200 rounded-2xl p-4 text-center bg-slate-50/50">
                        <img id="splashBgPreview"
                            src="{{ $pengaturan->splash_bg ? asset('storage/' . $pengaturan->splash_bg) : '' }}"
                            alt="Background Splash"
                            class="h-28 w-full object-cover rounded-xl mb-3 border border-slate-200 {{ $pengaturan->splash_bg ? '' : 'hidden' }}">
                        <input type="file" name="splash_bg" id="splash_bg" accept="image/*" class="hidden">
                        <label for="splash_bg"
                            class="cursor-pointer bg-white border border-slate-200 text-slate-700 px-4 py-2 rounded-xl text-xs font-bold hover:border-sky-400 hover:text-sky-600 transition-colors inline-flex items-center gap-1.5 shadow-xs">
                            <i data-lucide="image-plus" class="w-3.5 h-3.5"></i> Unggah Background
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Warna Background Solid (hex, opsional)</label>
                    <div class="flex items-center gap-3">
                        <input type="text" name="splash_bg_color" id="splash_bg_color"
                            value="{{ $pengaturan->splash_bg_color }}" placeholder="#E8F5E9"
                            class="w-40 px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl outline-none focus:bg-white focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 text-sm font-mono font-bold text-slate-800">
                        <input type="color" id="splashColorPicker"
                            value="{{ preg_match('/^#[0-9a-fA-F]{6}$/', (string) $pengaturan->splash_bg_color) ? $pengaturan->splash_bg_color : '#E8F5E9' }}"
                            class="w-10 h-10 rounded-xl border border-slate-200 cursor-pointer bg-white p-0.5" title="Pilih Warna">
                        <span id="splashColorPreview" data-color="{{ $pengaturan->splash_bg_color ?: '#E8F5E9' }}"
                            class="w-9 h-9 rounded-xl border border-slate-200 shadow-inner shrink-0"></span>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-2.5 font-medium">Prioritas: warna solid (bila diisi) &rarr; gambar background &rarr; gradasi bawaan aplikasi.</p>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-6 mt-6 border-t border-slate-100">
                <button type="submit"
                    class="bg-rose-600 hover:bg-rose-700 text-white px-7 py-3 rounded-xl text-sm font-bold shadow-lg shadow-rose-600/20 transition-all active:scale-95 flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i> Simpan Pengaturan Global
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    (function () {
        var input = document.getElementById('splash_bg_color');
        var picker = document.getElementById('splashColorPicker');
        var prev = document.getElementById('splashColorPreview');

        function paint() {
            var v = (input.value || '').trim() || prev.dataset.color || '#E8F5E9';
            var validHex = /^#[0-9a-fA-F]{6}$/.test(v);
            prev.style.background = validHex ? v : '#E8F5E9';
            if (validHex && picker) picker.value = v;
        }
        if (input) {
            input.addEventListener('input', paint);
            paint();
        }
        if (picker && input) {
            picker.addEventListener('input', function () {
                input.value = picker.value.toUpperCase();
                paint();
            });
        }

        function bindImagePreview(fileId, imgId, placeholderId) {
            var fInput = document.getElementById(fileId);
            var img = document.getElementById(imgId);
            var ph = placeholderId ? document.getElementById(placeholderId) : null;
            if (!fInput || !img) return;
            fInput.addEventListener('change', function () {
                var file = fInput.files && fInput.files[0];
                if (!file) return;
                var reader = new FileReader();
                reader.onload = function (e) {
                    img.src = e.target.result;
                    img.classList.remove('hidden');
                    if (ph) ph.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            });
        }
        bindImagePreview('logo', 'logoPreviewImg', 'logoPlaceholder');
        bindImagePreview('splash_bg', 'splashBgPreview', null);

        if (typeof lucide !== 'undefined') lucide.createIcons();
    })();
</script>
@endsection
