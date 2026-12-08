@extends('layouts.app')
@section('title', 'Atur Hak Akses')
@section('page_title', 'Atur Hak Akses')

@section('content')
@php
    $ownedModulIds = $user->moduls->pluck('id')->map(fn($id) => (string) $id)->values()->all();
    $allModulIds = $moduls->pluck('id')->map(fn($id) => (string) $id)->values()->all();
    $userFotoUrl = \App\Services\PrivateMediaUrl::make($user->foto_profil);
@endphp

<div class="max-w-4xl mx-auto mb-10 space-y-5">

    <div>
        <a href="/hak-akses" class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-slate-500 hover:text-slate-900 transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Pengaturan Hak Akses
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-[0_1px_3px_rgba(15,23,42,0.04),0_8px_24px_-12px_rgba(15,23,42,0.06)] border border-slate-200/80 overflow-hidden"
        x-data="{
            selected: @json($ownedModulIds),
            allIds: @json($allModulIds),
            selectAll() { this.selected = [...this.allIds]; },
            clearAll() { this.selected = []; }
        }">

        {{-- Profile Banner Header --}}
        <div class="p-6 sm:p-8 border-b border-slate-100 bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                @if($userFotoUrl)
                    <img src="{{ $userFotoUrl }}" alt="{{ $user->name }}" class="w-14 h-14 rounded-2xl object-cover border-2 border-white/20 shadow-lg shrink-0">
                @else
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-sky-500 to-blue-500 flex items-center justify-center text-white font-extrabold text-xl shadow-lg shadow-sky-500/25 shrink-0">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-rose-500/20 text-rose-200 border border-rose-400/30 mb-1">
                        Access Control List
                    </span>
                    <h3 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">{{ $user->name }}</h3>
                    <p class="text-xs sm:text-sm font-medium text-slate-300 mt-0.5">
                        NIK: <span class="font-mono tabular-nums text-white">{{ $user->nik }}</span>
                        <span class="mx-2 text-slate-500">•</span>
                        Unit: <span class="text-sky-300 font-semibold">{{ $user->unitKerja->nama_unit ?? '-' }}</span>
                    </p>
                </div>
            </div>

            <div class="bg-white/10 border border-white/15 rounded-xl px-4 py-2 text-center shrink-0">
                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-300">Modul Aktif</div>
                <div class="text-xl font-extrabold text-white tabular-nums" x-text="selected.length + ' / ' + allIds.length"></div>
            </div>
        </div>

        <form action="/hak-akses/{{ $user->id }}" method="POST" class="p-6 sm:p-8">
            @csrf
            @method('PUT')

            <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <label class="block text-base font-extrabold text-slate-900">Daftar Modul Sistem</label>
                    <p class="text-xs font-medium text-slate-500 mt-0.5">Klik kartu di bawah ini untuk memberikan atau mencabut akses fitur.</p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" @click="selectAll()"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold bg-sky-50 text-sky-700 border border-sky-200/70 hover:bg-sky-100 transition-colors">
                        Pilih Semua
                    </button>
                    <button type="button" @click="clearAll()"
                        class="px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200 hover:bg-slate-200 transition-colors">
                        Kosongkan
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 mb-8">
                @foreach($moduls as $modul)
                    <label :class="selected.includes('{{ $modul->id }}') ? 'border-sky-500 bg-sky-50/50 ring-2 ring-sky-500/15' : 'border-slate-200 bg-slate-50/50 hover:border-slate-300 hover:bg-white'"
                        class="relative flex items-start gap-3.5 p-4 rounded-2xl border-2 cursor-pointer transition-all">
                        <div class="flex-shrink-0 mt-0.5">
                            <input type="checkbox" name="moduls[]" value="{{ $modul->id }}" x-model="selected"
                                class="w-5 h-5 text-sky-600 bg-white border-slate-300 rounded focus:ring-sky-500 cursor-pointer">
                        </div>
                        <div class="flex flex-col z-10 min-w-0">
                            <span class="text-sm font-extrabold"
                                :class="selected.includes('{{ $modul->id }}') ? 'text-sky-800' : 'text-slate-700'">
                                {{ $modul->nama_modul }}
                            </span>
                            <span class="text-xs font-mono font-medium text-slate-400 mt-1 flex items-center gap-1">
                                <i data-lucide="code" class="w-3 h-3 shrink-0"></i> {{ $modul->kode_modul }}
                            </span>
                        </div>
                    </label>
                @endforeach
            </div>

            <div class="flex justify-end gap-3 pt-6 border-t border-slate-100">
                <a href="/hak-akses" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl text-sm font-bold hover:bg-slate-50 transition-colors">Batal</a>
                <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white px-7 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-slate-900/15 transition-all active:scale-95 flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i> Simpan Hak Akses
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    if (typeof lucide !== 'undefined') lucide.createIcons();
</script>
@endsection
