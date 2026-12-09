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

        function initialPortal(hasErrors) {
            if (!hasErrors) return null;
            try {
                return sessionStorage.getItem('roses_last_portal') || 'web';
            } catch (e) {
                return 'web';
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="bg-slate-50 font-sans antialiased text-slate-800 flex flex-col items-center justify-center min-h-[100dvh] p-4 selection:bg-sky-500/20 selection:text-sky-900"
      x-data="{
          portal: initialPortal(@json($errors->any())),
          showPassword: false,
          capsLock: false,
          submitting: false,
          selectPortal(mode) {
              this.portal = mode;
              this.submitting = false;
              try { sessionStorage.setItem('roses_last_portal', mode); } catch (e) {}
              this.$nextTick(() => {
                  if (this.$refs.loginInput) this.$refs.loginInput.focus();
              });
          },
          resetPortal() {
              this.portal = null;
              this.submitting = false;
              this.capsLock = false;
          }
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
                <p class="text-xs font-medium text-slate-500 mt-1" x-text="portal === null ? 'Pilih tujuan masuk Anda' : 'Silakan masuk untuk melanjutkan'">
                    Pilih tujuan masuk Anda
                </p>
            </div>

            @if(session('info'))
            <div class="bg-sky-50 border border-sky-200 text-sky-700 px-3.5 py-2.5 rounded-xl text-xs font-semibold mb-4 flex gap-2.5 items-start">
                <i data-lucide="info" class="w-4 h-4 shrink-0 text-sky-500 mt-0.5"></i>
                <span>{{ session('info') }}</span>
            </div>
            @endif

            {{-- LANGKAH 1: PILIH TUJUAN MASUK (ABSENSI ATAU ADMIN DASHBOARD) --}}
            <div x-show="portal === null" x-transition.opacity.duration.150ms class="space-y-3">
                <button type="button" @click="selectPortal('mobile')"
                    class="w-full text-left p-4 rounded-xl border border-slate-200 bg-slate-50/60 hover:bg-emerald-50/60 hover:border-emerald-400 transition-all flex items-center justify-between gap-3 group active:scale-[0.99]">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                            <i data-lucide="smartphone" class="w-5 h-5"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-extrabold text-slate-900">Absensi</p>
                            <p class="text-xs text-slate-500 truncate mt-0.5">ROSES Mobile — Presensi &amp; lembur</p>
                        </div>
                    </div>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 group-hover:text-emerald-600 shrink-0 transition-colors"></i>
                </button>

                <button type="button" @click="selectPortal('web')"
                    class="w-full text-left p-4 rounded-xl border border-slate-200 bg-slate-50/60 hover:bg-sky-50/60 hover:border-sky-400 transition-all flex items-center justify-between gap-3 group active:scale-[0.99]">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-slate-200/80 text-slate-800 flex items-center justify-center shrink-0 group-hover:bg-slate-900 group-hover:text-white transition-colors">
                            <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-extrabold text-slate-900">Admin Dashboard</p>
                            <p class="text-xs text-slate-500 truncate mt-0.5">ROSES Web — Monitoring, roster &amp; laporan</p>
                        </div>
                    </div>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 group-hover:text-sky-600 shrink-0 transition-colors"></i>
                </button>
            </div>

            {{-- LANGKAH 2: FORM LOGIN (MUNCUL SETELAH MEMILIH SALAH SATU) --}}
            <div x-show="portal !== null" x-cloak x-transition.opacity.duration.150ms>

                {{-- Bar Kembali & Mode Terpilih --}}
                <div class="flex items-center justify-between gap-2 pb-3.5 mb-4 border-b border-slate-100">
                    <button type="button" @click="resetPortal()"
                        class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-slate-900 transition-colors">
                        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                        <span>Ganti Pilihan</span>
                    </button>

                    <span :class="portal === 'mobile'
                            ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                            : 'bg-sky-50 text-sky-700 border-sky-200'"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold border">
                        <span :class="portal === 'mobile' ? 'bg-emerald-500' : 'bg-sky-500'" class="w-1.5 h-1.5 rounded-full"></span>
                        <span x-text="portal === 'mobile' ? 'Absensi' : 'Admin Dashboard'"></span>
                    </span>
                </div>

                @if ($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 px-3.5 py-2.5 rounded-xl text-xs font-semibold mb-4 flex gap-2.5 items-start">
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 text-rose-500 mt-0.5"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
                @endif

                <form action="/login" method="POST" @submit="submitting = true; try { sessionStorage.setItem('roses_last_portal', portal || 'web'); } catch (e) {}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="target_portal" :value="portal || 'web'">

                    {{-- Username / NIK --}}
                    <div>
                        <label for="login_input" class="block text-xs font-bold text-slate-700 mb-1.5">Username atau NIK</label>
                        <input id="login_input" x-ref="loginInput" type="text" name="login" required autocomplete="username"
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
                            <span x-text="portal === 'mobile' ? 'Masuk ke Absensi' : 'Masuk ke Admin Dashboard'"></span>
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
