<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>Login - ROSES RS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace']
                    },
                    colors: {
                        primary: '#0f172a',
                        accent: '#0ea5e9',
                        emerald: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-[#f4f7fb] font-sans antialiased flex items-center justify-center min-h-[100dvh] p-4 sm:p-6 relative overflow-x-hidden selection:bg-sky-500/20 selection:text-sky-900"
      x-data="{
          portal: (/iPhone|iPad|iPod|Android|Mobile/i.test(navigator.userAgent) || window.innerWidth < 640) ? 'mobile' : 'web',
          showPassword: false
      }">

    <!-- Ambient Glow -->
    <div class="fixed -top-32 -left-32 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="fixed -bottom-32 -right-32 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

    @php
        $pengaturanGlobal = \App\Models\PengaturanAplikasi::first();
        $logo = $pengaturanGlobal?->logo ? asset('storage/' . $pengaturanGlobal->logo) : null;
        $namaInstansi = $pengaturanGlobal?->nama_instansi ?: 'SIM Absensi RS';
        $taglineInstansi = $pengaturanGlobal?->tagline ?: 'Sistem Informasi Presensi & Manajemen Operasional';
    @endphp

    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-[0_20px_50px_-15px_rgba(15,23,42,0.14)] border border-slate-200/80 overflow-hidden grid grid-cols-1 lg:grid-cols-12 relative z-10">

        <!-- Left Showcase Panel (Desktop) -->
        <div class="hidden lg:flex lg:col-span-5 bg-gradient-to-br from-[#0b1220] via-slate-900 to-sky-950 text-white p-9 flex-col justify-between relative overflow-hidden">
            <div class="absolute -top-24 -right-24 w-72 h-72 bg-sky-500/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-16 w-64 h-64 bg-emerald-500/15 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10">
                <div class="flex items-center gap-3.5 mb-8">
                    @if($logo)
                        <img src="{{ $logo }}" alt="Logo" class="h-12 w-12 object-contain bg-white/10 p-1.5 rounded-2xl border border-white/15 drop-shadow-md">
                    @else
                        <div class="w-12 h-12 bg-gradient-to-tr from-sky-500 to-cyan-400 rounded-2xl flex items-center justify-center shadow-lg shadow-sky-500/30 text-white">
                            <i data-lucide="activity" class="w-6 h-6"></i>
                        </div>
                    @endif
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-500/15 border border-emerald-400/25 text-[10px] font-bold uppercase tracking-widest text-emerald-300">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            ROSES Platform
                        </span>
                        <h1 class="text-lg font-extrabold tracking-tight text-white mt-1 leading-snug">
                            {{ $namaInstansi }}
                        </h1>
                    </div>
                </div>

                <h2 class="text-2xl font-extrabold leading-tight tracking-tight text-white mb-3">
                    Kendali Presensi &amp; Operasional Rumah Sakit dalam Satu Portal.
                </h2>
                <p class="text-xs text-slate-300 leading-relaxed mb-7">
                    {{ $taglineInstansi }}
                </p>

                <div class="space-y-3">
                    <div class="flex items-start gap-3 p-3.5 rounded-2xl bg-white/5 border border-white/10">
                        <div class="w-8 h-8 rounded-xl bg-sky-500/20 text-sky-300 flex items-center justify-center shrink-0">
                            <i data-lucide="monitor" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-white">Live Monitoring Kehadiran</p>
                            <p class="text-[11px] text-slate-300 mt-0.5">Pantau clock-in, keterlambatan, dan on-call darurat secara real-time.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-3.5 rounded-2xl bg-white/5 border border-white/10">
                        <div class="w-8 h-8 rounded-xl bg-emerald-500/20 text-emerald-300 flex items-center justify-center shrink-0">
                            <i data-lucide="calendar-days" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-white">Matriks Roster &amp; Shift Cerdas</p>
                            <p class="text-[11px] text-slate-300 mt-0.5">Penjadwalan multi-unit, multi-sesi, dan shift custom cepat.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-3.5 rounded-2xl bg-white/5 border border-white/10">
                        <div class="w-8 h-8 rounded-xl bg-indigo-500/20 text-indigo-300 flex items-center justify-center shrink-0">
                            <i data-lucide="calculator" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-white">Rekap Payroll &amp; Bank Jam</p>
                            <p class="text-[11px] text-slate-300 mt-0.5">Validasi lembur berbayar, saldo bank jam, dan ekspor Excel/PDF.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative z-10 pt-6 border-t border-white/10 text-[11px] text-slate-400">
                &copy; {{ date('Y') }} <strong class="text-slate-200">IT RSKB Ropanasuri</strong><br>
                (Luthfi Ariesto Prayoga &amp; Teddi Takejo Saogok)
            </div>
        </div>

        <!-- Right Form Panel -->
        <div class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-center">

            <!-- Mobile Branding Header -->
            <div class="lg:hidden text-center mb-6">
                <div class="flex justify-center mb-3">
                    @if($logo)
                        <img src="{{ $logo }}" alt="Logo" class="h-14 w-auto object-contain drop-shadow-md">
                    @else
                        <div class="w-14 h-14 bg-gradient-to-tr from-sky-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-sky-500/25 text-white">
                            <i data-lucide="activity" class="w-7 h-7"></i>
                        </div>
                    @endif
                </div>
                <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">{{ $namaInstansi }}</h2>
                <p class="text-xs font-medium text-slate-500 mt-0.5">{{ $taglineInstansi }}</p>
            </div>

            <div class="mb-6 hidden lg:block">
                <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-widest text-sky-600 bg-sky-50 border border-sky-200/70 px-2.5 py-1 rounded-lg mb-2">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5"></i> Autentikasi Terenkripsi
                </span>
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Selamat Datang</h2>
                <p class="text-sm text-slate-500 mt-1">Pilih portal masuk dan masukkan kredensial akun Anda.</p>
            </div>

            <!-- Alert Error -->
            @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-xs sm:text-sm mb-5 flex gap-3 items-start">
                <i data-lucide="alert-circle" class="w-5 h-5 shrink-0 text-rose-500 mt-0.5"></i>
                <span class="font-semibold leading-relaxed">{{ $errors->first() }}</span>
            </div>
            @endif

            @if(session('info'))
            <div class="bg-sky-50 border border-sky-200 text-sky-700 px-4 py-3 rounded-xl text-xs sm:text-sm mb-5 flex gap-3 items-start">
                <i data-lucide="info" class="w-5 h-5 shrink-0 text-sky-500 mt-0.5"></i>
                <span class="font-semibold leading-relaxed">{{ session('info') }}</span>
            </div>
            @endif

            <form action="/login" method="POST" class="space-y-4">
                @csrf

                <!-- PILIHAN PORTAL: ROSES WEB vs ROSES MOBILE (iPHONE) -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">
                        Pilih Portal Masuk
                    </label>

                    <div class="grid grid-cols-2 gap-2 bg-slate-100/90 p-1.5 rounded-2xl border border-slate-200/80">
                        <button type="button"
                                @click="portal = 'web'"
                                :class="portal === 'web'
                                    ? 'bg-white text-slate-900 shadow-sm border border-slate-200/80 font-bold'
                                    : 'text-slate-500 font-medium hover:text-slate-800 hover:bg-slate-200/50 border border-transparent'"
                                class="py-2.5 px-3 rounded-xl text-xs flex flex-col items-center justify-center gap-0.5 transition-all">
                            <div class="flex items-center gap-1.5">
                                <i data-lucide="layout-dashboard" class="w-4 h-4" :class="portal === 'web' ? 'text-sky-600' : 'text-slate-400'"></i>
                                <span>ROSES Web</span>
                            </div>
                            <span class="text-[10px] text-slate-400 font-medium">Manajemen &amp; PC</span>
                        </button>

                        <button type="button"
                                @click="portal = 'mobile'"
                                :class="portal === 'mobile'
                                    ? 'bg-gradient-to-r from-emerald-600 to-teal-500 text-white shadow-md font-bold border border-emerald-500'
                                    : 'text-slate-500 font-medium hover:text-slate-800 hover:bg-slate-200/50 border border-transparent'"
                                class="py-2.5 px-3 rounded-xl text-xs flex flex-col items-center justify-center gap-0.5 transition-all">
                            <div class="flex items-center gap-1.5">
                                <i data-lucide="smartphone" class="w-4 h-4" :class="portal === 'mobile' ? 'text-white' : 'text-slate-400'"></i>
                                <span>ROSES Mobile</span>
                            </div>
                            <span class="text-[10px] font-medium" :class="portal === 'mobile' ? 'text-emerald-100' : 'text-slate-400'">Khusus iPhone</span>
                        </button>
                    </div>

                    <input type="hidden" name="target_portal" :value="portal">

                    <div class="mt-2.5 text-xs px-3 py-2 rounded-xl border"
                         :class="portal === 'mobile' ? 'bg-emerald-50/70 border-emerald-200/70 text-emerald-800' : 'bg-slate-50 border-slate-200/70 text-slate-600'">
                        <template x-if="portal === 'web'">
                            <span class="flex items-center gap-2">
                                <i data-lucide="info" class="w-4 h-4 text-sky-600 shrink-0"></i>
                                <span><strong>Mode Web:</strong> Akses dashboard manajemen, roster shift, dan rekap payroll.</span>
                            </span>
                        </template>
                        <template x-if="portal === 'mobile'">
                            <span class="flex items-center gap-2">
                                <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                                <span><strong>Mode Mobile:</strong> Presensi selfie kamera, verifikasi GPS radius RS, dan lembur.</span>
                            </span>
                        </template>
                    </div>
                </div>

                <!-- Input Username / NIK -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1.5">Username atau NIK</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="user" class="w-4 h-4"></i>
                        </div>
                        <input type="text" name="login" required
                            class="w-full pl-10 pr-4 py-3 bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 outline-none transition-all text-sm font-semibold text-slate-800 placeholder-slate-400"
                            placeholder="Masukkan NIK atau Username" value="{{ old('login') }}">
                    </div>
                </div>

                <!-- Input Kata Sandi -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                        </div>
                        <input :type="showPassword ? 'text' : 'password'" name="password" required
                            class="w-full pl-10 pr-11 py-3 bg-slate-50/80 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 outline-none transition-all text-sm font-semibold text-slate-800 placeholder-slate-400"
                            placeholder="••••••••">
                        <button type="button" @click="showPassword = !showPassword" tabindex="-1"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-700 transition-colors">
                            <i :data-lucide="showPassword ? 'eye-off' : 'eye'" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <!-- Tombol Submit Dinamis Sesuai Portal -->
                <button type="submit"
                    :class="portal === 'mobile'
                        ? 'bg-gradient-to-r from-emerald-600 to-teal-500 hover:from-emerald-700 hover:to-teal-600 shadow-emerald-500/25'
                        : 'bg-slate-900 hover:bg-slate-800 shadow-slate-900/20'"
                    class="w-full text-white font-bold py-3.5 px-4 rounded-xl shadow-lg transition-all flex justify-center items-center gap-2 mt-2 text-sm active:scale-[0.99]">
                    <template x-if="portal === 'web'">
                        <div class="flex items-center gap-2">
                            <span>Masuk ke ROSES Web</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </div>
                    </template>
                    <template x-if="portal === 'mobile'">
                        <div class="flex items-center gap-2">
                            <span>Masuk ke ROSES Mobile</span>
                            <i data-lucide="smartphone" class="w-4 h-4"></i>
                        </div>
                    </template>
                </button>
            </form>

            <!-- Info Perangkat -->
            <div class="mt-6 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-400">
                <span>📱 <strong class="text-slate-600">iPhone:</strong> ROSES Mobile Web</span>
                <span>🤖 <strong class="text-slate-600">Android:</strong> ROSES Mobile APK</span>
            </div>

            <!-- Mobile Copyright Footer -->
            <div class="lg:hidden mt-4 pt-3 border-t border-slate-100 text-center text-[11px] text-slate-400 leading-relaxed">
                &copy; {{ date('Y') }} <strong class="text-slate-600">IT RSKB Ropanasuri</strong><br>
                (Luthfi Ariesto Prayoga &amp; Teddi Takejo Saogok)
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });
        document.addEventListener('alpine:initialized', () => {
            if (window.lucide) setTimeout(() => lucide.createIcons(), 50);
        });
    </script>
</body>

</html>
