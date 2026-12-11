@props(['title' => null])
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title . ' — ' : '' }}Portal Sarpras ESL</title>
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F7F8F9] text-[#181B21] antialiased min-h-screen flex flex-col font-sans selection:bg-[#120F8B] selection:text-white">
    <a href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:bg-[#0A0E2E] focus:text-white focus:px-4 focus:py-2.5 focus:rounded-xl focus:text-xs focus:font-bold focus:shadow-lg">
        Loncat ke konten utama
    </a>

    <!-- Topbar Navigation -->
    <header class="bg-white/95 backdrop-blur-sm border-b border-[#DEE2E7] sticky top-0 z-30 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-[72px] flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <a href="{{ route('portal.index') }}" class="flex items-center gap-2 group transition-transform active:scale-[0.98] rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30">
                    <img src="{{ asset('images/logo_esl.png') }}" alt="Departemen Ekonomi Sumberdaya dan Lingkungan" width="180" height="40"
                        class="h-8 sm:h-10 w-auto object-contain">
                </a>
                <div class="hidden md:block h-6 w-px bg-[#DEE2E7]"></div>
                <span class="hidden md:inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-[#0A0E2E] text-[#ffa916]">
                    Portal Publik
                </span>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <a href="{{ route('portal.index') }}"
                    class="hidden sm:inline-flex px-3.5 py-2 min-h-[40px] rounded-xl text-xs font-semibold text-[#181B21] hover:bg-[#F7F8F9] transition-colors items-center gap-1.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30">
                    <x-heroicon-o-building-office-2 class="w-4 h-4 text-[#495465]" />
                    <span>Katalog Ruangan</span>
                </a>

                @auth
                    <x-ui.button href="{{ route('dashboard') }}" variant="primary" size="sm">
                        <x-heroicon-o-squares-2x2 class="w-4 h-4" />
                        <span>Dashboard</span>
                    </x-ui.button>
                @else
                    <x-ui.button href="{{ route('login') }}" variant="primary" size="sm">
                        <x-heroicon-o-arrow-right-on-rectangle class="w-4 h-4" />
                        <span>Masuk Staf</span>
                    </x-ui.button>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content Canvas -->
    <main id="main-content" class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-[#DEE2E7] mt-auto py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-[#495465]">
            <div class="text-center sm:text-left">
                <span>&copy; {{ date('Y') }} Departemen Ekonomi Sumberdaya dan Lingkungan — IPB University</span>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('login') }}" class="text-[#120F8B] font-semibold hover:underline transition-colors rounded focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30">Area Login Staf &amp; Dosen</a>
            </div>
        </div>
    </footer>
</body>

</html>