<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SIM Absensi RS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: { primary: '#0f172a', secondary: '#334155', accent: '#0ea5e9' }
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
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
    @stack('styles')
</head>

<body class="bg-slate-50 font-sans antialiased text-slate-800">

    <div class="flex h-screen overflow-hidden"
        x-data="{ sidebarOpen: window.innerWidth >= 1024, mobileMenuOpen: false }"
        @resize.window="if (window.innerWidth >= 1024) mobileMenuOpen = false">

        <div x-show="mobileMenuOpen" x-cloak
            x-transition.opacity.duration.200ms
            @click="mobileMenuOpen = false"
            class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-30 lg:hidden"></div>

        <aside :class="[sidebarOpen ? 'lg:w-72' : 'lg:w-20', mobileMenuOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0']"
            class="fixed inset-y-0 left-0 w-72 lg:static bg-primary text-slate-300 transition-all duration-300 flex flex-col shadow-2xl z-40">

            @php
            $pengaturanGlobal = \App\Models\PengaturanAplikasi::select(['id', 'logo', 'nama_instansi'])->first();
            $logo = ($pengaturanGlobal instanceof \App\Models\PengaturanAplikasi) ? $pengaturanGlobal->logo : null;
            $namaInstansi = ($pengaturanGlobal instanceof \App\Models\PengaturanAplikasi && !empty($pengaturanGlobal->nama_instansi))
                ? $pengaturanGlobal->nama_instansi
                : 'SIM Absensi Ropanasuri';
            $currentUser = auth()->user();
            $userRole = $currentUser->role ?? 'pegawai';
            $headerFoto = \App\Services\PrivateMediaUrl::make($currentUser?->foto_profil);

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

            <div class="h-20 flex items-center justify-between border-b border-slate-800/50 px-4">
                <a href="/dashboard" class="flex items-center gap-3 w-full"
                    :class="sidebarOpen ? 'lg:justify-start' : 'lg:justify-center'">
                    @if(!empty($logo))
                    <img src="{{ asset('storage/' . $logo) }}" alt="Logo RS"
                        class="h-10 w-auto object-contain shrink-0 drop-shadow-md bg-white/10 p-1 rounded-lg">
                    @else
                    <div
                        class="bg-gradient-to-tr from-accent to-blue-400 p-2 rounded-xl text-white shadow-lg shadow-accent/30 shrink-0">
                        <i data-lucide="activity" class="w-6 h-6"></i>
                    </div>
                    @endif

                    <span x-show="sidebarOpen || mobileMenuOpen"
                        class="text-sm font-extrabold text-white tracking-wide truncate leading-tight whitespace-normal">
                        {{ $namaInstansi }}
                    </span>
                </a>
                <button type="button" @click="mobileMenuOpen = false"
                    class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                <div x-show="sidebarOpen || mobileMenuOpen"
                    class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-4 mt-2 px-3">Menu Utama
                </div>

                <a href="/dashboard"
                    class="flex items-center gap-4 px-3 py-3 rounded-xl transition-all duration-200 {{ request()->is('dashboard') ? 'bg-accent/10 text-accent font-medium' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="layout-dashboard"
                        class="w-5 h-5 shrink-0 {{ request()->is('dashboard') ? 'text-accent' : 'text-slate-400' }}"></i>
                    <span x-show="sidebarOpen || mobileMenuOpen">Dashboard</span>
                </a>

                <a href="{{ route('app.index') }}" target="_blank"
                    class="flex items-center gap-4 px-3 py-3 rounded-xl transition-all duration-200 text-emerald-400 bg-emerald-500/10 hover:bg-emerald-500/20 font-medium">
                    <i data-lucide="smartphone" class="w-5 h-5 shrink-0 text-emerald-400"></i>
                    <span x-show="sidebarOpen || mobileMenuOpen">ROSES Mobile (Web)</span>
                </a>

                @if(in_array($userRole, ['superadmin', 'hrd', 'direktur']))
                <div x-show="sidebarOpen || mobileMenuOpen"
                    class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-4 mt-6 px-3">Master Data
                </div>
                <a href="/master-pegawai"
                    class="flex items-center gap-4 px-3 py-3 rounded-xl transition-all duration-200 {{ request()->is('master-pegawai*') ? 'bg-accent/10 text-accent font-medium' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="users"
                        class="w-5 h-5 shrink-0 {{ request()->is('master-pegawai*') ? 'text-accent' : 'text-slate-400' }}"></i>
                    <span x-show="sidebarOpen || mobileMenuOpen">Data Pegawai</span>
                </a>
                <a href="/master-shift"
                    class="flex items-center gap-4 px-3 py-3 rounded-xl transition-all duration-200 {{ request()->is('master-shift*') ? 'bg-accent/10 text-accent font-medium' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="clock"
                        class="w-5 h-5 shrink-0 {{ request()->is('master-shift*') ? 'text-accent' : 'text-slate-400' }}"></i>
                    <span x-show="sidebarOpen || mobileMenuOpen">Master Shift</span>
                </a>
                <a href="/master-unit"
                    class="flex items-center gap-4 px-3 py-3 rounded-xl transition-all duration-200 {{ request()->is('master-unit*') ? 'bg-accent/10 text-accent font-medium' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="building-2"
                        class="w-5 h-5 shrink-0 {{ request()->is('master-unit*') ? 'text-accent' : 'text-slate-400' }}"></i>
                    <span x-show="sidebarOpen || mobileMenuOpen">Data Unit Kerja</span>
                </a>
                @endif

                @if(auth()->user()->canValidasi())
                <div x-show="sidebarOpen || mobileMenuOpen"
                    class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-4 mt-6 px-3">Operasional &
                    Laporan</div>

                <a href="/roster"
                    class="flex items-center gap-4 px-3 py-3 rounded-xl transition-all duration-200 {{ request()->is('roster*') ? 'bg-accent/10 text-accent font-medium' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="calendar-days"
                        class="w-5 h-5 shrink-0 {{ request()->is('roster*') ? 'text-accent' : 'text-slate-400' }}"></i>
                    <span x-show="sidebarOpen || mobileMenuOpen">Roster Jadwal</span>
                </a>

                <a href="/monitoring"
                    class="flex items-center gap-4 px-3 py-3 rounded-xl transition-all duration-200 {{ request()->is('monitoring*') ? 'bg-accent/10 text-accent font-medium' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="monitor"
                        class="w-5 h-5 shrink-0 {{ request()->is('monitoring*') ? 'text-accent' : 'text-slate-400' }}"></i>
                    <span x-show="sidebarOpen || mobileMenuOpen">Live Monitoring</span>
                </a>

                <a href="/laporan-payroll"
                    class="flex items-center gap-4 px-3 py-3 rounded-xl transition-all duration-200 {{ request()->is('laporan-payroll*') && !request()->is('laporan-payroll/lembur*') ? 'bg-accent/10 text-accent font-medium' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="calculator"
                        class="w-5 h-5 shrink-0 {{ request()->is('laporan-payroll*') && !request()->is('laporan-payroll/lembur*') ? 'text-accent' : 'text-slate-400' }}"></i>
                    <span x-show="sidebarOpen || mobileMenuOpen">Rekap Absensi</span>
                </a>

                <a href="/laporan-payroll/lembur"
                    class="flex items-center justify-between gap-3 px-3 py-3 rounded-xl transition-all duration-200 {{ request()->is('laporan-payroll/lembur*') ? 'bg-accent/10 text-accent font-medium' : 'hover:bg-slate-800 hover:text-white' }}">
                    <div class="flex items-center gap-4 min-w-0">
                        <i data-lucide="clock-alert"
                            class="w-5 h-5 shrink-0 {{ request()->is('laporan-payroll/lembur*') ? 'text-accent' : 'text-slate-400' }}"></i>
                        <span x-show="sidebarOpen || mobileMenuOpen" class="truncate">Rekap Lembur / On-Call</span>
                    </div>
                    @if($sidebarPendingTotal > 0)
                    <span x-show="sidebarOpen || mobileMenuOpen"
                        class="px-2 py-0.5 text-[11px] font-bold rounded-full bg-amber-500 text-slate-950 shrink-0 tabular-nums">
                        {{ $sidebarPendingTotal }}
                    </span>
                    @endif
                </a>
                @endif

                @if($userRole === 'superadmin')
                <div x-show="sidebarOpen || mobileMenuOpen"
                    class="text-xs font-semibold text-rose-400 uppercase tracking-wider mb-4 mt-6 px-3">Super Admin
                </div>
                <a href="/hak-akses"
                    class="flex items-center gap-4 px-3 py-3 rounded-xl transition-all duration-200 {{ request()->is('hak-akses*') ? 'bg-rose-500/10 text-rose-400 font-medium' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="shield-check"
                        class="w-5 h-5 shrink-0 {{ request()->is('hak-akses*') ? 'text-rose-400' : 'text-slate-400' }}"></i>
                    <span x-show="sidebarOpen || mobileMenuOpen">Hak Akses (ACL)</span>
                </a>
                <a href="/pengaturan"
                    class="flex items-center gap-4 px-3 py-3 rounded-xl transition-all duration-200 {{ request()->is('pengaturan*') ? 'bg-rose-500/10 text-rose-400 font-medium' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="settings"
                        class="w-5 h-5 shrink-0 {{ request()->is('pengaturan*') ? 'text-rose-400' : 'text-slate-400' }}"></i>
                    <span x-show="sidebarOpen || mobileMenuOpen">Pengaturan Sistem</span>
                </a>
                @endif
            </nav>

        </aside>

        <main class="flex-1 flex flex-col overflow-hidden relative">

            <header
                class="h-16 sm:h-20 bg-white/80 backdrop-blur-md border-b border-slate-200 flex items-center justify-between px-4 sm:px-8 z-20 sticky top-0">
                <div class="flex items-center gap-3 sm:gap-4">
                    <button @click="if (window.innerWidth >= 1024) { sidebarOpen = !sidebarOpen } else { mobileMenuOpen = !mobileMenuOpen }"
                        class="p-2 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition-colors">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                    <h1 class="text-lg sm:text-xl font-bold text-slate-800 truncate">@yield('page_title')</h1>
                </div>

                <div class="flex items-center gap-4 sm:gap-6">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-bold text-slate-700">{{ auth()->user()->name }}</p>
                        <p class="text-xs font-medium text-slate-400">{{ auth()->user()->unitKerja->nama_unit ?? 'Unit Belum Diatur' }}</p>
                    </div>

                    <div class="relative" x-data="{ userMenuOpen: false }">
                        <button @click="userMenuOpen = !userMenuOpen"
                            class="flex items-center gap-2 p-1 rounded-full hover:bg-slate-100 transition-colors focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2">
                            @if($headerFoto)
                            <img src="{{ $headerFoto }}" alt="{{ auth()->user()->name }}"
                                class="w-10 h-10 rounded-full object-cover border border-slate-200 shadow-sm">
                            @else
                            <div
                                class="w-10 h-10 rounded-full bg-gradient-to-tr from-accent to-blue-300 flex items-center justify-center text-white font-bold shadow-md">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            @endif
                        </button>

                        <div x-show="userMenuOpen" @click.outside="userMenuOpen = false"
                            x-transition.opacity.duration.200ms
                            class="absolute right-0 mt-3 w-56 bg-white rounded-xl shadow-xl border border-slate-100 py-2 z-50">

                            <div class="px-4 py-2 border-b border-slate-100 mb-1">
                                <p class="text-sm text-slate-500">Masuk sebagai</p>
                                <p class="text-sm font-bold text-slate-800 truncate">{{ $userRole }}</p>
                            </div>

                            <a href="/profil/ubah-password"
                                class="w-full text-left flex items-center gap-3 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-accent transition-colors">
                                <i data-lucide="key-round" class="w-4 h-4"></i> Ganti Password
                            </a>

                            <a href="#"
                                onclick="event.preventDefault(); document.getElementById('form-logout-rahasia').submit();"
                                class="w-full text-left flex items-center gap-3 px-4 py-2 text-sm text-red-500 hover:bg-red-50 hover:text-red-600 transition-colors">
                                <i data-lucide="log-out" class="w-4 h-4"></i> Keluar
                            </a>
                        </div>
                    </div>

                    <form id="form-logout-rahasia" action="/logout" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </header>

            <div class="flex-1 overflow-x-hidden overflow-y-auto p-4 sm:p-6 lg:p-8 bg-slate-50 flex flex-col justify-between">
                <div>
                    @yield('content')
                </div>

                <footer class="mt-8 pt-4 border-t border-slate-200/80 text-center sm:flex sm:items-center sm:justify-between text-xs text-slate-400">
                    <p>&copy; {{ date('Y') }} <strong class="text-slate-600">IT RSKB Ropanasuri</strong> (Luthfi Ariesto Prayoga &amp; Teddi Takejo Saogok). All rights reserved.</p>
                    <p class="mt-1 sm:mt-0 font-medium text-slate-500">ROSES Web Portal</p>
                </footer>
            </div>

        </main>
    </div>

    <script>
        lucide.createIcons();
    </script>
    @stack('scripts')
</body>

</html>