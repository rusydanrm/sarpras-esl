@props(['title' => null])
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title . ' — ' : '' }}Sistem Sarpras ESL</title>
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body
    class="bg-[#F7F8F9] text-[#181B21] font-['Plus_Jakarta_Sans',sans-serif] antialiased selection:bg-[#120F8B] selection:text-white">
    <a href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:bg-[#0A0E2E] focus:text-white focus:px-4 focus:py-2.5 focus:rounded-xl focus:text-xs focus:font-bold focus:shadow-lg">
        Loncat ke konten utama
    </a>
    <div x-data="{ sidebarOpen: false }" class="flex min-h-screen">

        <!-- Mobile & Tablet Backdrop -->
        <div x-show="sidebarOpen" x-cloak x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" @click="sidebarOpen = false"
            class="fixed inset-0 bg-[#0A0E2E]/60 backdrop-blur-sm z-40 lg:hidden">
        </div>

        <!-- Sidebar Component -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="w-72 bg-[#0A0E2E] text-white border-r border-white/10 flex flex-col fixed h-full z-50 transition-transform duration-200 ease-out lg:translate-x-0 shadow-2xl">

            <!-- Brand Identity -->
            <div class="h-16 sm:h-20 px-6 flex items-center justify-between border-b border-white/10 shrink-0">
                <a href="{{ route('dashboard') }}"
                    @click="sidebarOpen = false"
                    class="flex items-center cursor-pointer group transition-transform duration-150 active:scale-[0.98] rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-[#ffa916]">
                    <img src="{{ asset('images/logo_esl.png') }}" alt="Logo Departemen ESL" width="180" height="40"
                        class="h-9 sm:h-10 w-auto max-w-[200px] object-contain pointer-events-none group-hover:opacity-90 transition-opacity">
                </a>
                <button type="button" @click="sidebarOpen = false" aria-label="Tutup menu"
                    class="lg:hidden w-10 h-10 rounded-xl flex items-center justify-center text-slate-300 hover:text-white hover:bg-white/10 transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#ffa916]">✕</button>
            </div>

            <!-- Navigation Menu (Categorized ala Spark Admin) -->
            <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-6">
                @php
                    $user = auth()->user();

                    // Group 1: Menu Utama
                    $groupMenu = [
                        ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'home']
                    ];
                    $groupMenu[] = ['route' => 'barang.index', 'label' => 'Data Barang', 'icon' => 'archive-box'];
                    if (in_array($user->role, ['admin', 'dosen_tendik'])) {
                        $groupMenu[] = ['route' => 'ruangan.index', 'label' => 'Inventaris Ruangan', 'icon' => 'building-office-2'];
                    }

                    // Group 2: Layanan & Operasional
                    $groupLayanan = [
                        ['route' => 'pengajuan.index', 'label' => 'Pengajuan Sarpras', 'icon' => 'clipboard-document-list'],
                        ['route' => 'transportasi.index', 'label' => 'Transportasi', 'icon' => 'truck'],
                        ['route' => 'peminjaman.index', 'label' => 'Peminjaman', 'icon' => 'calendar-days'],
                        ['route' => 'rekomendasi.index', 'label' => 'Maintenance & Repair', 'icon' => 'wrench-screwdriver'],
                    ];

                    // Group 3: Manajemen & Data
                    $groupManajemen = [];
                    if (in_array($user->role, ['admin', 'dosen_tendik'])) {
                        $groupManajemen[] = ['route' => 'impor.index', 'label' => 'Impor Excel', 'icon' => 'arrow-up-tray'];
                    }
                    $groupManajemen[] = ['route' => 'laporan.index', 'label' => 'Laporan & Rekap', 'icon' => 'document-chart-bar'];
                    if ($user->role === 'admin') {
                        $groupManajemen[] = ['route' => 'master-data.index', 'label' => 'Master Data', 'icon' => 'circle-stack'];
                        $groupManajemen[] = ['route' => 'pengguna.index', 'label' => 'Kelola Pengguna', 'icon' => 'users'];
                    }

                    $sections = [
                        ['title' => 'Menu', 'items' => $groupMenu],
                        ['title' => 'Layanan', 'items' => $groupLayanan],
                        ['title' => 'Manajemen', 'items' => $groupManajemen],
                    ];
                @endphp

                @foreach ($sections as $section)
                    @if (count($section['items']) > 0)
                        <div>
                            <div class="text-xs font-bold uppercase tracking-widest text-slate-400/80 px-3 mb-2">
                                {{ $section['title'] }}
                            </div>
                            <ul class="space-y-1">
                                @foreach ($section['items'] as $item)
                                    @php
                                        $baseRoute = explode('.', $item['route'])[0];
                                        $active = request()->routeIs($item['route']) || request()->routeIs($baseRoute . '.*');
                                        $targetUrl = route($item['route']);
                                    @endphp
                                    <li>
                                        <a href="{{ $targetUrl }}" @click="sidebarOpen = false"
                                            @if ($active) aria-current="page" @endif
                                            class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-colors duration-150 group cursor-pointer relative focus:outline-none focus-visible:ring-2 focus-visible:ring-[#ffa916]
                                                {{ $active 
                                                    ? 'bg-white/[0.1] text-white font-semibold shadow-sm before:absolute before:-left-4 before:top-2 before:bottom-2 before:w-1.5 before:bg-[#ffa916] before:rounded-r-full' 
                                                    : 'text-slate-300 hover:text-white hover:bg-white/[0.05] font-medium' }}">
                                            <span class="flex items-center gap-3 pointer-events-none">
                                                <x-dynamic-component :component="'heroicon-o-' . $item['icon']"
                                                    class="w-5 h-5 shrink-0 pointer-events-none {{ $active ? 'text-[#ffa916]' : 'text-slate-400 group-hover:text-white' }}" />
                                                {{ $item['label'] }}
                                            </span>
                                            @if ($item['route'] === 'pengguna.index' && ($jumlahPendingSidebar ?? 0) > 0)
                                                <span
                                                    class="bg-[#ffa916] text-[#0A0E2E] text-xs font-extrabold rounded-full min-w-[22px] h-5 px-1.5 flex items-center justify-center shrink-0 shadow-sm leading-none pointer-events-none tabular-nums">
                                                    {{ $jumlahPendingSidebar }}
                                                </span>
                                            @endif
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endforeach
            </nav>

            <!-- Bottom Profile Card (Spark Admin Style) -->
            <div class="p-4 border-t border-white/10 shrink-0 bg-black/20">
                <div class="bg-white/[0.06] border border-white/10 rounded-2xl p-3 flex items-center justify-between gap-2.5">
                    <a href="{{ route('profile.edit') }}" @click="sidebarOpen = false" title="Edit Profil"
                        class="flex items-center gap-2.5 min-w-0 flex-1 rounded-xl hover:opacity-90 transition-opacity focus:outline-none focus-visible:ring-2 focus-visible:ring-[#ffa916]">
                        <div class="w-9 h-9 rounded-xl bg-[#ffa916] text-[#0A0E2E] flex items-center justify-center text-sm font-extrabold shrink-0">
                            {{ strtoupper(substr($user->nama, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-white truncate">{{ $user->nama }}</div>
                            <div class="text-xs text-slate-300 font-medium capitalize truncate">
                                {{ str_replace('_', '/', $user->role) }}
                            </div>
                        </div>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                        @csrf
                        <button type="submit"
                            title="Keluar"
                            aria-label="Keluar"
                            class="w-9 h-9 rounded-lg flex items-center justify-center text-rose-300 hover:text-white hover:bg-rose-500/25 transition-colors active:scale-[0.98] cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-400">
                            <x-heroicon-o-arrow-right-on-rectangle class="w-4 h-4" />
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Wrapper Area -->
        <div class="flex-1 lg:ml-72 min-w-0 flex flex-col">
            <!-- Top Navbar Component -->
            <header class="h-16 sm:h-20 flex items-center justify-between px-4 sm:px-6 lg:px-8 bg-white/95 backdrop-blur-sm border-b border-[#DEE2E7] sticky top-0 z-30 shrink-0">
                <div class="flex items-center gap-3">
                    <!-- Mobile & Tablet Sidebar Toggle -->
                    <button type="button" @click="sidebarOpen = true" aria-label="Buka menu" :aria-expanded="sidebarOpen.toString()"
                        class="lg:hidden w-10 h-10 rounded-xl border border-[#DEE2E7] bg-white flex items-center justify-center text-[#181B21] hover:bg-[#F7F8F9] text-lg cursor-pointer transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30">
                        ☰
                    </button>
                </div>

                <div class="flex items-center gap-2.5 sm:gap-3">
                    <!-- Fullscreen Toggle -->
                    <button type="button" onclick="if(!document.fullscreenElement){document.documentElement.requestFullscreen();}else{document.exitFullscreen();}"
                        class="w-10 h-10 rounded-xl border border-[#DEE2E7] bg-white hover:bg-[#F7F8F9] flex items-center justify-center text-[#495465] hover:text-[#181B21] transition-colors shadow-sm cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30"
                        aria-label="Layar Penuh"
                        title="Layar Penuh">
                        <x-heroicon-o-arrows-pointing-out class="w-4 h-4" />
                    </button>

                    <!-- Notification Bell -->
                    <x-notifikasi-bell />

                    <!-- User Profile Pill -->
                    <a href="{{ route('profile.edit') }}" title="Edit Profil"
                        class="hidden sm:flex items-center gap-2.5 pl-3 border-l border-[#DEE2E7] hover:opacity-80 transition-opacity rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30">
                        <div class="w-9 h-9 rounded-full bg-[#120F8B] text-white flex items-center justify-center text-xs font-bold shadow-sm">
                            {{ strtoupper(substr($user->nama, 0, 1)) }}
                        </div>
                        <div class="text-left">
                            <div class="text-xs font-bold text-[#181B21] leading-tight">{{ $user->nama }}</div>
                            <div class="text-xs text-[#495465] font-medium capitalize">
                                {{ str_replace('_', '/', $user->role) }}
                            </div>
                        </div>
                    </a>
                </div>
            </header>

            <!-- Main Content Container -->
            <main id="main-content" class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                {{ $slot }}
            </main>
        </div>
    </div>
    @stack('scripts')
</body>

</html>