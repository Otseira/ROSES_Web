<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>Masuk - ROSES RS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: { primary: '#0f172a', accent: '#0ea5e9' }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="bg-slate-50 font-sans antialiased text-slate-800 flex flex-col items-center justify-center min-h-[100dvh] p-4 selection:bg-sky-500/20 selection:text-sky-900"
      x-data="{
          portal: (/iPhone|iPad|iPod|Android|Mobile/i.test(navigator.userAgent) || window.innerWidth < 640) ? 'mobile' : 'web',
          showPassword: false,
          capsLock: false,
          submitting: false
      }">

    @php
        $pengaturanGlobal = \App\Models\PengaturanAplikasi::select(['id', 'logo', 'nama_instansi'])->first();
        $logo = $pengaturanGlobal?->logo ? asset('storage/' . $pengaturanGlobal->logo) : null;
        $namaInstansi = $pengaturanGlobal?->nama_instansi ?: 'SIM Absensi RS';
    @endphp

    <div class="w-full max-w-[400px]">
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8">

            {{-- Compact Branding --}}
            <div class="flex flex-col items-center text-center mb-6">
                @if($logo)
                    <img src="{{ $logo }}" alt="Logo {{ $namaInstansi }}" class="h-12 w-auto object-contain mb-3">
                @else
                    <div class="w-11 h-11 bg-slate-900 text-white rounded-xl flex items-center justify-center mb-3 shadow-xs">
                        <i data-lucide="activity" class="w-5 h-5 text-sky-400"></i>
                    </div>
                @endif
                <h1 class="text-lg font-extrabold text-slate-900 tracking-tight leading-snug">
                    {{ $namaInstansi }}
                </h1>
                <p class="text-xs font-medium text-slate-500 mt-1">
                    Silakan masuk untuk melanjutkan
                </p>
            </div>

            {{-- Alerts --}}
            @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-700 px-3.5 py-2.5 rounded-xl text-xs font-semibold mb-4 flex gap-2.5 items-start">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 text-rose-500 mt-0.5"></i>
                <span>{{ $errors->first() }}</span>
            </div>
            @endif

            @if(session('info'))
            <div class="bg-sky-50 border border-sky-200 text-sky-700 px-3.5 py-2.5 rounded-xl text-xs font-semibold mb-4 flex gap-2.5 items-start">
                <i data-lucide="info" class="w-4 h-4 shrink-0 text-sky-500 mt-0.5"></i>
                <span>{{ session('info') }}</span>
            </div>
            @endif

            <form action="/login" method="POST" @submit="submitting = true" class="space-y-4">
                @csrf

                {{-- Simple 1-Row Portal Switcher --}}
                <div>
                    <div class="grid grid-cols-2 gap-1 bg-slate-100 p-1 rounded-xl border border-slate-200/70">
                        <button type="button"
                                @click="portal = 'web'"
                                :class="portal === 'web'
                                    ? 'bg-white text-slate-900 shadow-xs font-bold'
                                    : 'text-slate-500 font-semibold hover:text-slate-800'"
                                class="py-2 px-3 rounded-lg text-xs flex items-center justify-center gap-1.5 transition-all">
                            <i data-lucide="layout-dashboard" class="w-3.5 h-3.5" :class="portal === 'web' ? 'text-sky-600' : 'text-slate-400'"></i>
                            <span>ROSES Web</span>
                        </button>

                        <button type="button"
                                @click="portal = 'mobile'"
                                :class="portal === 'mobile'
                                    ? 'bg-emerald-600 text-white shadow-xs font-bold'
                                    : 'text-slate-500 font-semibold hover:text-slate-800'"
                                class="py-2 px-3 rounded-lg text-xs flex items-center justify-center gap-1.5 transition-all">
                            <i data-lucide="smartphone" class="w-3.5 h-3.5" :class="portal === 'mobile' ? 'text-white' : 'text-slate-400'"></i>
                            <span>ROSES Mobile</span>
                        </button>
                    </div>
                    <input type="hidden" name="target_portal" :value="portal">
                </div>

                {{-- Username / NIK --}}
                <div>
                    <label for="login_input" class="block text-xs font-bold text-slate-700 mb-1.5">Username atau NIK</label>
                    <input id="login_input" type="text" name="login" required autofocus autocomplete="username"
                        value="{{ old('login') }}"
                        placeholder="Masukkan NIK atau username"
                        class="w-full px-3.5 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 outline-none transition-all text-sm font-semibold text-slate-800 placeholder-slate-400">
                </div>

                {{-- Kata Sandi --}}
                <div>
                    <label for="password_input" class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <input id="password_input" :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="current-password"
                            @keydown="capsLock = $event.getModifierState && $event.getModifierState('CapsLock')"
                            @keyup="capsLock = $event.getModifierState && $event.getModifierState('CapsLock')"
                            @blur="capsLock = false"
                            placeholder="••••••••"
                            class="w-full pl-3.5 pr-10 py-2.5 bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 outline-none transition-all text-sm font-semibold text-slate-800 placeholder-slate-400">
                        <button type="button" @click="showPassword = !showPassword" tabindex="-1"
                            aria-label="Tampilkan atau sembunyikan kata sandi"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-700 transition-colors">
                            <span x-show="!showPassword"><i data-lucide="eye" class="w-4 h-4"></i></span>
                            <span x-show="showPassword" x-cloak><i data-lucide="eye-off" class="w-4 h-4"></i></span>
                        </button>
                    </div>
                    <p x-show="capsLock" x-cloak class="mt-1.5 text-[11px] font-semibold text-amber-600 flex items-center gap-1">
                        <i data-lucide="alert-triangle" class="w-3.5 h-3.5 shrink-0"></i>
                        <span>Caps Lock aktif</span>
                    </p>
                </div>

                {{-- Ingat Saya --}}
                <div class="flex items-center justify-between pt-0.5">
                    <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="remember" value="1"
                            class="w-4 h-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500/30">
                        <span class="text-xs font-medium text-slate-600">Ingat saya</span>
                    </label>
                </div>

                {{-- Submit Button --}}
                <button type="submit" :disabled="submitting"
                    :class="portal === 'mobile'
                        ? 'bg-emerald-600 hover:bg-emerald-700'
                        : 'bg-slate-900 hover:bg-slate-800'"
                    class="w-full text-white font-bold py-2.5 px-4 rounded-xl shadow-xs transition-all flex justify-center items-center gap-2 text-sm active:scale-[0.99] disabled:opacity-70 disabled:cursor-not-allowed">
                    <template x-if="!submitting">
                        <span x-text="portal === 'mobile' ? 'Masuk ke ROSES Mobile' : 'Masuk'"></span>
                    </template>
                    <template x-if="submitting">
                        <span class="inline-flex items-center gap-2">
                            <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                            <span>Memproses...</span>
                        </span>
                    </template>
                </button>
            </form>
        </div>

        {{-- Minimal Footer --}}
        <p class="mt-5 text-center text-[11px] text-slate-400">
            &copy; {{ date('Y') }} IT RSKB Ropanasuri
        </p>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });
    </script>
</body>

</html>
