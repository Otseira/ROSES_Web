@extends('layouts.app')
@section('title', 'Ubah Kata Sandi')
@section('page_title', 'Keamanan Akun')

@section('content')
<div class="max-w-2xl mx-auto mb-10 space-y-5">

    <div class="bg-white rounded-2xl shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.06)] border border-slate-200/80 overflow-hidden">

        <div class="p-6 sm:p-8 border-b border-slate-100 bg-slate-50/50 flex items-center gap-4">
            <div class="w-12 h-12 bg-gradient-to-tr from-sky-500 to-blue-600 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-sky-500/20 shrink-0">
                <i data-lucide="shield-check" class="w-6 h-6"></i>
            </div>
            <div>
                <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">Ubah Kata Sandi</h3>
                <p class="text-xs sm:text-sm font-medium text-slate-500 mt-0.5">Pastikan akun Anda menggunakan kata sandi yang kuat dan unik.</p>
            </div>
        </div>

        <div class="p-6 sm:p-8">
            @if ($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3.5 rounded-xl text-sm mb-6 flex gap-3 items-start">
                    <i data-lucide="alert-circle" class="w-5 h-5 shrink-0 mt-0.5 text-rose-500"></i>
                    <ul class="list-disc pl-4 font-semibold space-y-1 text-xs sm:text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/profil/ubah-password" method="POST" class="space-y-5"
                x-data="{ showOld: false, showNew: false, showConfirm: false }">
                @csrf

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Kata Sandi Saat Ini</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                        </div>
                        <input :type="showOld ? 'text' : 'password'" name="password_lama" required
                            class="w-full pl-10 pr-11 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all text-sm font-semibold text-slate-800 placeholder-slate-400 outline-none"
                            placeholder="Masukkan kata sandi lama Anda">
                        <button type="button" @click="showOld = !showOld" tabindex="-1"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
                            <i :data-lucide="showOld ? 'eye-off' : 'eye'" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div class="pt-5 border-t border-slate-100 space-y-5">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Kata Sandi Baru</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="key" class="w-4 h-4"></i>
                            </div>
                            <input :type="showNew ? 'text' : 'password'" name="password_baru" required
                                class="w-full pl-10 pr-11 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all text-sm font-semibold text-slate-800 placeholder-slate-400 outline-none"
                                placeholder="Minimal 8 karakter (huruf &amp; angka)">
                            <button type="button" @click="showNew = !showNew" tabindex="-1"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
                                <i :data-lucide="showNew ? 'eye-off' : 'eye'" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="check-circle" class="w-4 h-4"></i>
                            </div>
                            <input :type="showConfirm ? 'text' : 'password'" name="password_baru_confirmation" required
                                class="w-full pl-10 pr-11 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all text-sm font-semibold text-slate-800 placeholder-slate-400 outline-none"
                                placeholder="Ketik ulang kata sandi baru">
                            <button type="button" @click="showConfirm = !showConfirm" tabindex="-1"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
                                <i :data-lucide="showConfirm ? 'eye-off' : 'eye'" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70 text-xs text-slate-600 space-y-1">
                        <p class="font-bold text-slate-700">Ketentuan Keamanan:</p>
                        <p>• Gunakan minimal 8 karakter dengan kombinasi huruf dan angka.</p>
                        <p>• Hindari menggunakan NIK atau username sebagai kata sandi.</p>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-5 border-t border-slate-100">
                    <a href="/dashboard"
                        class="px-5 py-2.5 rounded-xl text-sm font-bold text-slate-600 border border-slate-200 hover:bg-slate-50 transition-all">
                        Kembali
                    </a>
                    <button type="submit"
                        class="bg-slate-900 hover:bg-slate-800 text-white px-7 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-slate-900/15 transition-all active:scale-95 flex items-center gap-2">
                        <i data-lucide="save" class="w-4 h-4"></i> Simpan Perubahan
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
