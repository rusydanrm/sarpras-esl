<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ? $title . ' — ' : '' }}Sistem Sarpras ESL</title>
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F7F8F9] text-[#181B21] min-h-screen flex flex-col justify-between items-center px-4 py-6 sm:py-8 antialiased selection:bg-[#120F8B] selection:text-white relative font-sans">
    @if (($showHeaderLogo ?? true) && !request()->routeIs('login'))
        <!-- Header Branding -->
        <header class="relative z-10 text-center mt-2">
            <a href="{{ route('portal.index') }}" class="inline-flex items-center justify-center group transition-transform active:scale-[0.98] rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30">
                <img src="{{ asset('images/logo_esl.png') }}" alt="Departemen Ekonomi Sumberdaya dan Lingkungan" width="240" height="56"
                    class="h-11 sm:h-12 w-auto max-w-[260px] sm:max-w-[300px] object-contain drop-shadow-sm group-hover:opacity-90 transition-opacity">
            </a>
        </header>
    @endif

    <!-- Auth Card Container -->
    <main class="relative z-10 w-full sm:max-w-md my-auto py-4">
        <div class="bg-white border border-[#DEE2E7] rounded-2xl shadow-sm p-6 sm:p-8 relative overflow-hidden">
            {{ $slot }}
        </div>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 text-center text-xs text-[#495465] space-y-1.5 mb-2 font-medium">
        <div>&copy; {{ date('Y') }} Departemen ESL &middot; Fakultas Ekonomi dan Manajemen, IPB University</div>
        <div>
            <a href="{{ route('portal.index') }}"
                class="text-[#120F8B] hover:underline font-semibold transition-colors inline-flex items-center gap-1 py-1 rounded focus:outline-none focus-visible:ring-2 focus-visible:ring-[#120F8B]/30">
                <span>&larr; Kunjungi Portal Publik Sarpras</span>
            </a>
        </div>
    </footer>
</body>

</html>
