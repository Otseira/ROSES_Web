<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - ROSES RS</title>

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
                        secondary: '#334155',
                        accent: '#0ea5e9'
                    }
                }
            }
        }
    </script>
    <style>
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.25);
        }

        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(148, 163, 184, 0.45);
        }

        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        [x-cloak] {
            display: none !important;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-up {
            animation: fadeUp 0.28s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
    @stack('styles')
</head>

<body class="bg-[#f4f7fb] font-sans antialiased text-slate-800 selection:bg-sky-500/20 selection:text-sky-900">

    <div class="flex h-screen overflow-hidden"
        x-data="{ sidebarOpen: window.innerWidth >= 1024, mobileMenuOpen: false }"
        @resize.window="if (window.innerWidth >= 1024) mobileMenuOpen = false">

        {{-- Backdrop mobile drawer --}}
        <div x-show="mobileMenuOpen" x-cloak
            x-transition.opacity.duration.200ms
            @click="mobileMenuOpen = false"
            class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-30 lg:hidden"></div>

        {{-- SIDEBAR --}}
        <aside :class="[sidebarOpen ? 'lg:w-72' : 'lg:w-20', mobileMenuOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0']"
            class="fixed inset-y-0 left-0 w-72 lg:static bg-[#0b1220] text-slate-300 border-r border-slate-800/80 transition-all duration-300 flex flex-col shadow-2xl z-40 relative overflow-hidden">

            {{-- Subtle top radial glow --}}
            <div class="absolute -top-20 -left-16 w-56 h-56 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>

            @php
            $pengaturanGlobal = \App\Models\PengaturanAplikasi::select(['id', 'logo', 'nama_instansi'])->first();
            $logo = ($pengaturanGlobal instanceof \App\Models\PengaturanAplikasi) ? $pengaturanGlobal->logo : null;
            $namaInstansi = ($pengaturanGlobal instanceof \App\Models\PengaturanAplikasi && !empty($pengaturanGlobal->nama_instansi))
                ? $pengaturanGlobal->nama_instansi
                : 'SIM Absensi Ropanasuri';
            $currentUser = auth()->user();
            $userRole = $currentUser->role ?? 'pegawai';
            $headerFoto = \App\Services\PrivateMediaUrl::make($currentUser?->foto_profil);

            $roleLabelsNav = [
                'staf' => 'Staf',
                'kepala_unit' => 'Kepala Unit',
                'penanggung_jawab' => 'Penanggung Jawab',
                'manajer' => 'Manajer',
                'direktur' => 'Direktur',
                'hrd' => 'HRD / Payroll',
                'superadmin' => 'Super Admin',
            ];
            $userRoleDisplay = $roleLabelsNav[$userRole] ?? ucfirst((string) $userRole);

            $sidebarPendingTotal = 0;
            if ($currentUser && $currentUser->canValidasi()) {
                try {
                    $sbScopedIds = null;
                    if (!$currentUser->hasGlobalAccess()) {
                        $sbUnits = $currentUser->managesUnits()->pluck('master_unit_kerja_id')->map(fn($i) => (int) $i)->all();
                        if ($currentUser->unit_kerja_id && !in_array((int) $currentUser->unit_kerja_id, $sbUnits, true)) {
                            $sbUnits[] = (int) $currentUser->unit_kerja_id;
                        }
                        $sbScopedIds = empty($sbUnits)
                            ? []
                            : \App\Models\User::whereIn('unit_kerja_id', $sbUnits)->where('is_active', true)->pluck('id')->all();
                    }

                    $sbLembur = \App\Models\LogLembur::where('status_validasi', 'Pending')
                        ->when($sbScopedIds !== null, fn($q) => empty($sbScopedIds) ? $q->whereRaw('1 = 0') : $q->whereIn('user_id', $sbScopedIds))
                        ->count();
                    $sbAmbil = \App\Models\PengambilanLembur::where('status_validasi', 'Pending')
                        ->when($sbScopedIds !== null, fn($q) => empty($sbScopedIds) ? $q->whereRaw('1 = 0') : $q->whereIn('user_id', $sbScopedIds))
                        ->count();
                    $sidebarPendingTotal = $sbLembur + $sbAmbil;
                } catch (\Throwable $e) {
                    $sidebarPendingTotal = 0;
                }
            }
            @endphp

            {{-- Brand Header --}}
            <div class="h-16 sm:h-20 flex items-center justify-between border-b border-slate-800/80 px-4 relative z-10 shrink-0">
                <a href="/dashboard" class="flex items-center gap-3 w-full min-w-0"
                    :class="sidebarOpen ? 'lg:justify-start' : 'lg:justify-center'">
                    @if(!empty($logo))
                    <img src="{{ asset('storage/' . $logo) }}" alt="Logo RS"
                        class="h-10 w-10 object-contain shrink-0 drop-shadow-md bg-white/10 p-1.5 rounded-xl border border-white/10">
                    @else
                    <div
                        class="bg-gradient-to-tr from-sky-500 to-cyan-400 p-2 rounded-xl text-white shadow-lg shadow-sky-500/25 shrink-0">
                        <i data-lucide="activity" class="w-5 h-5"></i>
                    </div>
                    @endif

                    <div x-show="sidebarOpen || mobileMenuOpen" class="min-w-0">
                        <span class="block text-sm font-extrabold text-white tracking-tight leading-tight truncate">
                            {{ $namaInstansi }}
                        </span>
                        <span class="block text-[10px] font-semibold uppercase tracking-widest text-sky-400 mt-0.5">
                            ROSES Portal
                        </span>
                    </div>
                </a>
                <button type="button" @click="mobileMenuOpen = false"
                    class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 px-3.5 py-5 space-y-1.5 overflow-y-auto sidebar-scroll relative z-10">
                <div x-show="sidebarOpen || mobileMenuOpen"
                    class="text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2 mt-1 px-3">Menu Utama
                </div>

                <a href="/dashboard"
                    class="flex items-center gap-3.5 px-3 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('dashboard') ? 'bg-sky-500/15 text-sky-400 border border-sky-500/20 font-semibold shadow-sm' : 'text-slate-300 border border-transparent hover:bg-slate-800/80 hover:text-white' }}">
                    <i data-lucide="layout-dashboard"
                        class="w-5 h-5 shrink-0 {{ request()->is('dashboard') ? 'text-sky-400' : 'text-slate-400' }}"></i>
                    <span x-show="sidebarOpen || mobileMenuOpen" class="text-sm truncate">Dashboard</span>
                </a>

                <a href="{{ route('app.index') }}" target="_blank"
                    class="flex items-center gap-3.5 px-3 py-2.5 rounded-xl transition-all duration-200 text-emerald-300 bg-emerald-500/10 border border-emerald-500/20 hover:bg-emerald-500/20 font-semibold">
                    <i data-lucide="smartphone" class="w-5 h-5 shrink-0 text-emerald-400"></i>
                    <span x-show="sidebarOpen || mobileMenuOpen" class="text-sm truncate">ROSES Mobile (Web)</span>
                </a>

                @if(in_array($userRole, ['superadmin', 'hrd', 'direktur']))
                <div x-show="sidebarOpen || mobileMenuOpen"
                    class="text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2 pt-5 px-3">Master Data
                </div>
                <a href="/master-pegawai"
                    class="flex items-center gap-3.5 px-3 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('master-pegawai*') ? 'bg-sky-500/15 text-sky-400 border border-sky-500/20 font-semibold shadow-sm' : 'text-slate-300 border border-transparent hover:bg-slate-800/80 hover:text-white' }}">
                    <i data-lucide="users"
                        class="w-5 h-5 shrink-0 {{ request()->is('master-pegawai*') ? 'text-sky-400' : 'text-slate-400' }}"></i>
                    <span x-show="sidebarOpen || mobileMenuOpen" class="text-sm truncate">Data Pegawai</span>
                </a>
                <a href="/master-shift"
                    class="flex items-center gap-3.5 px-3 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('master-shift*') ? 'bg-sky-500/15 text-sky-400 border border-sky-500/20 font-semibold shadow-sm' : 'text-slate-300 border border-transparent hover:bg-slate-800/80 hover:text-white' }}">
                    <i data-lucide="clock"
                        class="w-5 h-5 shrink-0 {{ request()->is('master-shift*') ? 'text-sky-400' : 'text-slate-400' }}"></i>
                    <span x-show="sidebarOpen || mobileMenuOpen" class="text-sm truncate">Master Shift</span>
                </a>
                <a href="/master-unit"
                    class="flex items-center gap-3.5 px-3 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('master-unit*') ? 'bg-sky-500/15 text-sky-400 border border-sky-500/20 font-semibold shadow-sm' : 'text-slate-300 border border-transparent hover:bg-slate-800/80 hover:text-white' }}">
                    <i data-lucide="building-2"
                        class="w-5 h-5 shrink-0 {{ request()->is('master-unit*') ? 'text-sky-400' : 'text-slate-400' }}"></i>
                    <span x-show="sidebarOpen || mobileMenuOpen" class="text-sm truncate">Data Unit Kerja</span>
                </a>
                @endif

                @if(auth()->user()->canValidasi())
                <div x-show="sidebarOpen || mobileMenuOpen"
                    class="text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2 pt-5 px-3">Operasional &amp; Laporan
                </div>

                <a href="/roster"
                    class="flex items-center gap-3.5 px-3 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('roster*') ? 'bg-sky-500/15 text-sky-400 border border-sky-500/20 font-semibold shadow-sm' : 'text-slate-300 border border-transparent hover:bg-slate-800/80 hover:text-white' }}">
                    <i data-lucide="calendar-days"
                        class="w-5 h-5 shrink-0 {{ request()->is('roster*') ? 'text-sky-400' : 'text-slate-400' }}"></i>
                    <span x-show="sidebarOpen || mobileMenuOpen" class="text-sm truncate">Roster Jadwal</span>
                </a>

                <a href="/monitoring"
                    class="flex items-center gap-3.5 px-3 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('monitoring*') ? 'bg-sky-500/15 text-sky-400 border border-sky-500/20 font-semibold shadow-sm' : 'text-slate-300 border border-transparent hover:bg-slate-800/80 hover:text-white' }}">
                    <i data-lucide="monitor"
                        class="w-5 h-5 shrink-0 {{ request()->is('monitoring*') ? 'text-sky-400' : 'text-slate-400' }}"></i>
                    <span x-show="sidebarOpen || mobileMenuOpen" class="text-sm truncate">Live Monitoring</span>
                </a>

                <a href="/laporan-payroll"
                    class="flex items-center gap-3.5 px-3 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('laporan-payroll*') && !request()->is('laporan-payroll/lembur*') ? 'bg-sky-500/15 text-sky-400 border border-sky-500/20 font-semibold shadow-sm' : 'text-slate-300 border border-transparent hover:bg-slate-800/80 hover:text-white' }}">
                    <i data-lucide="calculator"
                        class="w-5 h-5 shrink-0 {{ request()->is('laporan-payroll*') && !request()->is('laporan-payroll/lembur*') ? 'text-sky-400' : 'text-slate-400' }}"></i>
                    <span x-show="sidebarOpen || mobileMenuOpen" class="text-sm truncate">Rekap Absensi</span>
                </a>

                <a href="/laporan-payroll/lembur"
                    class="flex items-center justify-between gap-2.5 px-3 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('laporan-payroll/lembur*') ? 'bg-sky-500/15 text-sky-400 border border-sky-500/20 font-semibold shadow-sm' : 'text-slate-300 border border-transparent hover:bg-slate-800/80 hover:text-white' }}">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <i data-lucide="clock-alert"
                            class="w-5 h-5 shrink-0 {{ request()->is('laporan-payroll/lembur*') ? 'text-sky-400' : 'text-slate-400' }}"></i>
                        <span x-show="sidebarOpen || mobileMenuOpen" class="text-sm truncate">Rekap Lembur / On-Call</span>
                    </div>
                    @if($sidebarPendingTotal > 0)
                    <span x-show="sidebarOpen || mobileMenuOpen"
                        class="px-2 py-0.5 text-[11px] font-bold rounded-full bg-amber-400 text-slate-950 shrink-0 tabular-nums shadow-xs">
                        {{ $sidebarPendingTotal }}
                    </span>
                    @endif
                </a>
                @endif

                @if($userRole === 'superadmin')
                <div x-show="sidebarOpen || mobileMenuOpen"
                    class="text-[11px] font-bold text-rose-400 uppercase tracking-widest mb-2 pt-5 px-3">Super Admin
                </div>
                <a href="/hak-akses"
                    class="flex items-center gap-3.5 px-3 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('hak-akses*') ? 'bg-rose-500/15 text-rose-300 border border-rose-500/25 font-semibold shadow-sm' : 'text-slate-300 border border-transparent hover:bg-slate-800/80 hover:text-white' }}">
                    <i data-lucide="shield-check"
                        class="w-5 h-5 shrink-0 {{ request()->is('hak-akses*') ? 'text-rose-400' : 'text-slate-400' }}"></i>
                    <span x-show="sidebarOpen || mobileMenuOpen" class="text-sm truncate">Hak Akses (ACL)</span>
                </a>
                <a href="/pengaturan"
                    class="flex items-center gap-3.5 px-3 py-2.5 rounded-xl transition-all duration-200 {{ request()->is('pengaturan*') ? 'bg-rose-500/15 text-rose-300 border border-rose-500/25 font-semibold shadow-sm' : 'text-slate-300 border border-transparent hover:bg-slate-800/80 hover:text-white' }}">
                    <i data-lucide="settings"
                        class="w-5 h-5 shrink-0 {{ request()->is('pengaturan*') ? 'text-rose-400' : 'text-slate-400' }}"></i>
                    <span x-show="sidebarOpen || mobileMenuOpen" class="text-sm truncate">Pengaturan Sistem</span>
                </a>
                @endif
            </nav>

            {{-- Compact Sidebar User Card --}}
            <div x-show="sidebarOpen || mobileMenuOpen"
                class="p-3.5 border-t border-slate-800/80 bg-slate-900/60 relative z-10 shrink-0">
                <div class="flex items-center justify-between gap-2.5 px-2.5 py-2 rounded-xl bg-white/5 border border-white/10">
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-white truncate">{{ $currentUser->name ?? 'Pengguna' }}</p>
                        <p class="text-[10px] font-semibold text-sky-400 uppercase tracking-wider truncate mt-0.5">{{ $userRoleDisplay }}</p>
                    </div>
                    <a href="/profil/ubah-password" title="Keamanan & Ganti Password"
                        class="p-1.5 rounded-lg text-slate-400 hover:bg-white/10 hover:text-white transition-colors shrink-0">
                        <i data-lucide="key-round" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

        </aside>

        {{-- MAIN CONTENT AREA --}}
        <main class="flex-1 flex flex-col overflow-hidden relative">

            <header
                class="h-16 bg-white/85 backdrop-blur-md border-b border-slate-200/80 flex items-center justify-between px-4 sm:px-6 lg:px-8 z-20 sticky top-0 shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button"
                        @click="if (window.innerWidth >= 1024) { sidebarOpen = !sidebarOpen } else { mobileMenuOpen = !mobileMenuOpen }"
                        class="p-2 rounded-xl text-slate-500 hover:bg-slate-100 hover:text-slate-800 transition-colors shrink-0">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400 hidden sm:block leading-none mb-0.5">
                            ROSES Management
                        </p>
                        <h1 class="text-base sm:text-lg font-extrabold text-slate-900 truncate leading-tight">@yield('page_title')</h1>
                    </div>
                </div>

                <div class="flex items-center gap-3 sm:gap-5">
                    <span class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100/80 border border-slate-200/70 text-xs font-semibold text-slate-600">
                        <i data-lucide="calendar" class="w-3.5 h-3.5 text-sky-600"></i>
                        {{ \Carbon\Carbon::now()->translatedFormat('D, d M Y') }}
                    </span>

                    <div class="h-6 w-px bg-slate-200 hidden sm:block"></div>

                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-bold text-slate-800 leading-tight">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] font-medium text-slate-400 leading-tight mt-0.5">{{ auth()->user()->unitKerja->nama_unit ?? 'Unit Belum Diatur' }}</p>
                    </div>

                    <div class="relative" x-data="{ userMenuOpen: false }">
                        <button type="button" @click="userMenuOpen = !userMenuOpen"
                            class="flex items-center gap-1.5 p-1 rounded-full hover:bg-slate-100 transition-colors focus:outline-none focus:ring-2 focus:ring-sky-500/40 focus:ring-offset-2">
                            @if($headerFoto)
                            <img src="{{ $headerFoto }}" alt="{{ auth()->user()->name }}"
                                class="w-9 h-9 rounded-full object-cover border border-slate-200 shadow-xs">
                            @else
                            <div
                                class="w-9 h-9 rounded-full bg-gradient-to-tr from-sky-500 to-blue-600 flex items-center justify-center text-white font-bold text-sm shadow-sm">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            @endif
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 hidden sm:block"></i>
                        </button>

                        <div x-show="userMenuOpen" x-cloak @click.outside="userMenuOpen = false"
                            x-transition.opacity.duration.150ms
                            class="absolute right-0 mt-2.5 w-60 bg-white rounded-2xl shadow-xl border border-slate-200/80 py-2 z-50">

                            <div class="px-4 py-2.5 border-b border-slate-100 mb-1">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Masuk sebagai</p>
                                <p class="text-sm font-bold text-slate-800 truncate mt-0.5">{{ auth()->user()->name }}</p>
                                <span class="inline-block mt-1 px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-sky-50 text-sky-700 border border-sky-200/70">
                                    {{ $userRoleDisplay }}
                                </span>
                            </div>

                            <a href="/profil/ubah-password"
                                class="w-full text-left flex items-center gap-3 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-sky-600 transition-colors">
                                <i data-lucide="key-round" class="w-4 h-4"></i> Ganti Password
                            </a>

                            <a href="#"
                                onclick="event.preventDefault(); document.getElementById('form-logout-rahasia').submit();"
                                class="w-full text-left flex items-center gap-3 px-4 py-2 text-sm font-medium text-rose-600 hover:bg-rose-50 transition-colors">
                                <i data-lucide="log-out" class="w-4 h-4"></i> Keluar
                            </a>
                        </div>
                    </div>

                    <form id="form-logout-rahasia" action="/logout" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </header>

            <div class="flex-1 overflow-x-hidden overflow-y-auto p-4 sm:p-6 lg:p-8 bg-[#f4f7fb] flex flex-col justify-between">
                <div class="fade-up">
                    @yield('content')
                </div>

                <footer class="mt-8 pt-4 border-t border-slate-200/80 text-center sm:flex sm:items-center sm:justify-between text-xs text-slate-400">
                    <p>&copy; {{ date('Y') }} <strong class="text-slate-600">IT RSKB Ropanasuri</strong> (Luthfi Ariesto Prayoga &amp; Teddi Takejo Saogok). All rights reserved.</p>
                    <p class="mt-1 sm:mt-0 font-semibold text-slate-500">ROSES Web Portal</p>
                </footer>
            </div>

        </main>
    </div>

    <script>
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
    @stack('scripts')
</body>

</html>
